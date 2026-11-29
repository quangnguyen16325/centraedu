<?php

namespace App\Imports;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\RichText\Run;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

class QuestionGroupImport implements ToArray
{
    private const REQUIRED_COLUMNS = ['ten_nhom', 'noi_dung_cau_hoi'];
    private const MAX_DATA_ROWS = 5000;
    private const MAX_GROUPS = 1000;
    private const MAX_GROUP_NAME_LENGTH = 255;
    private const MAX_PASSAGE_LENGTH = 65535;
    private const MAX_QUESTION_LENGTH = 500;
    private const MAX_ANSWER_LENGTH = 10000;
    private const MAX_EXPLANATION_LENGTH = 1000;
    private const ANSWER_COLUMNS = [
        'dap_an_a',
        'dap_an_b',
        'dap_an_c',
        'dap_an_d',
        'dap_an_e',
        'dap_an_f',
        'dap_an_g',
        'dap_an_h',
    ];

    /**
     * Capture spreadsheet rows.
     *
     * @param array $array
     *
     * @return void
     */
    public function array(array $array): void
    {
    }

    /**
     * Parse a question group spreadsheet.
     *
     * @param UploadedFile $file
     * @param int|null $defaultSubjectId
     * @param int|null $defaultCategoryId
     * @param array $allowedSubjectIds
     * @param array $allowedCategoryIds
     * @param array $excludedRows
     *
     * @return array
     */
    public function parse(
        UploadedFile $file,
        ?int $defaultSubjectId,
        ?int $defaultCategoryId,
        array $allowedSubjectIds = [],
        array $allowedCategoryIds = [],
        array $excludedRows = []
    ): array {
        $rows = $this->readSpreadsheetRowsWithRichText($file);

        if ([] === $rows) {
            throw new InvalidArgumentException('File import không có dữ liệu.');
        }

        [$headerIndex, $columns] = $this->findHeader($rows);
        $dataRows = array_slice($rows, $headerIndex + 1, null, true);

        if (count($dataRows) > self::MAX_DATA_ROWS) {
            throw new InvalidArgumentException(
                'File import không được vượt quá ' . number_format(self::MAX_DATA_ROWS) . ' dòng dữ liệu.'
            );
        }

        $groups = [];
        $errors = [];
        $currentKey = null;
        $excludedRowNumbers = array_fill_keys(array_map('intval', $excludedRows), true);

        foreach ($dataRows as $index => $row) {
            $rowNumber = $index + 1;

            if (isset($excludedRowNumbers[$rowNumber])) {
                continue;
            }

            $data = $this->mapRow($row, $columns);

            if ($this->isEmptyRow($data)) {
                continue;
            }

            $groupName = trim((string)($data['ten_nhom'] ?? ''));
            $declaresGroup = '' !== $groupName;

            if ($declaresGroup) {
                $currentKey = Str::lower($groupName);

                try {
                    $this->validateGroupIdentity($groupName);

                    if (isset($groups[$currentKey])) {
                        $this->validateRepeatedGroup($groups[$currentKey], $data, $rowNumber);
                    } else {
                        if (count($groups) >= self::MAX_GROUPS) {
                            throw new InvalidArgumentException(
                                'File import không được vượt quá ' . number_format(self::MAX_GROUPS) . ' nhóm.'
                            );
                        }

                        $groups[$currentKey] = $this->makeGroup(
                            $data,
                            $defaultSubjectId,
                            $defaultCategoryId,
                            $rowNumber
                        );
                    }
                } catch (InvalidArgumentException $exception) {
                    $errors[] = $this->error($rowNumber, $exception->getMessage());
                    $currentKey = null;

                    continue;
                }
            }

            if (null === $currentKey) {
                $errors[] = $this->error($rowNumber, 'Chưa xác định nhóm cha. Hãy nhập Tên nhóm.');

                continue;
            }

            $questionContent = trim((string)($data['noi_dung_cau_hoi'] ?? ''));

            if ('' === $questionContent) {
                if ($declaresGroup && !$this->hasQuestionData($data)) {
                    continue;
                }

                $errors[] = $this->error($rowNumber, 'Nội dung câu hỏi con không được để trống.');

                continue;
            }

            try {
                $groups[$currentKey]['questions'][] = $this->makeQuestion(
                    $data,
                    $rowNumber,
                    $groups[$currentKey]['default_category_id']
                );
            } catch (InvalidArgumentException $exception) {
                $errors[] = $this->error($rowNumber, $exception->getMessage());
            }
        }

        [$groups, $referenceErrors] = $this->filterInvalidReferences(
            array_values($groups),
            $allowedSubjectIds,
            $allowedCategoryIds
        );
        $errors = array_merge($errors, $referenceErrors);
        $validGroups = [];

        foreach ($groups as $group) {
            if ([] === $group['questions']) {
                $errors[] = $this->error($group['row_number'], 'Nhóm không có câu hỏi con hợp lệ.');

                continue;
            }

            $group['source_row'] = $group['row_number'];
            unset($group['default_category_id'], $group['row_number']);
            $validGroups[] = $group;
        }

        if ([] === $validGroups && [] === $errors) {
            throw new InvalidArgumentException('File import không có nhóm câu hỏi hợp lệ.');
        }

        return [
            'groups' => $validGroups,
            'errors' => $errors,
        ];
    }

    /**
     * Create the standard import template.
     *
     * @return string
     */
    public function createTemplate(): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Question groups');
        $headers = array_keys($this->columnAliases());
        $sheet->fromArray($headers, null, 'A1');
        $sheet->fromArray([
            'Bài đọc mẫu 01',
            'Đọc đoạn văn và trả lời câu hỏi.',
            2,
            'Nội dung câu hỏi thứ nhất?',
            'CHON_MOT',
            'trung_binh',
            'Đáp án A',
            'Đáp án B',
            'Đáp án C',
            'Đáp án D',
            '',
            '',
            '',
            '',
            'A',
            'Giải thích đáp án.',
        ], null, 'A2');
        $sheet->fromArray([
            '',
            '',
            '',
            'Nội dung câu hỏi thứ hai?',
            'CHON_NHIEU',
            'de',
            'Đáp án A',
            'Đáp án B',
            'Đáp án C',
            'Đáp án D',
            '',
            '',
            '',
            '',
            'A,C',
            '',
        ], null, 'A3');
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:P1')->getFont()->setBold(true);
        $sheet->getStyle('A1:P1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FF801C1C');
        $sheet->getStyle('A1:P1')->getFont()->getColor()->setARGB('FFFFFFFF');

        foreach (range('A', 'P') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $guide = $spreadsheet->createSheet();
        $guide->setTitle('Hướng dẫn');
        $guide->fromArray([
            ['Cột', 'Mức độ', 'Quy tắc và giá trị mặc định'],
            ['ten_nhom', 'Bắt buộc trong file', 'Cột phải tồn tại. Giá trị bắt buộc tại dòng khai báo nhóm; tối đa 255 ký tự.'],
            ['tieu_de_passage', 'Tùy chọn', 'Tiêu đề hoặc nội dung passage; để trống sẽ lưu chuỗi rỗng.'],
            ['tron_cau', 'Tùy chọn', 'Số nguyên không âm; để trống mặc định 0.'],
            ['noi_dung_cau_hoi', 'Bắt buộc trong file', 'Cột phải tồn tại. Giá trị bắt buộc tại mỗi dòng câu con; tối đa 500 ký tự.'],
            ['loai_cau_hoi', 'Tùy chọn', 'CHON_MOT, CHON_NHIEU, DUNG_SAI, TL_NGAN hoặc TL_DAI; để trống mặc định CHON_MOT.'],
            ['do_kho', 'Tùy chọn', 'de, trung_binh hoặc kho; để trống mặc định de.'],
            ['dap_an_a ... dap_an_h', 'Theo loại câu hỏi', 'Câu lựa chọn cần ít nhất 2 đáp án liên tục từ A và không trùng nội dung; câu tự luận phải để trống.'],
            ['dap_an_dung', 'Theo loại câu hỏi', 'Câu chọn một/đúng sai cần đúng 1 ký tự; chọn nhiều cần ít nhất 2; câu tự luận phải để trống.'],
            ['giai_thich', 'Tùy chọn', 'Giải thích đáp án; tối đa 1.000 ký tự.'],
            ['', '', 'Có thể dùng một dòng riêng để khai báo nhóm cha, sau đó nhập các câu con ở những dòng kế tiếp.'],
            ['', '', 'Dòng câu con kế tiếp để trống ten_nhom sẽ kế thừa nhóm gần nhất. Dòng lỗi bị bỏ qua, các dòng hợp lệ vẫn được import.'],
        ], null, 'A1');
        $guide->getStyle('A1:C1')->getFont()->setBold(true);
        $guide->getStyle('A1:C1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FF801C1C');
        $guide->getStyle('A1:C1')->getFont()->getColor()->setARGB('FFFFFFFF');
        $guide->getColumnDimension('A')->setWidth(28);
        $guide->getColumnDimension('B')->setWidth(20);
        $guide->getColumnDimension('C')->setWidth(92);
        $guide->getStyle('A1:C13')->getAlignment()->setWrapText(true)->setVertical('top');
        $spreadsheet->setActiveSheetIndex(0);

        $path = tempnam(sys_get_temp_dir(), 'question-group-template-');

        if (false === $path) {
            throw new InvalidArgumentException('Không thể tạo file Excel mẫu.');
        }

        $xlsxPath = $path . '.xlsx';
        (new Xlsx($spreadsheet))->save($xlsxPath);
        @unlink($path);

        return $xlsxPath;
    }

    /**
     * Find and normalize the header row.
     *
     * @param array $rows
     *
     * @return array
     */
    private function findHeader(array $rows): array
    {
        $candidateIndex = null;
        $candidateColumns = [];

        foreach (array_slice($rows, 0, 10, true) as $index => $row) {
            $columns = [];

            foreach ($row as $columnIndex => $value) {
                $key = $this->resolveColumn((string)$value);

                if (null !== $key) {
                    $columns[$columnIndex] = $key;
                }
            }

            if (count($columns) > count($candidateColumns)) {
                $candidateIndex = $index;
                $candidateColumns = $columns;
            }

            if ([] === array_diff(self::REQUIRED_COLUMNS, $columns)) {
                $this->validateHeaderColumns($columns);

                return [$index, $columns];
            }
        }

        if (null !== $candidateIndex && [] !== $candidateColumns) {
            $this->validateHeaderColumns($candidateColumns);
            $missingColumns = array_diff(self::REQUIRED_COLUMNS, $candidateColumns);

            throw new InvalidArgumentException(
                'Thiếu cột bắt buộc: ' . implode(', ', $missingColumns) . '.'
            );
        }

        throw new InvalidArgumentException('Không tìm thấy dòng tiêu đề chuẩn trong 10 dòng đầu của file.');
    }

    /**
     * Validate resolved header columns.
     *
     * @param array $columns
     *
     * @return void
     */
    private function validateHeaderColumns(array $columns): void
    {
        $duplicateColumns = array_diff_assoc($columns, array_unique($columns));

        if ([] !== $duplicateColumns) {
            throw new InvalidArgumentException(
                'Dòng tiêu đề có cột bị lặp: ' . implode(', ', array_unique($duplicateColumns)) . '.'
            );
        }
    }

    /**
     * Map a spreadsheet row to named columns.
     *
     * @param array $row
     * @param array $columns
     *
     * @return array
     */
    private function mapRow(array $row, array $columns): array
    {
        $data = [];

        foreach ($columns as $index => $key) {
            $data[$key] = $row[$index] ?? null;
        }

        return $data;
    }

    /**
     * Build normalized group data.
     *
     * @param array $data
     * @param int|null $defaultSubjectId
     * @param int|null $defaultCategoryId
     * @param int $rowNumber
     *
     * @return array
     */
    private function makeGroup(
        array $data,
        ?int $defaultSubjectId,
        ?int $defaultCategoryId,
        int $rowNumber
    ): array {
        $shuffleCount = $this->nonNegativeInteger($data['tron_cau'] ?? null, 'Trộn câu');
        $title = trim((string)($data['tieu_de_passage'] ?? ''));
        $this->validateLength($title, self::MAX_PASSAGE_LENGTH, 'Tiêu đề passage');

        return [
            'row_number' => $rowNumber,
            'info' => [
                'ten_nhom' => trim((string)$data['ten_nhom']),
                'tieu_de' => $title,
                'mo_ta' => $title,
                'so_cau_tron' => $shuffleCount,
                'file_dinh_kem' => null,
                'monhoc_id' => $defaultSubjectId,
            ],
            'default_category_id' => $defaultCategoryId,
            'questions' => [],
        ];
    }

    /**
     * Build normalized child question data.
     *
     * @param array $data
     * @param int $rowNumber
     * @param int|null $defaultCategoryId
     *
     * @return array
     */
    private function makeQuestion(array $data, int $rowNumber, ?int $defaultCategoryId): array
    {
        $content = trim((string)$data['noi_dung_cau_hoi']);
        $explanation = trim((string)($data['giai_thich'] ?? ''));
        $type = $this->normalizeQuestionType($data['loai_cau_hoi'] ?? null);
        $difficulty = $this->normalizeDifficulty($data['do_kho'] ?? null);
        $answers = [];
        $answerLabels = [];

        $this->validateLength($content, self::MAX_QUESTION_LENGTH, 'Nội dung câu hỏi');
        $this->validateLength($explanation, self::MAX_EXPLANATION_LENGTH, 'Giải thích');

        foreach (self::ANSWER_COLUMNS as $index => $column) {
            $answerText = trim((string)($data[$column] ?? ''));

            if ('' === $answerText) {
                continue;
            }

            $label = chr(65 + $index);
            $this->validateLength($answerText, self::MAX_ANSWER_LENGTH, 'Đáp án ' . $label);
            $answerLabels[] = $label;
            $answers[] = [
                'text' => $answerText,
                'type' => 'text',
                'is_correct' => false,
                'match_key' => '',
            ];
        }

        $this->validateAnswerSequence($answerLabels);
        $this->validateDuplicateAnswers($answers);
        $correctLetters = $this->correctLetters($data['dap_an_dung'] ?? null);
        $this->validateAnswersForType($type, $answers, $answerLabels, $correctLetters);

        foreach ($answers as $index => &$answer) {
            $answer['is_correct'] = in_array($answerLabels[$index], $correctLetters, true);
        }
        unset($answer);

        return [
            'row_number' => $rowNumber,
            'noi_dung' => $content,
            'loai_cau_hoi' => $type,
            'do_kho' => $difficulty,
            'file_dinh_kem' => null,
            'answers' => $answers,
            'correct_letters' => $correctLetters,
            'giai_thich' => $explanation,
            'category_id' => $defaultCategoryId,
        ];
    }

    /**
     * Remove rows that reference unavailable classifications.
     *
     * @param array $groups
     * @param array $allowedSubjectIds
     * @param array $allowedCategoryIds
     *
     * @return array
     */
    private function filterInvalidReferences(
        array $groups,
        array $allowedSubjectIds,
        array $allowedCategoryIds
    ): array {
        $errors = [];
        $validGroups = [];

        foreach ($groups as $group) {
            $subjectId = $group['info']['monhoc_id'];

            if ([] !== $allowedSubjectIds && null !== $subjectId && !in_array($subjectId, $allowedSubjectIds, true)) {
                $errors[] = $this->error($group['row_number'], 'Môn học không tồn tại.');

                continue;
            }

            $group['questions'] = array_values(array_filter(
                $group['questions'],
                function (array $question) use ($allowedCategoryIds, &$errors): bool {
                    $categoryId = $question['category_id'];

                    if (
                        [] !== $allowedCategoryIds
                        && null !== $categoryId
                        && !in_array($categoryId, $allowedCategoryIds, true)
                    ) {
                        $errors[] = $this->error(
                            $question['row_number'],
                            'Danh mục không tồn tại hoặc không hoạt động.'
                        );

                        return false;
                    }

                    return true;
                }
            ));
            $validGroups[] = $group;
        }

        return [$validGroups, $errors];
    }

    /**
     * Resolve an import column name.
     *
     * @param string $value
     *
     * @return string|null
     */
    private function resolveColumn(string $value): ?string
    {
        $normalized = $this->normalizeKey($value);

        foreach ($this->columnAliases() as $key => $aliases) {
            if (in_array($normalized, array_map([$this, 'normalizeKey'], array_merge([$key], $aliases)), true)) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Get accepted import column aliases.
     *
     * @return array
     */
    private function columnAliases(): array
    {
        return [
            'ten_nhom' => ['group_name', 'tên nhóm'],
            'tieu_de_passage' => ['passage_title', 'tiêu đề passage', 'tieu_de'],
            'tron_cau' => ['shuffle_count', 'trộn câu'],
            'noi_dung_cau_hoi' => ['question', 'nội dung câu hỏi', 'noi_dung'],
            'loai_cau_hoi' => ['type', 'loại câu hỏi', 'loai'],
            'do_kho' => ['difficulty', 'độ khó'],
            'dap_an_a' => ['answer_a', 'đáp án a'],
            'dap_an_b' => ['answer_b', 'đáp án b'],
            'dap_an_c' => ['answer_c', 'đáp án c'],
            'dap_an_d' => ['answer_d', 'đáp án d'],
            'dap_an_e' => ['answer_e', 'đáp án e'],
            'dap_an_f' => ['answer_f', 'đáp án f'],
            'dap_an_g' => ['answer_g', 'đáp án g'],
            'dap_an_h' => ['answer_h', 'đáp án h'],
            'dap_an_dung' => ['correct_answer', 'đáp án đúng'],
            'giai_thich' => ['explanation', 'giải thích'],
        ];
    }

    /**
     * Normalize a column key.
     *
     * @param string $value
     *
     * @return string
     */
    private function normalizeKey(string $value): string
    {
        return preg_replace('/[^a-z0-9]+/', '', strtolower(Str::ascii(trim($value)))) ?? '';
    }

    /**
     * Normalize a question type.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeQuestionType($value): string
    {
        $normalized = strtoupper(trim((string)$value));

        if ('' === $normalized) {
            return 'CHON_MOT';
        }

        return match ($normalized) {
            '1', 'TL', 'TL_DAI' => 'TL_DAI',
            'TL_NGAN' => 'TL_NGAN',
            '2', 'CHON_NHIEU' => 'CHON_NHIEU',
            '3', '4', '5', 'CHON_MOT' => 'CHON_MOT',
            'DUNG_SAI' => 'DUNG_SAI',
            default => throw new InvalidArgumentException(
                'Loại câu hỏi không hợp lệ. Dùng CHON_MOT, CHON_NHIEU, DUNG_SAI, TL_NGAN hoặc TL_DAI.'
            ),
        };
    }

    /**
     * Normalize question difficulty.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeDifficulty($value): string
    {
        $normalized = strtolower(trim(Str::ascii((string)$value)));

        if ('' === $normalized) {
            return 'de';
        }

        return match ($normalized) {
            '1', 'de', 'easy' => 'de',
            '2', 'trung_binh', 'trung binh', 'medium' => 'trung_binh',
            '3', 'kho', 'hard' => 'kho',
            default => throw new InvalidArgumentException(
                'Độ khó không hợp lệ. Dùng de, trung_binh hoặc kho.'
            ),
        };
    }

    /**
     * Parse and validate correct answer letters.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function correctLetters($value): array
    {
        $rawValue = strtoupper(trim((string)$value));

        if ('' === $rawValue) {
            return [];
        }

        if ('' !== preg_replace('/[A-H,;|\/\s-]/', '', $rawValue)) {
            throw new InvalidArgumentException('Đáp án đúng chỉ được chứa các ký tự A đến H, phân cách bằng dấu phẩy.');
        }

        preg_match_all('/[A-H]/', $rawValue, $matches);

        if (count($matches[0]) !== count(array_unique($matches[0]))) {
            throw new InvalidArgumentException('Đáp án đúng không được lặp lại.');
        }

        return array_values($matches[0]);
    }

    /**
     * Validate a group identifier.
     *
     * @param string $groupName
     *
     * @return void
     */
    private function validateGroupIdentity(string $groupName): void
    {
        if ('' === $groupName) {
            throw new InvalidArgumentException('Tên nhóm không được để trống.');
        }

        $this->validateLength($groupName, self::MAX_GROUP_NAME_LENGTH, 'Tên nhóm');
    }

    /**
     * Validate repeated declarations of the same group name.
     *
     * @param array $group
     * @param array $data
     * @param int $rowNumber
     *
     * @return void
     */
    private function validateRepeatedGroup(array $group, array $data, int $rowNumber): void
    {
        $groupName = trim((string)($data['ten_nhom'] ?? ''));

        if ($groupName !== $group['info']['ten_nhom']) {
            throw new InvalidArgumentException(
                'Tên nhóm đã được khai báo ở dòng ' . $group['row_number'] . ' với tên nhóm khác.'
            );
        }

        foreach (['tieu_de_passage', 'tron_cau'] as $field) {
            if ('' !== trim((string)($data[$field] ?? ''))) {
                throw new InvalidArgumentException(
                    'Thông tin nhóm đã được khai báo ở dòng ' . $group['row_number']
                    . '. Các dòng sau chỉ cần để trống thông tin nhóm.'
                );
            }
        }
    }

    /**
     * Determine whether a row contains question-specific data.
     *
     * @param array $data
     *
     * @return bool
     */
    private function hasQuestionData(array $data): bool
    {
        $questionFields = array_merge(
            ['loai_cau_hoi', 'do_kho', 'dap_an_dung', 'giai_thich'],
            self::ANSWER_COLUMNS
        );

        foreach ($questionFields as $field) {
            if ('' !== trim((string)($data[$field] ?? ''))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Validate answer columns are continuous from A.
     *
     * @param array $answerLabels
     *
     * @return void
     */
    private function validateAnswerSequence(array $answerLabels): void
    {
        if ([] === $answerLabels) {
            return;
        }

        $lastIndex = ord(end($answerLabels)) - 65;
        $expected = array_map(fn (int $index): string => chr(65 + $index), range(0, $lastIndex));

        if ($expected !== $answerLabels) {
            throw new InvalidArgumentException('Các đáp án phải liên tục từ A, không được bỏ trống đáp án ở giữa.');
        }
    }

    /**
     * Reject duplicate answer contents.
     *
     * @param array $answers
     *
     * @return void
     */
    private function validateDuplicateAnswers(array $answers): void
    {
        $normalized = array_values(array_filter(
            array_map(
                fn (array $answer): string => strtolower(trim((string)$answer['text'])),
                $answers
            ),
            fn (string $answer): bool => '' !== $answer
        ));

        if (count($normalized) !== count(array_unique($normalized))) {
            throw new InvalidArgumentException('Nội dung các đáp án không được trùng nhau.');
        }
    }

    /**
     * Validate answer requirements for a question type.
     *
     * @param string $type
     * @param array $answers
     * @param array $answerLabels
     * @param array $correctLetters
     * @return void
     */
    private function validateAnswersForType(
        string $type,
        array $answers,
        array $answerLabels,
        array $correctLetters
    ): void {
        if (in_array($type, ['TL_NGAN', 'TL_DAI'], true)) {
            if ([] !== $answers || [] !== $correctLetters) {
                throw new InvalidArgumentException('Câu hỏi tự luận không được khai báo danh sách đáp án hoặc đáp án đúng.');
            }

            return;
        }

        if (count($answers) < 2) {
            throw new InvalidArgumentException('Câu hỏi lựa chọn phải có ít nhất 2 đáp án.');
        }

        if ([] === $correctLetters) {
            throw new InvalidArgumentException('Chưa khai báo đáp án đúng.');
        }

        if ([] !== array_diff($correctLetters, $answerLabels)) {
            throw new InvalidArgumentException('Đáp án đúng không khớp với danh sách đáp án.');
        }

        if ('CHON_MOT' === $type && 1 !== count($correctLetters)) {
            throw new InvalidArgumentException('Câu hỏi chọn một phải có đúng 1 đáp án đúng.');
        }

        if ('CHON_NHIEU' === $type && count($correctLetters) < 2) {
            throw new InvalidArgumentException('Câu hỏi chọn nhiều phải có ít nhất 2 đáp án đúng.');
        }

        if ('DUNG_SAI' === $type && (2 !== count($answers) || 1 !== count($correctLetters))) {
            throw new InvalidArgumentException('Câu hỏi đúng/sai phải có đúng 2 lựa chọn và đúng 1 đáp án đúng.');
        }
    }

    /**
     * Parse a non-negative integer.
     *
     * @param mixed $value
     * @param string $label
     *
     * @return int
     */
    private function nonNegativeInteger($value, string $label): int
    {
        $normalized = trim((string)$value);

        if ('' === $normalized) {
            return 0;
        }

        if (!ctype_digit($normalized)) {
            throw new InvalidArgumentException($label . ' phải là số nguyên không âm.');
        }

        if ((int)$normalized > 4294967295) {
            throw new InvalidArgumentException($label . ' vượt quá giới hạn cho phép.');
        }

        return (int)$normalized;
    }

    /**
     * Validate a text length against its storage limit.
     *
     * @param string $value
     * @param int $maximum
     * @param string $label
     *
     * @return void
     */
    private function validateLength(string $value, int $maximum, string $label): void
    {
        if (mb_strlen($value) > $maximum) {
            throw new InvalidArgumentException(
                $label . ' không được vượt quá ' . number_format($maximum, 0, ',', '.') . ' ký tự.'
            );
        }
    }

    /**
     * Determine whether a mapped row is empty.
     *
     * @param array $data
     *
     * @return bool
     */
    private function isEmptyRow(array $data): bool
    {
        return [] === array_filter($data, fn ($value): bool => null !== $value && '' !== trim((string)$value));
    }

    /**
     * Build an import error item.
     *
     * @param int $rowNumber
     * @param string $reason
     *
     * @return array
     */
    private function error(int $rowNumber, string $reason): array
    {
        return [
            'row' => $rowNumber,
            'reason' => $reason,
        ];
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
            $sheets = Excel::toArray($this, $file);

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
                        $isBold = (bool) $font->getBold();
                        $isItalic = (bool) $font->getItalic();
                        $isUnderline = $font->getUnderline() && 'none' !== $font->getUnderline();
                        $isStrike = (bool) $font->getStrikethrough();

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

            if (str_contains($html, '**')) {
                $html = preg_replace('/\*\*(.+?)\*\*/us', '<b>$1</b>', $html) ?? $html;
            }
            if (str_contains($html, '__')) {
                $html = preg_replace('/__([^_\n]+?)__/us', '<u>$1</u>', $html) ?? $html;
            }

            return $html;
        }

        $formatted = (string) ($cell->getFormattedValue() ?? '');

        if (str_contains($formatted, '**')) {
            $formatted = preg_replace('/\*\*(.+?)\*\*/us', '<b>$1</b>', $formatted) ?? $formatted;
        }
        if (str_contains($formatted, '__')) {
            $formatted = preg_replace('/__([^_\n]+?)__/us', '<u>$1</u>', $formatted) ?? $formatted;
        }

        return $formatted;
    }
}
