<?php

namespace App\Services\Center;

use App\Imports\QuestionGroupImport;
use App\Repository\Center\QuestionBankRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class AdminQuestionGroupService
{
    private const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    private const CHOICE_TYPES = ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'];
    private const NESTED_CHILD_TYPES = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
    private const SIMPLE_EDIT_TYPES = [
        'CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'NOI',
        'TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU',
    ];
    private const AUDIO_UPLOAD_EXTENSIONS = ['mp3', 'mp4'];
    private const IMAGE_UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    private const AUDIO_UPLOAD_MIME_PREFIXES = ['audio/'];
    private const IMAGE_UPLOAD_MIME_TYPES = ['image/jpeg', 'image/png'];

    public function __construct(
        private readonly GroupQuestionMediaService $groupQuestionMediaService,
        private readonly JftExamService $jftExamService,
        private readonly QuestionBankRepository $questionBankRepository,
        private readonly QuestionGroupImport $questionGroupImport
    ) {
    }

    /**
     * Import question groups from a spreadsheet.
     *
     * @param Request $request
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function importGroup(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,txt,xls,xlsx|max:5120',
            'monhoc_id' => 'nullable|integer|exists:table_center_monhoc,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'excluded_rows' => 'nullable|string|max:50000',
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($validator->errors()->first());
        }

        $excludedRows = json_decode((string)$request->input('excluded_rows', '[]'), true);

        if (!is_array($excludedRows) || count($excludedRows) > 5000) {
            throw new InvalidArgumentException('Danh sách dòng đã bỏ không hợp lệ.');
        }

        foreach ($excludedRows as $excludedRow) {
            if (!is_int($excludedRow) || $excludedRow < 1) {
                throw new InvalidArgumentException('Danh sách dòng đã bỏ không hợp lệ.');
            }
        }

        $excludedRows = array_values(array_unique($excludedRows));
        $parsed = $this->questionGroupImport->parse(
            $request->file('file'),
            $request->filled('monhoc_id') ? (int)$request->input('monhoc_id') : null,
            $request->filled('category_id') ? (int)$request->input('category_id') : null,
            $this->questionBankRepository->getSubjectOptions()
                ->pluck('id')
                ->map(fn ($id) => (int)$id)
                ->all(),
            $this->questionBankRepository->getCategoryOptions()
                ->pluck('id')
                ->map(fn ($id) => (int)$id)
                ->all(),
            $excludedRows
        );
        [$groups, $existingGroupErrors] = $this->questionBankRepository->filterExistingQuestionGroups(
            $parsed['groups']
        );
        $result = $this->questionBankRepository->importQuestionGroups(
            $groups,
            (string)session('emailtrungtam')
        );
        $result['errors'] = array_merge(
            $parsed['errors'],
            $existingGroupErrors,
            $result['errors']
        );

        return $result;
    }

    /**
     * Download the standard question group import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadGroupImportTemplate(): BinaryFileResponse
    {
        return response()
            ->download(
                $this->questionGroupImport->createTemplate(),
                'mau-import-cau-hoi-nhom.xlsx'
            )
            ->deleteFileAfterSend(true);
    }

    /**
     * Get question group index view data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getGroupIndexViewData(Request $request): array
    {
        $query = DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
            ->select([
                'g.id',
                'g.ten_nhom',
                'g.tieu_de',
                'g.mo_ta',
                'g.file_dinh_kem',
                'g.created_at',
                'm.ten_monhoc',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS children_count'),
            ])
            ->orderByDesc('g.created_at');

        if ($request->filled('monhoc_id')) {
            $query->where('g.monhoc_id', (int)$request->input('monhoc_id'));
        }

        $keyword = trim((string)($request->input('q') ?: $request->input('search')));

        if ('' !== $keyword) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('g.ten_nhom', 'like', '%' . $keyword . '%')
                    ->orWhere('g.tieu_de', 'like', '%' . $keyword . '%')
                    ->orWhere('g.mo_ta', 'like', '%' . $keyword . '%');
            });
        }

        $fromDate = $request->input('tu_ngay') ?: $request->input('from_date');

        if (!empty($fromDate)) {
            try {
                $query->where('g.created_at', '>=', Carbon::parse($fromDate)->startOfDay());
            } catch (Throwable) {
            }
        }

        $toDate = $request->input('den_ngay') ?: $request->input('to_date');

        if (!empty($toDate)) {
            try {
                $query->where('g.created_at', '<=', Carbon::parse($toDate)->endOfDay());
            } catch (Throwable) {
            }
        }

        $totalGroups = DB::table('table_center_question_group')->count();
        $totalQuestions = DB::table('table_center_question_group_item')->count();

        $groups = $query->paginate(20);
        $groups->getCollection()->transform(function ($group) {
            $group->children_count = (int)($group->children_count ?? 0);
            $group->so_cau = $group->children_count;
            $group->created_at_display = $group->created_at ? Carbon::parse($group->created_at)->format('d/m/Y H:i') : '—';
            $preview = (string)($group->tieu_de ?: $group->mo_ta);
            $group->preview_description = '' !== trim($preview) ? Str::limit(strip_tags($preview), 95) : null;

            return $group;
        });

        $subjects = $this->getSubjectOptions();

        return [
            'groups' => $groups,
            'subjects' => $subjects,
            'groupSubOptions' => $this->formatGroupSubjectOptions($subjects),
            'categories' => $this->getQuestionCategories(),
            'totalGroups' => $totalGroups,
            'totalQuestions' => $totalQuestions,
        ];
    }

    /**
     * Get question group create view data.
     *
     * @return array
     */
    public function getGroupCreateViewData(): array
    {
        return [
            'subjects' => $this->getSubjectOptions(),
        ];
    }

    /**
     * Get question group show view data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupShowViewData(int $id): ?array
    {
        return $this->getGroupFormViewData($id, true);
    }

    /**
     * Get question group edit view data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupEditViewData(int $id): ?array
    {
        $data = $this->getGroupFormViewData($id, false);

        if (!$data) {
            return null;
        }

        $data['subjects'] = $this->getSubjectOptions();

        return $data;
    }

    /**
     * Prepare selected bank questions for the group editor.
     *
     * @param array $ids
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (empty($ids) || count($ids) > 50 || min($ids) < 1) {
            throw new InvalidArgumentException('Vui lòng chọn từ 1 đến 50 câu hỏi hợp lệ.');
        }

        $questions = $this->questionBankRepository->getStandaloneQuestionsByIds($ids)->keyBy('id');

        if ($questions->count() !== count($ids)) {
            throw new InvalidArgumentException('Có câu hỏi không còn trong ngân hàng. Vui lòng tải lại danh sách.');
        }

        return collect($ids)->map(function ($id) use ($questions) {
            $payload = $this->mapBankQuestionToQuestionPayload($questions->get($id));
            $payload['bank_question_id'] = $id;

            return $payload;
        })->all();
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param string $keyword
     * @param array $subjectIds
     *
     * @return Collection
     */
    public function searchBankQuestionsForGroup(string $keyword, array $subjectIds = []): Collection
    {
        $subjectIds = array_values(array_unique(array_map('intval', $subjectIds)));

        return $this->questionBankRepository->searchStandaloneQuestionsForGroup($keyword, $subjectIds);
    }

    /**
     * Search question groups available as copy sources.
     *
     * @param string $keyword
     * @param int|null $exceptId
     *
     * @return Collection
     */
    public function searchGroupsForGroup(string $keyword, ?int $exceptId = null): Collection
    {
        return $this->questionBankRepository->searchQuestionGroups($keyword, $exceptId);
    }

    /**
     * List questions in a source group for the picker.
     *
     * @param int $groupId
     *
     * @throws InvalidArgumentException
     *
     * @return Collection
     */
    public function getGroupPickerItems(int $groupId): Collection
    {
        if (!$this->questionBankRepository->questionGroupExists($groupId)) {
            throw new InvalidArgumentException('Không tìm thấy nhóm câu hỏi.');
        }

        return $this->questionBankRepository->getQuestionGroupItems($groupId)
            ->map(fn ($item) => $this->normalizeAdminGroupItem($item))
            ->map(fn ($item) => [
                'id' => $item->id,
                'noi_dung' => $item->noi_dung,
                'loai_cau_hoi' => $item->loai_cau_hoi,
                'dap_an' => $item->dap_an_parsed ?? [],
                'dap_an_dung' => $item->dap_an_dung ?? '',
                'options_json' => $item->options_json ?? null,
                'existing_file' => $item->file_dinh_kem ?? null,
                'media_files' => json_decode((string)($item->media_files ?? '[]'), true) ?: null,
            ]);
    }

    /**
     * Prepare selected group questions as independent copies.
     *
     * @param int $groupId
     * @param array $ids
     * @param int|null $targetGroupId
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function previewGroupItemsForGroup(int $groupId, array $ids, ?int $targetGroupId = null): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if ($groupId < 1 || ($targetGroupId && $groupId === $targetGroupId)) {
            throw new InvalidArgumentException('Vui lòng chọn một nhóm nguồn khác nhóm đang sửa.');
        }

        if (empty($ids) || count($ids) > 50 || min($ids) < 1) {
            throw new InvalidArgumentException('Vui lòng chọn từ 1 đến 50 câu hỏi hợp lệ.');
        }

        $items = $this->questionBankRepository->getQuestionGroupItemsByIds($ids, $groupId)->keyBy('id');

        if ($items->count() !== count($ids)) {
            throw new InvalidArgumentException('Có câu hỏi không còn trong nhóm nguồn. Vui lòng tải lại danh sách.');
        }

        return collect($ids)->map(function ($id) use ($items) {
            $payload = $this->mapGroupItemToQuestionPayload($items->get($id));
            $payload['source_group_item_id'] = $id;

            return $payload;
        })->all();
    }

    /**
     * @param Request $request
     *
     * @return int
     */
    public function createGroup(Request $request): int
    {
        @ini_set('max_execution_time', '0');
        @set_time_limit(0);

        $request->validate(
            ['ten_nhom' => ['required', 'string', 'max:255']],
            [
                'ten_nhom.required' => 'Vui lòng nhập tên nhóm câu hỏi.',
                'ten_nhom.max' => 'Tên nhóm câu hỏi không được quá 255 ký tự.',
            ]
        );

        $groupFile = null;

        if ($request->hasFile('file_dinh_kem')) {
            $path = $request->file('file_dinh_kem')->store('center_question_groups', 'r2');
            $groupFile = config('filesystems.disks.r2.url') . '/' . $path;
        }

        $questions = $this->trustSubmittedGroupQuestionSources(
            $this->decodeSubmittedGroupQuestions($request->input('questions_json', '[]'))
        );
        $questions = $this->groupQuestionMediaService->prepare($questions, $request);

        return DB::transaction(function () use ($request, $groupFile, $questions) {
            $groupId = DB::table('table_center_question_group')->insertGetId([
                'ten_nhom' => $request->ten_nhom,
                'tieu_de' => $request->tieu_de,
                'file_dinh_kem' => $groupFile,
                'so_cau_tron' => $request->so_cau_tron ?? 0,
                'shuffle_questions' => (bool)$request->input('shuffle_questions', $request->input('tron_cau', false)),
                'monhoc_id' => $request->monhoc_id ?: null,
                'mo_ta' => $request->mo_ta,
                'created_by' => session('emailtrungtam'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questions as $idx => $q) {
                $q = $this->attachGroupPictureChoiceOptionImages($q, $request, $idx);
                DB::table('table_center_question_group_item')->insert([
                    'group_id' => $groupId,
                    'question_id' => null,
                    'loai_cau_hoi' => $q['loai_cau_hoi'] ?? 'TL_DAI',
                    'do_kho' => $q['do_kho'] ?? 'trung_binh',
                    'noi_dung' => $q['noi_dung'] ?? '',
                    'file_dinh_kem' => $q['file_dinh_kem'] ?? null,
                    'media_files' => json_encode($q['media_files'] ?? [], JSON_UNESCAPED_UNICODE),
                    'dap_an' => json_encode([
                        'schema' => 'group_question_rich_v1',
                        'content_translations_json' => json_encode($this->jftExamService->translations($q['content_translations_json'] ?? null), JSON_UNESCAPED_UNICODE),
                        'answers' => $q['dap_an'] ?? [],
                        'dap_an_dung' => $q['dap_an_dung'] ?? null,
                        'giai_thich' => $q['giai_thich'] ?? null,
                        'options_json' => $q['options_json'] ?? null,
                        'pairs_json' => $q['pairs_json'] ?? null,
                        'source_bank_id' => $q['bank_question_id'] ?? null,
                        'source_group_item_id' => $q['source_group_item_id'] ?? null,
                    ], JSON_UNESCAPED_UNICODE),
                    'thu_tu' => $idx,
                ]);
            }

            return (int)$groupId;
        });
    }

    public function updateGroup(int $id, Request $request): bool
    {
        @ini_set('max_execution_time', '0');
        @set_time_limit(0);

        $request->validate(
            ['ten_nhom' => ['required', 'string', 'max:255']],
            [
                'ten_nhom.required' => 'Vui lòng nhập tên nhóm câu hỏi.',
                'ten_nhom.max' => 'Tên nhóm câu hỏi không được quá 255 ký tự.',
            ]
        );

        $data = [
            'ten_nhom' => $request->ten_nhom,
            'tieu_de' => $request->tieu_de,
            'so_cau_tron' => $request->so_cau_tron ?? 0,
            'shuffle_questions' => (bool)$request->input('shuffle_questions', $request->input('tron_cau', false)),
            'monhoc_id' => $request->monhoc_id ?: null,
            'mo_ta' => $request->mo_ta,
            'updated_at' => now(),
        ];

        if ($request->hasFile('file_dinh_kem')) {
            $path = $request->file('file_dinh_kem')->store('center_question_groups', 'r2');
            $data['file_dinh_kem'] = config('filesystems.disks.r2.url') . '/' . $path;
        }

        $questions = $this->trustSubmittedGroupQuestionSources(
            $this->decodeSubmittedGroupQuestions($request->input('questions_json', '[]')),
            $id
        );
        $questions = $this->groupQuestionMediaService->prepare($questions, $request, $id);

        return DB::transaction(function () use ($id, $request, $data, $questions) {
            DB::table('table_center_question_group')->where('id', $id)->update($data);
            DB::table('table_center_question_group_item')->where('group_id', $id)->delete();

            foreach ($questions as $idx => $q) {
                $q = $this->attachGroupPictureChoiceOptionImages($q, $request, $idx);
                DB::table('table_center_question_group_item')->insert([
                    'group_id' => $id,
                    'question_id' => null,
                    'loai_cau_hoi' => $q['loai_cau_hoi'] ?? 'TL_DAI',
                    'do_kho' => $q['do_kho'] ?? 'trung_binh',
                    'noi_dung' => $q['noi_dung'] ?? '',
                    'file_dinh_kem' => $q['file_dinh_kem'] ?? null,
                    'media_files' => json_encode($q['media_files'] ?? [], JSON_UNESCAPED_UNICODE),
                    'dap_an' => json_encode([
                        'schema' => 'group_question_rich_v1',
                        'content_translations_json' => json_encode($this->jftExamService->translations($q['content_translations_json'] ?? null), JSON_UNESCAPED_UNICODE),
                        'answers' => $q['dap_an'] ?? [],
                        'dap_an_dung' => $q['dap_an_dung'] ?? null,
                        'giai_thich' => $q['giai_thich'] ?? null,
                        'options_json' => $q['options_json'] ?? null,
                        'pairs_json' => $q['pairs_json'] ?? null,
                        'source_bank_id' => $q['bank_question_id'] ?? null,
                        'source_group_item_id' => $q['source_group_item_id'] ?? null,
                    ], JSON_UNESCAPED_UNICODE),
                    'thu_tu' => $idx,
                ]);
            }

            return true;
        });
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function deleteGroup(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            DB::table('table_center_question_group_item')->where('group_id', $id)->delete();
            DB::table('table_center_question_group')->where('id', $id)->delete();

            return true;
        });
    }

    /**
     * Shuffle group items.
     *
     * @param int $id
     *
     * @return void
     */
    public function shuffleGroupItems(int $id): void
    {
        $group = DB::table('table_center_question_group')->where('id', $id)->first();

        if (!$group || (int)$group->so_cau_tron <= 0) {
            return;
        }

        $items = DB::table('table_center_question_group_item')->where('group_id', $id)->get()->shuffle();

        foreach ($items->values() as $idx => $item) {
            DB::table('table_center_question_group_item')->where('id', $item->id)->update(['thu_tu' => $idx]);
        }
    }

    /**
     * Get question group form view data.
     *
     * @param int $id
     * @param bool $withSubjectName
     *
     * @return array|null
     */
    private function getGroupFormViewData(int $id, bool $withSubjectName): ?array
    {
        $groupQuery = DB::table('table_center_question_group AS g');

        if ($withSubjectName) {
            $groupQuery->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
                ->select('g.*', 'm.ten_monhoc');
        } else {
            $groupQuery->select('g.*');
        }

        $group = $groupQuery->where('g.id', $id)->first();

        if (!$group) {
            return null;
        }

        return [
            'group' => $group,
            'items' => $this->getAdminGroupItems($id),
        ];
    }

    /**
     * Get normalized group items for admin forms.
     *
     * @param int $id
     *
     * @return Collection
     */
    private function getAdminGroupItems(int $id): Collection
    {
        return DB::table('table_center_question_group_item')
            ->where('group_id', $id)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get()
            ->map(fn ($item) => $this->normalizeAdminGroupItem($item));
    }

    /**
     * Normalize a group item for admin forms.
     *
     * @param object $item
     *
     * @return object
     */
    private function normalizeAdminGroupItem(object $item): object
    {
        $bankQuestion = null;

        if (!empty($item->question_id)) {
            $bankQuestion = DB::table('table_center_question_bank')
                ->where('id', (int)$item->question_id)
                ->first();

            if ($bankQuestion) {
                $bankQuestion = $this->normalizeInteractiveQuestion($bankQuestion);
            }
        }

        $hasEmbeddedContent = !empty($item->noi_dung) || !empty($item->dap_an);
        $item->loai_cau_hoi = $this->normalizeQuestionType(
            $hasEmbeddedContent ? ($item->loai_cau_hoi ?? 'TL_DAI') : ($bankQuestion->loai ?? ($item->loai_cau_hoi ?? 'TL_DAI'))
        );
        $item->do_kho = $item->do_kho ?? ($bankQuestion->do_kho ?? 'trung_binh');
        $item->noi_dung = $item->noi_dung ?: ($bankQuestion->noi_dung ?? '');
        $item->file_dinh_kem = $item->file_dinh_kem ?? null;

        $decoded = $item->dap_an ? json_decode($item->dap_an, true) : null;
        $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');

        if ($isRich) {
            $item->dap_an_parsed = $decoded['answers'] ?? [];
            $item->content_translations_json = $decoded['content_translations_json'] ?? null;
            $item->dap_an_dung = $decoded['dap_an_dung'] ?? '';
            $item->giai_thich = $decoded['giai_thich'] ?? '';
            $item->options_json = $decoded['options_json'] ?? null;
            $item->pairs_json = $decoded['pairs_json'] ?? null;
            $item->source_bank_id = $decoded['source_bank_id'] ?? null;
            $item->source_group_item_id = $decoded['source_group_item_id'] ?? null;

            return $item;
        }

        if (is_array($decoded) && !empty($decoded)) {
            $item->dap_an_parsed = $decoded;
        } elseif ($bankQuestion) {
            $item->dap_an_parsed = $this->buildAnswerPayloadFromQuestion($bankQuestion);
        } else {
            $item->dap_an_parsed = [];
        }

        $item->dap_an_dung = $bankQuestion->dap_an_dung
            ?? collect($item->dap_an_parsed)->filter(fn ($answer) => !empty($answer['is_correct']))->pluck('text')->filter()->implode("\n");
        $item->giai_thich = $bankQuestion->giai_thich ?? '';
        $item->options_json = $bankQuestion->options_json ?? null;
        $item->pairs_json = $bankQuestion->pairs_json ?? null;
        $item->content_translations_json = $bankQuestion->content_translations_json ?? null;

        return $item;
    }

    /**
     * Build answer payload from a question bank item.
     *
     * @param object $question
     *
     * @return array
     */
    private function buildAnswerPayloadFromQuestion(object $question): array
    {
        $options = $this->decodeJsonArray($question->options_json ?? null);

        if (empty($options)) {
            $correctLabels = collect(explode(',', (string)($question->dap_an_dung ?? '')))
                ->map(fn ($label) => strtoupper(trim($label)))
                ->filter()
                ->all();

            $options = collect(self::LETTERS)->take(4)->map(function ($label) use ($question, $correctLabels) {
                $field = 'dap_an_' . strtolower($label);
                $text = $question->{$field} ?? null;

                if (null === $text || '' === trim((string)$text)) {
                    return null;
                }

                return [
                    'label' => $label,
                    'text' => $text,
                    'is_correct' => in_array($label, $correctLabels, true),
                ];
            })->filter()->values()->all();
        }

        return collect($options)->map(fn ($option) => [
            'text' => $option['text'] ?? '',
            'type' => 'text',
            'is_correct' => !empty($option['is_correct']),
            'match_key' => $option['match_key'] ?? ($option['right'] ?? ''),
        ])->values()->all();
    }

    /**
     * Format question group subject options for select component.
     *
     * @param Collection $subjects
     *
     * @return array
     */
    private function formatGroupSubjectOptions(Collection $subjects): array
    {
        return $subjects->map(fn ($s) => [
            'value' => (string)$s->id,
            'label' => $s->ten_monhoc,
            'title' => $s->ten_monhoc,
            'attributes' => [],
        ])->all();
    }

    /**
     * Attach uploaded picture choice option images for a group question.
     *
     * @param array $question
     * @param Request $request
     * @param int $questionIndex
     *
     * @return array
     */
    private function attachGroupPictureChoiceOptionImages(array $question, Request $request, int $questionIndex): array
    {
        $questionType = strtoupper((string)($question['loai_cau_hoi'] ?? ''));

        if (!in_array($questionType, ['CHON_HINH_ANH', 'AUDIO_CHON_TRANH'], true)) {
            return $question;
        }

        $optionsPayload = $this->decodeJsonArray($question['options_json'] ?? null);
        $options = $optionsPayload;

        if ('AUDIO_CHON_TRANH' === $questionType) {
            $options = is_array($optionsPayload['options'] ?? null) ? $optionsPayload['options'] : [];
        }

        if (!array_is_list($options)) {
            $options = [];
        }

        foreach ($options as $optionIndex => $option) {
            $image = trim((string)($option['image'] ?? ''));
            $uploadedFile = $request->file("group_option_images.{$questionIndex}.{$optionIndex}");

            if ($uploadedFile instanceof UploadedFile) {
                $path = $uploadedFile->store('question-bank/picture-choice-options', 'r2');
                $image = config('filesystems.disks.r2.url') . '/' . $path;
            }

            $options[$optionIndex]['label'] = $option['label'] ?? (self::LETTERS[$optionIndex] ?? (string)($optionIndex + 1));
            $options[$optionIndex]['text'] = trim((string)($option['text'] ?? '')) ?: 'Ảnh ' . (self::LETTERS[$optionIndex] ?? (string)($optionIndex + 1));
            $options[$optionIndex]['image'] = $image;
            $options[$optionIndex]['is_correct'] = !empty($option['is_correct']);
        }

        if ('AUDIO_CHON_TRANH' === $questionType) {
            $question['options_json'] = json_encode([
                'audio_source' => $optionsPayload['audio_source'] ?? 'upload',
                'audio' => $optionsPayload['audio'] ?? '',
                'audio_baigiang_id' => $optionsPayload['audio_baigiang_id'] ?? '',
                'options' => array_values($options),
            ], JSON_UNESCAPED_UNICODE);
        } else {
            $question['options_json'] = !empty($options) ? json_encode(array_values($options), JSON_UNESCAPED_UNICODE) : null;
        }

        if (!empty($question['dap_an']) && is_array($question['dap_an'])) {
            $question['dap_an'] = collect($question['dap_an'])->values()->map(function ($answer, $optionIndex) use ($options) {
                $text = trim((string)($answer['text'] ?? ''));

                if ('' === $text && !empty($options[$optionIndex]['text'])) {
                    $text = $options[$optionIndex]['text'];
                }

                return [
                    'text' => $text,
                    'type' => $answer['type'] ?? 'text',
                    'is_correct' => !empty($answer['is_correct']),
                    'match_key' => $answer['match_key'] ?? '',
                ];
            })->all();
        }

        return $question;
    }

    /**
     * Decode submitted group questions payload.
     *
     * @param mixed $payload
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    private function decodeSubmittedGroupQuestions(mixed $payload): array
    {
        if (is_array($payload)) {
            return $payload;
        }

        $decoded = json_decode((string)$payload, true);

        if (JSON_ERROR_NONE !== json_last_error() || !is_array($decoded)) {
            throw new InvalidArgumentException('Danh sách câu hỏi gửi lên không hợp lệ. Vui lòng mở lại trang và thử lại.');
        }

        return $decoded;
    }

    /**
     * Validate submitted question sources and restore trusted media paths.
     *
     * @param array $questions
     * @param int|null $currentGroupId
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    private function trustSubmittedGroupQuestionSources(array $questions, ?int $currentGroupId = null): array
    {
        $bankIds = collect($questions)
            ->map(fn ($question) => is_array($question) ? (int)($question['bank_question_id'] ?? 0) : 0)
            ->filter()
            ->unique()
            ->values()
            ->all();
        $sourceItemIds = collect($questions)
            ->map(fn ($question) => is_array($question) ? (int)($question['source_group_item_id'] ?? 0) : 0)
            ->filter()
            ->unique()
            ->values()
            ->all();
        $bankQuestions = [] !== $bankIds
            ? $this->questionBankRepository->getStandaloneQuestionsByIds($bankIds)->keyBy('id')
            : collect();
        $sourceItems = [] !== $sourceItemIds
            ? $this->questionBankRepository->getQuestionGroupItemsByIds($sourceItemIds)->keyBy('id')
            : collect();
        $currentFiles = null !== $currentGroupId
            ? $this->questionBankRepository->getQuestionGroupItems($currentGroupId)
                ->pluck('file_dinh_kem')
                ->filter()
                ->mapWithKeys(fn ($file) => [(string)$file => true])
            : collect();

        return collect($questions)->map(function ($question) use ($bankQuestions, $sourceItems, $currentFiles) {
            if (!is_array($question)) {
                throw new InvalidArgumentException('Danh sách câu hỏi gửi lên không hợp lệ.');
            }

            $bankId = (int)($question['bank_question_id'] ?? 0);
            $sourceItemId = (int)($question['source_group_item_id'] ?? 0);
            $submittedFile = trim((string)($question['existing_file'] ?? ''));

            if (0 < $bankId) {
                $bankQuestion = $bankQuestions->get($bankId);

                if (!$bankQuestion) {
                    throw new InvalidArgumentException('Có câu hỏi không còn trong ngân hàng. Vui lòng tải lại danh sách.');
                }

                $question['bank_question_id'] = $bankId;
                $question['source_group_item_id'] = null;
                $question['existing_file'] = $currentFiles->has($submittedFile)
                    ? $submittedFile
                    : ($bankQuestion->media_file ?? null);

                return $question;
            }

            if (0 < $sourceItemId) {
                $sourceItem = $sourceItems->get($sourceItemId);

                if (!$sourceItem) {
                    throw new InvalidArgumentException('Có câu hỏi không còn trong nhóm nguồn. Vui lòng tải lại danh sách.');
                }

                $question['bank_question_id'] = null;
                $question['source_group_item_id'] = $sourceItemId;
                $question['existing_file'] = $currentFiles->has($submittedFile)
                    ? $submittedFile
                    : ($sourceItem->file_dinh_kem ?? null);

                return $question;
            }

            $question['bank_question_id'] = null;
            $question['source_group_item_id'] = null;
            $question['existing_file'] = $currentFiles->has($submittedFile) ? $submittedFile : null;

            return $question;
        })->all();
    }

    /**
     * Convert a bank question to an embedded group question.
     *
     * @param object $question
     *
     * @return array
     */
    private function mapBankQuestionToQuestionPayload(object $question): array
    {
        $question = $this->normalizeQuestion($question);

        return [
            'loai_cau_hoi' => $question->loai ?? 'TL_DAI',
            'do_kho' => $question->do_kho ?? 'trung_binh',
            'noi_dung' => $question->noi_dung ?? '',
            'content_translations_json' => $question->content_translations_json ?? null,
            'dap_an' => $this->buildAnswerPayloadFromQuestion($question),
            'dap_an_dung' => $question->dap_an_dung ?? '',
            'giai_thich' => $question->giai_thich ?? '',
            'options_json' => $question->options_json ?? null,
            'pairs_json' => $question->pairs_json ?? null,
            'existing_file' => $question->media_file ?? null,
        ];
    }

    /**
     * Convert a group item to an independent embedded question.
     *
     * @param object $item
     *
     * @return array
     */
    private function mapGroupItemToQuestionPayload(object $item): array
    {
        $item = $this->normalizeAdminGroupItem($item);

        return [
            'loai_cau_hoi' => $item->loai_cau_hoi ?? 'TL_DAI',
            'do_kho' => $item->do_kho ?? 'trung_binh',
            'noi_dung' => $item->noi_dung ?? '',
            'dap_an' => $item->dap_an_parsed ?? [],
            'dap_an_dung' => $item->dap_an_dung ?? '',
            'giai_thich' => $item->giai_thich ?? '',
            'options_json' => $item->options_json ?? null,
            'pairs_json' => $item->pairs_json ?? null,
            'existing_file' => $item->file_dinh_kem ?? null,
            'media_files' => json_decode((string)($item->media_files ?? '[]'), true) ?: null,
        ];
    }

    /**
     * Decode json array.
     *
     * @param $value
     *
     * @return array
     */
    private function decodeJsonArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (!is_string($value) || '' === trim($value)) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get available question categories.
     *
     * @return Collection
     */
    private function getQuestionCategories(): Collection
    {
        return $this->questionBankRepository->getCategoryOptions(true);
    }

    /**
     * Get center subject options.
     *
     * @return Collection
     */
    private function getSubjectOptions(): Collection
    {
        return $this->questionBankRepository->getSubjectOptions();
    }

    /**
     * Normalize interactive question.
     *
     * @param object $question
     * @param array $answers
     *
     * @return object
     */
    private function normalizeInteractiveQuestion(object $question, array $answers = []): object
    {
        $question = $this->normalizeQuestion($question);

        if (!property_exists($question, 'options_json')) {
            $question->options_json = null;
        }

        if (!property_exists($question, 'pairs_json')) {
            $question->pairs_json = null;
        }

        if (!property_exists($question, 'dap_an_dung')) {
            $question->dap_an_dung = null;
        }

        $question->options = [];
        $question->pairs = [];

        if (in_array($question->loai, self::CHOICE_TYPES, true)) {
            $question->options = collect($answers)->map(function ($answer, $idx) use ($question) {
                $label = chr(65 + $idx);
                $text = $answer->content ?? '';
                $isCorrect = 1 === (int)($answer->is_correct ?? 0);
                $field = 'dap_an_' . strtolower($label);
                $question->{$field} = $text;

                return [
                    'label' => $label,
                    'text' => $text,
                    'is_correct' => $isCorrect,
                ];
            })->values()->all();

            $question->dap_an_dung = collect($question->options)
                ->filter(fn ($option) => !empty($option['is_correct']))
                ->pluck('label')
                ->implode(',');

            if (!$question->options_json && !empty($question->options)) {
                $question->options_json = json_encode($question->options, JSON_UNESCAPED_UNICODE);
            }
        } elseif ('NOI' === $question->loai) {
            $question->pairs = collect($answers)->map(function ($answer) {
                return [
                    'left' => $answer->content ?? '',
                    'right' => $answer->match_content ?? '',
                ];
            })->values()->all();

            if (!$question->pairs_json && !empty($question->pairs)) {
                $question->pairs_json = json_encode($question->pairs, JSON_UNESCAPED_UNICODE);
            }
        } elseif (in_array($question->loai, ['TL_DAI', 'TL_NGAN'], true) && !empty($answers)) {
            $question->dap_an_dung = $answers[0]->content ?? null;
        }

        return $question;
    }

    /**
     * Normalize question.
     *
     * @param $question
     *
     * @return mixed
     */
    private function normalizeQuestion($question): mixed
    {
        if (!$question) {
            return $question;
        }

        $legacyType = trim((string)($question->loai_cau_hoi ?? ''));

        if (empty($question->loai) && !empty($legacyType)) {
            $question->loai = $this->normalizeQuestionType($legacyType);
        }

        if (empty($question->loai) && !empty($question->type)) {
            $question->loai = $this->normalizeQuestionType($question->type);
        }

        if (!empty($question->loai)) {
            $question->loai = $this->normalizeQuestionType($question->loai);
        }

        if (empty($question->noi_dung) && isset($question->content)) {
            $question->noi_dung = $question->content;
        }

        if (!isset($question->giai_thich) && isset($question->explanation)) {
            $question->giai_thich = $question->explanation;
        }

        $isPublic = isset($question->is_public) ? (int)$question->is_public : 1;
        $question->is_public = $isPublic;
        $question->access_scope = $question->access_scope ?? (1 === $isPublic ? 'public' : 'private');

        $mediaFile = $question->media_file ?? $question->file_dinh_kem ?? null;
        $question->media_file = $mediaFile;
        $question->file_dinh_kem = $mediaFile;

        $mediaUrl = $mediaFile ?: '';

        if ($mediaUrl && !str_starts_with($mediaUrl, 'http') && !str_starts_with($mediaUrl, '/storage/')) {
            $mediaUrl = '/storage/' . ltrim($mediaUrl, '/');
        }
        $question->media_url = $mediaUrl;

        return $question;
    }

    /**
     * Normalize a question type value.
     *
     * @param mixed $type
     *
     * @return string
     */
    private function normalizeQuestionType(mixed $type): string
    {
        $normalized = strtoupper((string)$type);
        $typeMap = [
            'TN1' => 'CHON_MOT',
            'TN2' => 'CHON_NHIEU',
            'TRAC_NGHIEM' => 'CHON_MOT',
            'DUNG_SAI' => 'DUNG_SAI',
            'DIEN_KHUYET' => 'DIEN_KHYET',
            'TU_LUAN' => 'TL_DAI',
            'SINGLE' => 'CHON_MOT',
            'MULTIPLE' => 'CHON_NHIEU',
            'MATCHING' => 'NOI',
            'MATCHING_2' => 'NOI',
            'SHORT_ANSWER' => 'TL_NGAN',
            'LONG_ANSWER' => 'TL_DAI',
        ];

        return $typeMap[$normalized] ?? ($normalized ?: 'TL_DAI');
    }
}
