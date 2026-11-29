<?php

namespace App\Services\Center;

use App\Constants\CenterQuestionBankConstants;
use App\Repository\Center\QuestionBankRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\RichText\Run;
use Throwable;

class AdminQuestionBankImportService
{
    private const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    private const CHOICE_TYPES = ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'];

    public function __construct(
        private readonly QuestionBankRepository $questionBankRepository
    ) {
    }

    /**
     * Read uploaded spreadsheets for review.
     *
     * @param Request $request
     *
     * @return array
     */
    public function previewImport(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'files' => 'required|array|min:1|max:20',
            'monhoc_id' => 'nullable|integer|exists:table_center_monhoc,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'tag' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($validator->errors()->first());
        }

        $this->normalizeQuestionCategoryId($request->input('category_id'));
        $questions = [];
        $fileErrors = [];

        foreach ($request->file('files', []) as $file) {
            if (!$file instanceof UploadedFile) {
                $fileErrors[] = 'Có file upload không hợp lệ.';
                continue;
            }

            $fileName = $file->getClientOriginalName();
            $fileValidator = Validator::make(['file' => $file], [
                'file' => 'required|file|mimes:csv,txt,xls,xlsx|max:10240',
            ]);

            if ($fileValidator->fails()) {
                $fileErrors[] = $fileName . ': ' . $fileValidator->errors()->first();
                continue;
            }

            try {
                $sheetRows = $this->readSpreadsheetRowsWithRichText($file);
                $rows = $this->extractImportedRows($sheetRows);
            } catch (Throwable $exception) {
                $fileErrors[] = $fileName . ': không đọc được dữ liệu file.';
                continue;
            }

            if (empty($rows)) {
                $fileErrors[] = $fileName . ': không có dòng dữ liệu.';
                continue;
            }

            foreach ($rows as $row) {
                $questions[] = [
                    'file_name' => $fileName,
                    'row_number' => $row['row_number'],
                    'data' => $row['data'],
                ];
            }
        }

        $validatedQuestions = $this->validateImportQuestions($questions, $request);

        return [
            'questions' => array_map(function ($question) {
                unset($question['payload']);

                return $question;
            }, $validatedQuestions),
            'file_errors' => $fileErrors,
        ];
    }

    /**
     * Recheck edited import questions without saving them.
     *
     * @param Request $request
     *
     * @return array
     */
    public function reviewImportQuestions(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required|array|min:1|max:5000',
            'questions.*.file_name' => 'required|string|max:255',
            'questions.*.row_number' => 'required|integer|min:1',
            'questions.*.data' => 'required|array',
            'monhoc_id' => 'nullable|integer|exists:table_center_monhoc,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'tag' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($validator->errors()->first());
        }

        $this->normalizeQuestionCategoryId($request->input('category_id'));
        $questions = $this->validateImportQuestions($request->input('questions'), $request);

        return ['questions' => array_map(function ($question) {
            unset($question['payload']);

            return $question;
        }, $questions)];
    }

    /**
     * Save reviewed spreadsheet questions.
     *
     * @param Request $request
     *
     * @return array
     */
    public function import(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required|array|min:1|max:5000',
            'questions.*.file_name' => 'required|string|max:255',
            'questions.*.row_number' => 'required|integer|min:1',
            'questions.*.data' => 'required|array',
            'monhoc_id' => 'nullable|integer|exists:table_center_monhoc,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'tag' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($validator->errors()->first());
        }

        $this->normalizeQuestionCategoryId($request->input('category_id'));
        $questions = $this->validateImportQuestions($request->input('questions'), $request);
        $errors = collect($questions)->flatMap(fn ($question) => $question['errors'])->all();

        if (!empty($errors)) {
            return ['imported' => 0, 'questions' => array_map(function ($question) {
                unset($question['payload']);

                return $question;
            }, $questions)];
        }

        $payloads = array_column($questions, 'payload');

        DB::transaction(function () use ($payloads) {
            foreach ($payloads as $payload) {
                $this->questionBankRepository->insertQuestion($payload);
            }
        });

        return ['imported' => count($payloads), 'questions' => []];
    }

    /**
     * Validate imported rows and keep their source information.
     *
     * @param array $questions
     * @param Request $request
     *
     * @return array
     */
    private function validateImportQuestions(array $questions, Request $request): array
    {
        $rows = array_map(fn ($question) => ['data' => $question['data']], $questions);

        $monhocMap = $this->buildImportMonhocMap($rows, $request->input('monhoc_id'));
        $categoryMap = $this->buildImportCategoryMap($rows, $request->input('category_id'));

        foreach ($questions as &$question) {
            $question['errors'] = [];

            try {
                $question['payload'] = $this->buildImportedQuestionPayload(
                    $question['data'],
                    $request,
                    (int)$question['row_number'],
                    $monhocMap,
                    $categoryMap
                );
            } catch (InvalidArgumentException $exception) {
                $question['errors'][] = $question['file_name'] . ' — ' . $exception->getMessage();
                $question['payload'] = null;
            }
        }
        unset($question);

        return $questions;
    }

    /**
     * Extract imported rows from spreadsheet.
     *
     * @param array $rows
     *
     * @return array
     */
    private function extractImportedRows(array $rows): array
    {
        $header = $this->detectImportHeader($rows);
        $items = [];

        foreach ($rows as $index => $row) {
            if (null !== $header && $index <= $header['row_index']) {
                continue;
            }

            $mappedRow = null !== $header
                ? $this->mapImportedRowFromHeader($row, $header['column_map'])
                : $this->mapImportedRowFromPosition($row);

            if ($this->isImportedRowEmpty($mappedRow)) {
                continue;
            }

            $items[] = [
                'row_number' => $index + 1,
                'data' => $mappedRow,
            ];
        }

        return $items;
    }

    /**
     * Detect spreadsheet header row.
     *
     * @param array $rows
     *
     * @return array|null
     */
    private function detectImportHeader(array $rows): ?array
    {
        $aliases = $this->importColumnAliases();
        $lookup = [];

        foreach ($aliases as $field => $fieldAliases) {
            foreach ($fieldAliases as $alias) {
                $lookup[$alias] = $field;
            }
        }

        foreach ($rows as $rowIndex => $row) {
            $columnMap = [];
            $matched = 0;

            foreach ((array)$row as $columnIndex => $value) {
                $normalized = $this->normalizeImportColumnKey($value);

                if ('' === $normalized || !isset($lookup[$normalized])) {
                    continue;
                }

                $matched++;
                $field = $lookup[$normalized];

                if (!isset($columnMap[$field])) {
                    $columnMap[$field] = $columnIndex;
                }
            }

            if ($matched >= 3 && isset($columnMap['noi_dung'])) {
                return [
                    'row_index' => $rowIndex,
                    'column_map' => $columnMap,
                ];
            }
        }

        return null;
    }

    /**
     * Map imported row using detected header.
     *
     * @param array $row
     * @param array $columnMap
     *
     * @return array
     */
    private function mapImportedRowFromHeader(array $row, array $columnMap): array
    {
        $mapped = [];

        foreach (array_keys($this->importColumnAliases()) as $field) {
            $mapped[$field] = isset($columnMap[$field]) ? ($row[$columnMap[$field]] ?? null) : null;
        }

        return $mapped;
    }

    /**
     * Map imported row by fixed column order.
     *
     * @param array $row
     *
     * @return array
     */
    private function mapImportedRowFromPosition(array $row): array
    {
        return [
            'noi_dung' => $row[0] ?? null,
            'loai' => $row[1] ?? null,
            'dap_an_a' => $row[2] ?? null,
            'dap_an_b' => $row[3] ?? null,
            'dap_an_c' => $row[4] ?? null,
            'dap_an_d' => $row[5] ?? null,
            'dap_an_dung' => $row[6] ?? null,
            'do_kho' => $row[7] ?? null,
            'chuong' => $row[8] ?? null,
            'giai_thich' => $row[9] ?? null,
            'tag' => $row[10] ?? null,
            'monhoc_id' => $row[11] ?? null,
            'category_id' => $row[12] ?? null,
            'options_json' => $row[13] ?? null,
            'pairs_json' => $row[14] ?? null,
            'dap_an_e' => $row[15] ?? null,
            'dap_an_f' => $row[16] ?? null,
            'dap_an_g' => $row[17] ?? null,
            'dap_an_h' => $row[18] ?? null,
        ];
    }

    /**
     * Determine whether an imported row is empty.
     *
     * @param array $row
     *
     * @return bool
     */
    private function isImportedRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if ('' !== $this->normalizeImportValue($value)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Build import payload for question bank table.
     *
     * @param array $row
     * @param Request $request
     * @param int $rowNumber
     * @param array $monhocMap
     * @param array $categoryMap
     *
     * @return array
     */
    private function buildImportedQuestionPayload(array $row, Request $request, int $rowNumber, array $monhocMap, array $categoryMap): array
    {
        $noiDung = trim((string)($row['noi_dung'] ?? ''));

        if ('' === $noiDung) {
            throw new InvalidArgumentException('Dòng ' . $rowNumber . ': thiếu nội dung câu hỏi.');
        }

        try {
            $loai = $this->normalizeImportedQuestionType((string)($row['loai'] ?? ''));
        } catch (InvalidArgumentException $exception) {
            throw new InvalidArgumentException('Dòng ' . $rowNumber . ': ' . $exception->getMessage());
        }
        $doKho = $this->normalizeImportedDifficulty((string)($row['do_kho'] ?? ''));
        $dapAnDung = $this->normalizeImportValue($row['dap_an_dung'] ?? null);
        $options = $this->extractImportedOptions($row);
        $pairs = $this->extractImportedPairs($row);

        $answerColumns = [
            'dap_an_a' => null,
            'dap_an_b' => null,
            'dap_an_c' => null,
            'dap_an_d' => null,
        ];
        $optionsJson = null;
        $pairsJson = null;

        if (in_array($loai, self::CHOICE_TYPES, true)) {
            if ('DUNG_SAI' === $loai && empty($options)) {
                $options = [
                    ['label' => 'A', 'text' => 'Đúng', 'is_correct' => false],
                    ['label' => 'B', 'text' => 'Sai', 'is_correct' => false],
                ];
            }

            $optionLabels = array_column($options, 'label');

            if (!in_array('A', $optionLabels, true) || !in_array('B', $optionLabels, true)) {
                throw new InvalidArgumentException('Dòng ' . $rowNumber . ': thiếu đáp án A hoặc B.');
            }

            $correctLetters = $this->normalizeImportedCorrectAnswers($dapAnDung, $loai, $options);

            if ('' === $dapAnDung && empty($correctLetters)) {
                throw new InvalidArgumentException('Dòng ' . $rowNumber . ': chưa xác định được đáp án đúng.');
            }

            foreach ($options as $index => $option) {
                $options[$index]['is_correct'] = in_array($option['label'], $correctLetters, true);
            }

            foreach ($options as $option) {
                $field = 'dap_an_' . strtolower($option['label']);

                if (array_key_exists($field, $answerColumns)) {
                    $answerColumns[$field] = $option['text'];
                }
            }

            $dapAnDung = empty($correctLetters) ? $dapAnDung : implode(',', $correctLetters);
            $optionsJson = json_encode(array_values($options), JSON_UNESCAPED_UNICODE);
        } elseif ('NOI' === $loai) {
            if (empty($pairs)) {
                throw new InvalidArgumentException('Dòng ' . $rowNumber . ': câu hỏi nối cần dữ liệu cặp theo dạng "vế trái -> vế phải".');
            }

            $pairsJson = json_encode(array_values($pairs), JSON_UNESCAPED_UNICODE);
            $dapAnDung = null;
        }

        return array_merge($answerColumns, [
            'noi_dung' => $noiDung,
            'loai' => $loai,
            'do_kho' => $doKho,
            'dap_an_dung' => '' !== $dapAnDung ? $dapAnDung : null,
            'giai_thich' => $this->nullableImportValue($row['giai_thich'] ?? null),
            'monhoc_id' => $this->resolveImportedForeignIdFromMap(
                $row['monhoc_id'] ?? null,
                $request->input('monhoc_id'),
                $monhocMap,
                'Môn học',
                $rowNumber
            ),
            'category_id' => $this->normalizeQuestionCategoryIdFromMap(
                $this->resolveImportedForeignIdFromMap(
                    $row['category_id'] ?? null,
                    $request->input('category_id'),
                    $categoryMap,
                    'Danh mục',
                    $rowNumber
                ),
                $categoryMap,
                $rowNumber
            ),
            'chuong' => $this->nullableImportValue($row['chuong'] ?? null),
            'tag' => $this->nullableImportValue($row['tag'] ?? null)
                ?? $this->nullableImportValue($request->input('tag')),
            'pairs_json' => $pairsJson,
            'options_json' => $optionsJson,
            'parent_id' => null,
            'trang_thai' => CenterQuestionBankConstants::STATUS_ACTIVE,
            'is_public' => CenterQuestionBankConstants::ACCESS_PUBLIC,
            'access_scope' => 'public',
            'created_by' => session('emailtrungtam'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get accepted import column aliases.
     *
     * @return array
     */
    private function importColumnAliases(): array
    {
        return [
            'noi_dung' => ['noi_dung', 'noidung', 'question', 'content', 'cauhoi'],
            'loai' => ['loai', 'loaicauhoi', 'loai_cau_hoi', 'type', 'questiontype'],
            'dap_an_a' => ['dap_an_a', 'dapana', 'a', 'optiona', 'answera'],
            'dap_an_b' => ['dap_an_b', 'dapanb', 'b', 'optionb', 'answerb'],
            'dap_an_c' => ['dap_an_c', 'dapanc', 'c', 'optionc', 'answerc'],
            'dap_an_d' => ['dap_an_d', 'dapand', 'd', 'optiond', 'answerd'],
            'dap_an_e' => ['dap_an_e', 'dapane', 'e', 'optione', 'answere'],
            'dap_an_f' => ['dap_an_f', 'dapanf', 'f', 'optionf', 'answerf'],
            'dap_an_g' => ['dap_an_g', 'dapang', 'g', 'optiong', 'answerg'],
            'dap_an_h' => ['dap_an_h', 'dapanh', 'h', 'optionh', 'answerh'],
            'dap_an_dung' => ['dap_an_dung', 'dapandung', 'correct', 'correctanswer', 'answerkey'],
            'do_kho' => ['do_kho', 'dokho', 'difficulty', 'level'],
            'chuong' => ['chuong', 'chapter'],
            'giai_thich' => ['giai_thich', 'giaithich', 'explanation', 'note'],
            'tag' => ['tag', 'tags', 'keyword', 'keywords'],
            'monhoc_id' => ['monhoc_id', 'monhocid', 'subject_id', 'subjectid'],
            'category_id' => ['category_id', 'categoryid', 'danhmuc_id', 'danhmucid'],
            'options_json' => ['options_json', 'optionsjson'],
            'pairs_json' => ['pairs_json', 'pairsjson'],
        ];
    }

    /**
     * Normalize import column key.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeImportColumnKey($value): string
    {
        $normalized = Str::ascii((string)$value);
        $normalized = strtolower(trim($normalized));

        return preg_replace('/[^a-z0-9]+/', '', $normalized) ?? '';
    }

    /**
     * Normalize imported value.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeImportValue($value): string
    {
        if (null === $value) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        $stringValue = str_replace("\xc2\xa0", ' ', (string)$value);

        return trim($stringValue);
    }

    /**
     * Convert imported value to nullable string.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function nullableImportValue($value): ?string
    {
        $normalized = $this->normalizeImportValue($value);

        return '' !== $normalized ? $normalized : null;
    }

    /**
     * Normalize imported question type.
     *
     * @param string $value
     *
     * @return string
     */
    private function normalizeImportedQuestionType(string $value): string
    {
        $type = strtoupper(trim($value));

        return match ($type) {
            '', 'TRAC_NGHIEM', 'CHON_MOT', 'TN1', '1_LUA_CHON', 'SINGLE' => 'CHON_MOT',
            'TRUE_FALSE', 'DUNG_SAI' => 'DUNG_SAI',
            'CHON_NHIEU', 'TNN', 'TN2', 'NHIEU_LUA_CHON', 'MULTIPLE' => 'CHON_NHIEU',
            'NOI', 'MATCHING' => 'NOI',
            'TL_NGAN', 'NGAN', 'SHORT_ANSWER', 'DICH_CAU', 'VIET_LAI_CAU' => 'TL_NGAN',
            'TL_DAI', 'DAI', 'LONG_ANSWER', 'ESSAY', 'TU_LUAN', 'DICH_DOAN' => 'TL_DAI',
            'CHON_HINH_ANH', 'PICTURE_CHOICE', 'IMAGE_CHOICE' => 'CHON_HINH_ANH',
            default => throw new InvalidArgumentException('Loại câu hỏi "' . $value . '" không được hỗ trợ khi import.'),
        };
    }

    /**
     * Normalize imported difficulty.
     *
     * @param string $value
     *
     * @return string
     */
    private function normalizeImportedDifficulty(string $value): string
    {
        $difficulty = strtolower(trim($value));

        return match ($difficulty) {
            '', '2', 'tb', 'trungbinh', 'trung_binh', 'medium' => 'trung_binh',
            '1', 'de', 'easy' => 'de',
            '3', 'kho', 'hard' => 'kho',
            default => 'trung_binh',
        };
    }

    /**
     * Extract imported answer options.
     *
     * @param array $row
     *
     * @return array
     */
    private function extractImportedOptions(array $row): array
    {
        $rawOptionsJson = $this->normalizeImportValue($row['options_json'] ?? null);

        if ('' !== $rawOptionsJson) {
            $decoded = json_decode($rawOptionsJson, true);

            if (is_array($decoded)) {
                return collect($decoded)
                    ->values()
                    ->map(function ($option, $index) {
                        if (is_array($option)) {
                            $text = $this->normalizeImportValue($option['text'] ?? $option['content'] ?? '');
                            $isCorrect = !empty($option['is_correct']);
                        } else {
                            $text = $this->normalizeImportValue($option);
                            $isCorrect = false;
                        }

                        if ('' === $text) {
                            return null;
                        }

                        return [
                            'label' => self::LETTERS[$index] ?? Str::upper(Str::random(1)),
                            'text' => $text,
                            'is_correct' => $isCorrect,
                        ];
                    })
                    ->filter()
                    ->values()
                    ->all();
            }
        }

        return collect(self::LETTERS)
            ->map(function ($letter) use ($row) {
                $field = 'dap_an_' . strtolower($letter);
                $value = $this->normalizeImportValue($row[$field] ?? null);

                if ('' === $value) {
                    return null;
                }

                $isCorrect = false;

                if (str_starts_with($value, '*')) {
                    $value = ltrim(substr($value, 1));
                    $isCorrect = true;
                }

                return [
                    'label' => $letter,
                    'text' => $value,
                    'is_correct' => $isCorrect,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Extract imported matching pairs.
     *
     * @param array $row
     *
     * @return array
     */
    private function extractImportedPairs(array $row): array
    {
        $rawPairsJson = $this->normalizeImportValue($row['pairs_json'] ?? null);

        if ('' !== $rawPairsJson) {
            $decoded = json_decode($rawPairsJson, true);

            if (is_array($decoded)) {
                return collect($decoded)
                    ->map(function ($pair) {
                        if (!is_array($pair)) {
                            return null;
                        }

                        $left = $this->normalizeImportValue($pair['left'] ?? '');
                        $right = $this->normalizeImportValue($pair['right'] ?? '');

                        if ('' === $left || '' === $right) {
                            return null;
                        }

                        return [
                            'id' => (string)Str::uuid(),
                            'left' => $left,
                            'right' => $right,
                        ];
                    })
                    ->filter()
                    ->values()
                    ->all();
            }
        }

        return collect(self::LETTERS)
            ->map(function ($letter) use ($row) {
                $field = 'dap_an_' . strtolower($letter);
                $value = $this->normalizeImportValue($row[$field] ?? null);

                if ('' === $value) {
                    return null;
                }

                foreach (['->', '=>', '|', ' - '] as $separator) {
                    if (!str_contains($value, $separator)) {
                        continue;
                    }

                    [$left, $right] = array_map('trim', explode($separator, $value, 2));

                    if ('' === $left || '' === $right) {
                        return null;
                    }

                    return [
                        'id' => (string)Str::uuid(),
                        'left' => $left,
                        'right' => $right,
                    ];
                }

                return null;
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Normalize imported correct answers.
     *
     * @param string $value
     * @param string $type
     * @param array $options
     *
     * @return array
     */
    private function normalizeImportedCorrectAnswers(string $value, string $type, array $options): array
    {
        $markedOptions = collect($options)
            ->filter(fn ($option) => !empty($option['is_correct']))
            ->pluck('label')
            ->values()
            ->all();

        if (!empty($markedOptions)) {
            return $markedOptions;
        }

        $normalizedValue = strtoupper(trim($value));

        if ('DUNG_SAI' === $type) {
            return match ($normalizedValue) {
                'A', 'TRUE', '1', 'DUNG', 'ĐÚNG' => ['A'],
                'B', 'FALSE', '0', 'SAI' => ['B'],
                default => $this->matchCorrectAnswerByOptionText($value, $options),
            };
        }

        if ('' === $normalizedValue) {
            return $this->matchCorrectAnswerByOptionText($value, $options);
        }

        $tokens = preg_split('/[\s,;|\/]+/', $normalizedValue) ?: [];
        $letters = collect($tokens)
            ->map(fn ($token) => trim($token))
            ->filter(fn ($token) => '' !== $token)
            ->map(function ($token) {
                if (in_array($token, self::LETTERS, true)) {
                    return $token;
                }

                return null;
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (!empty($letters)) {
            return $letters;
        }

        return $this->matchCorrectAnswerByOptionText($value, $options);
    }

    /**
     * Match correct answer by option text.
     *
     * @param string $value
     * @param array $options
     *
     * @return array
     */
    private function matchCorrectAnswerByOptionText(string $value, array $options): array
    {
        $expected = mb_strtolower(trim($value));

        if ('' === $expected) {
            return [];
        }

        return collect($options)
            ->filter(function ($option) use ($expected) {
                return mb_strtolower(trim((string)($option['text'] ?? ''))) === $expected;
            })
            ->pluck('label')
            ->values()
            ->all();
    }

    /**
     * Resolve imported foreign key value against a pre-loaded in-memory map.
     *
     * @param mixed $rowValue
     * @param mixed $fallbackValue
     * @param array $map
     * @param string $label
     * @param int $rowNumber
     *
     * @return int|null
     */
    private function resolveImportedForeignIdFromMap($rowValue, $fallbackValue, array $map, string $label, int $rowNumber): ?int
    {
        $rawValue = $this->normalizeImportValue($rowValue);
        $resolvedId = null;

        if ('' !== $rawValue && is_numeric($rawValue)) {
            $resolvedId = (int)$rawValue;
        } elseif (!empty($fallbackValue) && is_numeric($fallbackValue)) {
            $resolvedId = (int)$fallbackValue;
        }

        if (null === $resolvedId) {
            return null;
        }

        if (!isset($map[$resolvedId])) {
            throw new InvalidArgumentException('Dòng ' . $rowNumber . ': ' . $label . ' #' . $resolvedId . ' không tồn tại.');
        }

        return $resolvedId;
    }

    /**
     * Resolve imported foreign key value with a direct DB lookup.
     *
     * @param mixed $rowValue
     * @param mixed $fallbackValue
     * @param string $table
     * @param string $label
     * @param int $rowNumber
     *
     * @return int|null
     */
    private function resolveImportedForeignId($rowValue, $fallbackValue, string $table, string $label, int $rowNumber): ?int
    {
        $rawValue = $this->normalizeImportValue($rowValue);
        $resolvedId = null;

        if ('' !== $rawValue && is_numeric($rawValue)) {
            $resolvedId = (int)$rawValue;
        } elseif (!empty($fallbackValue) && is_numeric($fallbackValue)) {
            $resolvedId = (int)$fallbackValue;
        }

        if (null === $resolvedId) {
            return null;
        }

        if (!DB::table($table)->where('id', $resolvedId)->exists()) {
            throw new InvalidArgumentException('Dòng ' . $rowNumber . ': ' . $label . ' #' . $resolvedId . ' không tồn tại.');
        }

        return $resolvedId;
    }

    /**
     * Build an in-memory map of valid monhoc IDs from the rows and the request-level fallback.
     *
     * @param array $rows
     * @param mixed $fallbackMonhocId
     *
     * @return array<int, bool>
     */
    private function buildImportMonhocMap(array $rows, $fallbackMonhocId): array
    {
        $ids = collect($rows)
            ->map(fn ($row) => $row['data']['monhoc_id'] ?? null)
            ->push($fallbackMonhocId)
            ->filter(fn ($v) => null !== $v && '' !== $this->normalizeImportValue($v) && is_numeric($v))
            ->map(fn ($v) => (int)$v)
            ->unique()
            ->values()
            ->all();

        if (empty($ids)) {
            return [];
        }

        return DB::table('table_center_monhoc')
            ->whereIn('id', $ids)
            ->pluck('id')
            ->mapWithKeys(fn ($id) => [(int)$id => true])
            ->all();
    }

    /**
     * Build an in-memory map of valid question category IDs from the rows and the request-level fallback.
     *
     * @param array $rows
     * @param mixed $fallbackCategoryId
     *
     * @return array<int, object>
     */
    private function buildImportCategoryMap(array $rows, $fallbackCategoryId): array
    {
        $ids = collect($rows)
            ->map(fn ($row) => $row['data']['category_id'] ?? null)
            ->push($fallbackCategoryId)
            ->filter(fn ($v) => null !== $v && '' !== $this->normalizeImportValue($v) && is_numeric($v))
            ->map(fn ($v) => (int)$v)
            ->unique()
            ->values()
            ->all();

        if (empty($ids)) {
            return [];
        }

        return DB::table('table_center_category')
            ->whereIn('id', $ids)
            ->whereIn('loai', $this->getQuestionCategoryTypes())
            ->get()
            ->mapWithKeys(fn ($category) => [(int)$category->id => $category])
            ->all();
    }

    /**
     * Validate that the given category ID exists in the pre-loaded category map.
     *
     * @param int|null $categoryId
     * @param array $categoryMap
     * @param int $rowNumber
     *
     * @return int|null
     */
    private function normalizeQuestionCategoryIdFromMap(?int $categoryId, array $categoryMap, int $rowNumber): ?int
    {
        if (null === $categoryId) {
            return null;
        }

        if (!isset($categoryMap[$categoryId])) {
            throw new InvalidArgumentException('Dòng ' . $rowNumber . ': Danh mục câu hỏi không hợp lệ.');
        }

        return $categoryId;
    }

    /**
     * Normalize and validate the selected question category.
     *
     * @param mixed $categoryId
     *
     * @return int|null
     */
    private function normalizeQuestionCategoryId(mixed $categoryId): ?int
    {
        if (empty($categoryId)) {
            return null;
        }

        $normalizedId = (int)$categoryId;
        $category = $this->questionBankRepository->findAllowedCategoryById($normalizedId);

        if (!$category) {
            throw new InvalidArgumentException('Danh mục câu hỏi không hợp lệ.');
        }

        return $normalizedId;
    }

    /**
     * Get allowed question category types.
     *
     * @return array<int, string>
     */
    private function getQuestionCategoryTypes(): array
    {
        return CenterQuestionBankConstants::CATEGORY_TYPES;
    }

    /**
     * Read spreadsheet rows preserving rich text formatting.
     *
     * @param UploadedFile $file
     *
     * @return array
     */
    private function readSpreadsheetRowsWithRichText(UploadedFile $file): array
    {
        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestDataRow();
            $highestColumn = $worksheet->getHighestDataColumn();
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

            $rows = [];

            for ($rowIndex = 1; $rowIndex <= $highestRow; $rowIndex++) {
                $rowCells = [];

                for ($colIndex = 1; $colIndex <= $highestColumnIndex; $colIndex++) {
                    $coordinate = Coordinate::stringFromColumnIndex($colIndex) . $rowIndex;
                    $cell = $worksheet->getCell($coordinate);
                    $rowCells[] = $this->extractFormattedCellValue($cell);
                }
                $rows[] = $rowCells;
            }

            return $rows;
        } catch (Throwable) {
            $sheets = Excel::toArray(new class() implements ToArray {
                public function array(array $array): void
                {
                }
            }, $file);

            return $sheets[0] ?? [];
        }
    }

    /**
     * Extract cell value preserving rich text formatting tags.
     *
     * @param Cell $cell
     *
     * @return string
     */
    private function extractFormattedCellValue(Cell $cell): string
    {
        $val = $cell->getValue();

        if ($val instanceof RichText) {
            $html = '';

            foreach ($val->getRichTextElements() as $element) {
                $text = $element->getText();

                if ('' === $text) {
                    continue;
                }

                $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

                if ($element instanceof Run) {
                    $font = $element->getFont();

                    if ($font) {
                        $isBold = (bool)$font->getBold();
                        $isItalic = (bool)$font->getItalic();
                        $isUnderline = $font->getUnderline() && 'none' !== $font->getUnderline();
                        $isStrike = (bool)$font->getStrikethrough();

                        if ($isBold) {
                            $escaped = '<b>' . $escaped . '</b>';
                        }

                        if ($isItalic) {
                            $escaped = '<i>' . $escaped . '</i>';
                        }

                        if ($isUnderline) {
                            $escaped = '<u>' . $escaped . '</u>';
                        }

                        if ($isStrike) {
                            $escaped = '<s>' . $escaped . '</s>';
                        }
                    }
                }

                $html .= $escaped;
            }

            return $html;
        }

        $formatted = (string)($cell->getFormattedValue() ?? '');

        if (str_contains($formatted, '**')) {
            $formatted = preg_replace('/\*\*(.+?)\*\*/us', '<b>$1</b>', $formatted) ?? $formatted;
        }

        return $formatted;
    }
}
