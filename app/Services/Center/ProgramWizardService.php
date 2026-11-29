<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramVersionConstants;
use App\Constants\CenterQuestionBankConstants;
use App\Repository\Center\BaiTapVeNhaRepository;
use App\Repository\Center\ChuongTrinhRepository;
use App\Validators\Request\CenterProgramWizardValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProgramWizardService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly ClassCurriculumProgramSyncService $classCurriculumSyncService,
        private readonly BaiTapVeNhaRepository $homeworkRepository,
        private readonly ProgramLearningRulesService $learningRulesService,
        private readonly ProgramReviewService $programReviewService,
        private readonly ProgramRevisionDraftService $revisionDraftService,
        private readonly ProgramRevisionPublishService $revisionPublishService,
        private readonly CenterProgramWizardValidator $wizardValidator
    ) {
    }

    /**
     * Get wizard index data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getWizardIndexData(Request $request): array
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $author = $request->input('author');
        $categoryId = $request->input('category_id');
        $tag = $request->input('tag');
        $sort = $request->input('sort', 'desc');

        $query = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->select('id', 'ma', 'ten', 'tac_gia', 'mota', 'muc_tieu', 'tags', 'trang_thai', 'thumbnail', 'category_id', 'so_buoi_hoc', 'created_at', 'updated_at');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('ten', 'like', '%' . $search . '%')
                  ->orWhere('ma', 'like', '%' . $search . '%');
            });
        }

        if (!empty($status)) {
            $query->where('trang_thai', $status);
        }

        if (!empty($author)) {
            $query->where('tac_gia', $author);
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($tag)) {
            $this->applyTagFilter($query, $tag);
        }

        if ('asc' === $sort) {
            $query->orderBy('created_at', 'asc');
        } elseif ('name_asc' === $sort) {
            $query->orderBy('ten', 'asc');
        } elseif ('name_desc' === $sort) {
            $query->orderBy('ten', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $query->orderBy('id', 'desc');

        $filteredProgramIds = $this->getWizardFilteredProgramIds($search, $status, $author, $categoryId, $tag);
        $enrollmentStats = $this->chuongTrinhRepository->getProgramEnrollmentStats($filteredProgramIds);
        $allProgramIds = $this->getWizardFilteredProgramIds(null, null, null, null);
        $overallEnrollmentStats = $this->chuongTrinhRepository->getProgramEnrollmentStats($allProgramIds);
        $programStats = $this->buildWizardIndexStats($allProgramIds, $overallEnrollmentStats);

        $programs = $query->paginate(12)->withQueryString();

        $programIds = $programs->getCollection()
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->filter(fn (int $id) => $id > 0)
            ->values()
            ->all();

        $classCounts = $enrollmentStats['class_counts'];
        $studentCounts = $enrollmentStats['student_counts'];

        $gradCounts = empty($programIds)
            ? collect()
            : DB::table('table_center_certificate')
                ->whereIn('program_id', $programIds)
                ->where(function ($q) {
                    $q->whereIn('loai', ['completion', 'excellence'])
                        ->orWhereNull('loai');
                })
                ->selectRaw('program_id, COUNT(DISTINCT masv) AS total')
                ->groupBy('program_id')
                ->get()
                ->pluck('total', 'program_id');

        $ratingData = $this->programReviewService->getProgramListRatingData($programIds);

        $programs->getCollection()->each(function (object $program) use ($classCounts, $studentCounts, $gradCounts, $ratingData) {
            $programId = (int)$program->id;
            $program->so_lop = (int)($classCounts[$programId] ?? 0);
            $program->so_sv = (int)($studentCounts[$programId] ?? 0);
            $program->so_tot_nghiep = (int)($gradCounts[$programId] ?? 0);

            $rating = $ratingData[$programId] ?? null;
            $program->avg_rating = $rating?->avg_rating ?? 0;
            $program->avg_rating_display = $rating?->avg_rating_display ?? '0.0';
            $program->review_count = $rating?->review_count ?? 0;
            $program->rating_stars = $rating?->rating_stars ?? '';
            $program->rating_label = $rating?->rating_label ?? '(0)';

            $this->prepareProgramCardDisplay($program);
        });

        $categories = $this->chuongTrinhRepository->getActiveProgramCategories();

        $authors = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->whereNotNull('tac_gia')
            ->where('tac_gia', '<>', '')
            ->distinct()
            ->pluck('tac_gia')
            ->all();

        $allTags = $this->getAllTags();
        $tagSelectOptions = array_map(static fn (string $programTag): array => [
            'value' => $programTag,
            'label' => $programTag,
        ], $allTags);

        $hasActiveFilter = !empty($search)
            || !empty($status)
            || !empty($author)
            || !empty($categoryId)
            || !empty($tag)
            || ('desc' !== $sort);

        $categorySelectOptions = $this->buildProgramCategorySelectOptions($categories);
        $authorSelectOptions = array_map(static fn (string $programAuthor): array => [
            'value' => $programAuthor,
            'label' => $programAuthor,
        ], $authors);
        $statusSelectOptions = [
            ['value' => CenterProgramConstants::STATUS_ACTIVE, 'label' => 'Công khai'],
            ['value' => CenterProgramConstants::STATUS_ARCHIVED, 'label' => 'Cá nhân'],
        ];
        $sortSelectOptions = [
            ['value' => 'desc', 'label' => 'Mới nhất → Cũ nhất'],
            ['value' => 'asc', 'label' => 'Cũ nhất → Mới nhất'],
            ['value' => 'name_asc', 'label' => 'Tên A -> Z'],
            ['value' => 'name_desc', 'label' => 'Tên Z -> A'],
        ];

        return [
            'programs' => $programs,
            'programStats' => $programStats,
            'categories' => $categories,
            'authors' => $authors,
            'tags' => $allTags,
            'hasActiveFilter' => $hasActiveFilter,
            'categorySelectOptions' => $categorySelectOptions,
            'authorSelectOptions' => $authorSelectOptions,
            'statusSelectOptions' => $statusSelectOptions,
            'tagSelectOptions' => $tagSelectOptions,
            'sortSelectOptions' => $sortSelectOptions,
        ];
    }

    /**
     * Validate wizard store request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateWizardStoreRequest(Request $request): void
    {
        $this->sanitizeNumericInputs($request);
        $this->wizardValidator->validateCreate($request);
        $this->learningRulesService->validateCompletionConfigSelection(
            $request->filled('completion_config_id') ? (int)$request->input('completion_config_id') : null
        );
    }

    /**
     * Validate wizard update request.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateWizardUpdateRequest(Request $request, int $id): void
    {
        $this->sanitizeNumericInputs($request);

        $existingProgram = $this->chuongTrinhRepository->getProgramDetailById($id);
        $requireThumbnail = !$existingProgram || empty($existingProgram->{CenterProgramConstants::COLUMN_THUMBNAIL});

        $this->wizardValidator->validateUpdate($request, $requireThumbnail);
        $this->learningRulesService->validateCompletionConfigSelection(
            $request->filled('completion_config_id') ? (int)$request->input('completion_config_id') : null
        );
    }

    /**
     * Create a completion configuration for the program form.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function createCompletionConfig(Request $request): array
    {
        return ['config' => $this->learningRulesService->createCompletionConfig(
            $this->wizardValidator->validateCompletionConfig($request)
        )];
    }

    /**
     * Store wizard program.
     *
     * @param Request $request
     * @param string $createdBy
     *
     * @return string
     */
    public function storeWizardProgram(Request $request, string $createdBy): string
    {
        $isDraft = CenterProgramVersionConstants::ACTION_SAVE_DRAFT === $request->input('revision_action');
        $thumbnailUrl = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $thumbnailName = $this->generateThumbnailFileName($file);
            $thumbnailUrl = $this->uploadThumbnail($file, $thumbnailName);
        }

        $programId = DB::table('table_center_program')->insertGetId($this->chuongTrinhRepository->withStrengthsColumn([
            'thumbnail' => $thumbnailUrl,
            'ma' => $request->ma,
            'ten' => $request->ten,
            'tac_gia' => $request->tac_gia,
            'muc_tieu' => $request->muc_tieu,
            'mota' => $request->mota,
            'so_buoi_hoc' => $request->so_buoi_hoc,
            'quy_dinh_dang_ky' => $request->quy_dinh_dang_ky,
            'dieu_kien_tot_nghiep' => $request->dieu_kien_tot_nghiep,
            'completion_config_id' => $request->filled('completion_config_id') ? (int)$request->input('completion_config_id') : null,
            'tags' => $request->tags,
            'trang_thai' => $isDraft
                ? CenterProgramConstants::STATUS_ARCHIVED
                : $request->input('trang_thai', CenterProgramConstants::STATUS_ARCHIVED),
            'program_line' => $request->input('program_line'),
            'gia_tu' => $request->filled('gia_tu') ? $request->input('gia_tu') : null,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ] + (Schema::hasColumn('table_center_program', 'category_id')
            ? ['category_id' => ($request->category_id ?: null)]
            : []), $request->diem_manh));

        $hpIds = $request->input('hocphan_ids', []);

        $this->chuongTrinhRepository->syncWizardSubjectLinks($programId, $hpIds);

        $this->syncWizardSessions($request, $programId, $hpIds, false);
        $this->syncWizardGiaoTrinh($request, $programId, $hpIds);

        $standaloneExamIds = $request->input('standalone_exam_ids', []);

        if (!empty($standaloneExamIds)) {
            try {
                foreach ($standaloneExamIds as $order => $examId) {
                    DB::table('table_center_program_exam')->insert([
                        'program_id' => $programId,
                        'exam_id' => (int)$examId,
                        'thu_tu' => $order + 1,
                        'created_at' => now(),
                    ]);
                }
            } catch (Exception $e) {
            }
        }

        $programSurveyIds = $request->input('program_survey_ids', []);
        $this->chuongTrinhRepository->syncProgramSurveys($programId, $programSurveyIds);

        $certData = [
            'cert_name' => $request->cert_name,
            'cert_desc' => $request->cert_desc,
            'cert_template_id' => $request->cert_template_id ?: null,
            'cert_required_subjects' => $this->extractCertRequiredSubjects($request),
            'coordinates_json' => $this->extractCoordinatesJson($request),
        ];

        if ($request->hasFile('cert_bg_file')) {
            $certData['cert_bg_image'] = $this->uploadCertBackgroundImage($request->file('cert_bg_file'));
        } elseif ($request->filled('cert_bg_image')) {
            $certData['cert_bg_image'] = $request->input('cert_bg_image');
        }

        DB::table('table_center_program')->where('id', $programId)->update($certData);

        if ($isDraft) {
            $draftData = $this->prepareWizardDraftData($programId, $request, false);
            $draftData['payload']['thumbnail_url'] = $thumbnailUrl;
            $draftData['payload']['cert_bg_image'] = $certData['cert_bg_image'] ?? null;
            $draftData['editor_state']['step1']['thumbnail_url'] = $thumbnailUrl;
            $draftData['editor_state']['step3']['cert_bg_image'] = $certData['cert_bg_image'] ?? null;
            unset($draftData['editor_state']['subjects']);
            $this->revisionDraftService->save(
                $programId,
                $draftData['payload'],
                $draftData['editor_state'],
                $createdBy
            );

            return 'Đã lưu bản nháp chương trình: ' . $request->ten;
        }

        $this->revisionPublishService->publish(
            $programId,
            'Tạo chương trình',
            $createdBy
        );

        return 'Đã thêm chương trình: ' . $request->ten;
    }

    /**
     * Create exam with full configuration fields.
     *
     * @param array $data
     * @param string|null $createdBy
     *
     * @return object
     */
    public function createExamWithConfig(array $data, ?string $createdBy = null): object
    {
        $ten = trim($data['ten'] ?? 'Bài thi mới');
        $visibility = in_array($data['visibility'] ?? 'public', ['public', 'private'], true) ? $data['visibility'] : 'public';
        $thoiGianPhut = (int)($data['thoi_gian_phut'] ?? 60);
        $soLanThiToiDa = (int)($data['so_lan_thi_toi_da'] ?? 1);
        $diemDung = (float)($data['diem_dung'] ?? 1.0);
        $diemSai = (float)($data['diem_sai'] ?? 0.0);
        $diemToiDa = (float)($data['diem_toi_da'] ?? 10.0);
        $soCau = (int)($data['so_cau'] ?? 10);
        $nguonDe = in_array($data['nguon_de'] ?? 'manual', ['manual', 'auto'], true) ? $data['nguon_de'] : 'manual';
        $doKho = $data['do_kho'] ?? CenterQuestionBankConstants::DIFFICULTY_TRUNG_BINH;

        $insertData = [
            'ten' => $ten,
            'mo_ta' => $data['mo_ta'] ?? null,
            'visibility' => $visibility,
            'thoi_gian_phut' => $thoiGianPhut,
            'so_lan_thi_toi_da' => $soLanThiToiDa,
            'diem_dung' => $diemDung,
            'diem_sai' => $diemSai,
            'diem_toi_da' => $diemToiDa,
            'so_cau' => $soCau,
            'nguon_cau_hoi' => $nguonDe,
            'is_active' => 1,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $insertData = $this->chuongTrinhRepository->withDeThiDistribution(
            $insertData,
            $doKho,
            $soCau
        );

        $id = $this->chuongTrinhRepository->insertDeThi($insertData);

        return (object)[
            'id' => $id,
            'ten' => $ten,
            'visibility' => $visibility,
            'thoi_gian_phut' => $thoiGianPhut,
            'so_lan_thi_toi_da' => $soLanThiToiDa,
            'diem_dung' => $diemDung,
            'diem_sai' => $diemSai,
            'diem_toi_da' => $diemToiDa,
            'so_cau' => $soCau,
            'nguon_de' => $nguonDe,
            'do_kho' => $doKho,
        ];
    }

    /**
     * Get wizard edit data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getWizardEditData(int $id): ?array
    {
        $editProgram = DB::table('table_center_program')->where('id', $id)->first();

        if (!$editProgram) {
            return null;
        }

        $editSubjects = $this->chuongTrinhRepository->getWizardEditSubjects($id);

        $editStandaloneExams = $this->chuongTrinhRepository->getProgramStandaloneExams($id);

        $editProgramSurveys = $this->chuongTrinhRepository->getProgramSurveysByProgramId($id);
        $programDraft = $this->revisionDraftService->get($id);
        $programCurrentRevisionId = isset($editProgram->current_revision_id)
            ? (int)$editProgram->current_revision_id
            : null;

        return compact(
            'editProgram',
            'editSubjects',
            'editStandaloneExams',
            'editProgramSurveys',
            'programDraft',
            'programCurrentRevisionId'
        );
    }

    /**
     * Update wizard program.
     *
     * @param int $id
     * @param Request $request
     * @param string $savedBy
     *
     * @return string
     */
    public function updateWizardProgram(int $id, Request $request, string $savedBy): string
    {
        $draftData = $this->prepareWizardDraftData($id, $request);
        $this->revisionDraftService->save(
            $id,
            $draftData['payload'],
            $draftData['editor_state'],
            $savedBy
        );

        $revisionAction = $request->input(
            'revision_action',
            CenterProgramVersionConstants::ACTION_SAVE_DRAFT
        );

        if (in_array($revisionAction, [
            CenterProgramVersionConstants::ACTION_SAVE_CURRENT,
            CenterProgramVersionConstants::ACTION_NEW_VERSION,
        ], true)) {
            $createNewVersion = CenterProgramVersionConstants::ACTION_NEW_VERSION === $revisionAction;
            $this->revisionDraftService->publish(
                $id,
                function (array $payload) use ($id, $savedBy, $createNewVersion): void {
                    $draftRequest = Request::create('/', 'POST', $payload);
                    $this->applyWizardProgramDraft($id, $draftRequest);

                    if ($createNewVersion) {
                        $this->revisionPublishService->publish($id, 'Tạo phiên bản mới', $savedBy);

                        return;
                    }

                    $this->revisionPublishService->updateCurrent($id, 'Cập nhật phiên bản hiện tại', $savedBy);
                }
            );

            if ($createNewVersion) {
                return 'Đã áp dụng bản nháp và tạo phiên bản mới.';
            }

            return 'Đã lưu thay đổi vào phiên bản đang sử dụng.';
        }

        return 'Đã lưu bản nháp. Phiên bản đang sử dụng chưa thay đổi.';
    }

    /**
     * Apply the saved draft and create the next published revision.
     *
     * @param int $programId
     * @param string $savedBy
     *
     * @return void
     */
    public function publishWizardDraft(int $programId, string $savedBy): void
    {
        $this->revisionDraftService->publish(
            $programId,
            function (array $payload) use ($programId, $savedBy): void {
                $draftRequest = Request::create('/', 'POST', $payload);
                $this->applyWizardProgramDraft($programId, $draftRequest);
                $this->revisionPublishService->publish($programId, 'Tạo phiên bản mới', $savedBy);
            }
        );
    }

    /**
     * Destroy wizard program.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyWizardProgram(int $id): void
    {
        DB::table('table_center_program')->where('id', $id)->update(['deleted_at' => now()]);
    }

    /**
     * Sanitize integer input fields before validation to handle leading zeros.
     *
     * @param Request $request
     *
     * @return void
     */
    private function sanitizeNumericInputs(Request $request): void
    {
        $fields = ['so_buoi_hoc', 'category_id'];
        $mergeData = [];

        foreach ($fields as $field) {
            if ($request->has($field) && null !== $request->input($field) && '' !== $request->input($field)) {
                $val = $request->input($field);

                if (is_numeric($val)) {
                    $mergeData[$field] = (int)$val;
                }
            }
        }

        if (!empty($mergeData)) {
            $request->merge($mergeData);
        }
    }

    /**
     * Prepare serializable wizard data for an editable draft.
     *
     * @param int $programId
     * @param Request $request
     * @param bool $processUploads
     *
     * @return array
     */
    private function prepareWizardDraftData(
        int $programId,
        Request $request,
        bool $processUploads = true
    ): array {
        $allowedFields = [
            'ten', 'tac_gia', 'mota', 'so_buoi_hoc', 'muc_tieu', 'quy_dinh_dang_ky',
            'dieu_kien_tot_nghiep', 'completion_config_id', 'tags', 'trang_thai', 'program_line', 'gia_tu',
            'yeu_cau_chuong_trinh', 'diem_manh', 'category_id', 'curriculum_subjects_synced',
            'hocphan_ids', 'lesson_subj', 'lesson_title', 'content_subj', 'content_lesson',
            'content_type', 'content_name', 'content_source_id', 'content_program_copy',
            'content_flashcard_copy', 'content_flashcards_payload', 'content_dialogue_copy', 'content_dialogue_payload',
            'content_vocabulary_copy', 'content_vocabulary_payload',
            'content_auto_snapshot', 'content_snapshot_source_id', 'content_url',
            'content_description', 'content_preview', 'standalone_exam_ids', 'program_survey_ids',
            'cert_name', 'cert_desc', 'cert_template_id', 'cert_required_subjects',
            'cert_req_subjects', 'cert_req_exams', 'coordinates_json', 'cert_bg_image', 'thumbnail_url',
        ];
        $payload = $request->only($allowedFields);

        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'add_giao_trinh_lib_') || str_starts_with($key, 'remove_giao_trinh_')) {
                $payload[$key] = $value;
            }
        }

        $editorState = json_decode((string)$request->input('editor_state_json', '{}'), true);
        $editorState = is_array($editorState) ? $editorState : [];

        if ($processUploads && $request->hasFile('thumbnail')) {
            $thumbnail = $this->uploadThumbnail(
                $request->file('thumbnail'),
                $this->generateThumbnailFileName($request->file('thumbnail'))
            );
            $payload['thumbnail_url'] = $thumbnail;
            $editorState['step1']['thumbnail_url'] = $thumbnail;
        }

        if ($processUploads && $request->hasFile('cert_bg_file')) {
            $certBackground = $this->uploadCertBackgroundImage($request->file('cert_bg_file'));
            $payload['cert_bg_image'] = $certBackground;
            $editorState['step3']['cert_bg_image'] = $certBackground;
        }

        if ($processUploads) {
            $this->appendUploadedDraftMaterials($programId, $request, $payload, $editorState);
        }

        return ['payload' => $payload, 'editor_state' => $editorState];
    }

    /**
     * Apply an editable draft to the canonical program tables.
     *
     * @param int $programId
     * @param Request $request
     *
     * @return void
     */
    private function applyWizardProgramDraft(int $programId, Request $request): void
    {
        $completionConfigData = [];

        if ($request->exists('completion_config_id')) {
            $configId = $request->filled('completion_config_id') ? (int)$request->input('completion_config_id') : null;
            $this->learningRulesService->validateCompletionConfigSelection($configId);
            $completionConfigData['completion_config_id'] = $configId;
        }

        $updateData = $completionConfigData + [
            'ten' => $request->input('ten'),
            'tac_gia' => $request->input('tac_gia'),
            'mota' => $request->input('mota'),
            'so_buoi_hoc' => $request->input('so_buoi_hoc'),
            'muc_tieu' => $request->input('muc_tieu'),
            'quy_dinh_dang_ky' => $request->input('quy_dinh_dang_ky'),
            'dieu_kien_tot_nghiep' => $request->input('dieu_kien_tot_nghiep'),
            'tags' => $request->input('tags'),
            'trang_thai' => $request->input('trang_thai', CenterProgramConstants::STATUS_ARCHIVED),
            'program_line' => $request->input('program_line'),
            'gia_tu' => $request->filled('gia_tu') ? $request->input('gia_tu') : null,
            'updated_at' => now(),
        ];

        if ($request->filled('thumbnail_url')) {
            $updateData['thumbnail'] = $request->input('thumbnail_url');
        }

        $updateData = $this->chuongTrinhRepository->withCategoryColumn(
            $updateData,
            $request->filled('category_id') ? (int)$request->input('category_id') : null
        );
        $updateData = $this->chuongTrinhRepository->withRequirementsColumn(
            $updateData,
            $request->input('yeu_cau_chuong_trinh')
        );
        $updateData = $this->chuongTrinhRepository->withStrengthsColumn(
            $updateData,
            $request->input('diem_manh')
        );
        $this->chuongTrinhRepository->updateWizardProgram($programId, $updateData);

        if ($request->boolean('curriculum_subjects_synced')) {
            $subjectIds = $request->input('hocphan_ids', []);
            $this->chuongTrinhRepository->syncWizardSubjectLinks($programId, $subjectIds);
            $this->syncWizardSessions($request, $programId, $subjectIds, true);
            $this->syncWizardGiaoTrinh($request, $programId, $subjectIds);
            $this->classCurriculumSyncService->syncProgram($programId);
        }

        $this->chuongTrinhRepository->replaceWizardProgramExams(
            $programId,
            $request->input('standalone_exam_ids', [])
        );
        $this->chuongTrinhRepository->syncProgramSurveys(
            $programId,
            $request->input('program_survey_ids', [])
        );
        $this->chuongTrinhRepository->updateWizardProgram($programId, [
            'cert_name' => $request->input('cert_name'),
            'cert_desc' => $request->input('cert_desc'),
            'cert_template_id' => $request->input('cert_template_id') ?: null,
            'cert_required_subjects' => $this->extractCertRequiredSubjects($request),
            'coordinates_json' => $this->extractCoordinatesJson($request),
            'cert_bg_image' => $request->input('cert_bg_image'),
        ]);
    }

    /**
     * Upload draft material files and append their URLs to draft state.
     *
     * @param int $programId
     * @param Request $request
     * @param array $payload
     * @param array $editorState
     *
     * @return void
     */
    private function appendUploadedDraftMaterials(
        int $programId,
        Request $request,
        array &$payload,
        array &$editorState
    ): void {
        foreach ($request->input('hocphan_ids', []) as $subjectId) {
            $field = 'giao_trinh_' . $subjectId;

            if (!$request->hasFile($field)) {
                continue;
            }

            $files = $request->file($field);
            $files = is_array($files) ? $files : [$files];
            $libraryKey = 'add_giao_trinh_lib_' . $subjectId;
            $payload[$libraryKey] = $payload[$libraryKey] ?? [];

            foreach ($files as $file) {
                if (!$file instanceof UploadedFile || !$file->isValid()) {
                    continue;
                }

                $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '-' . time() . '-' . Str::lower(Str::random(6))
                    . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('center_monhoc', $name, 'r2');

                if (false === $path) {
                    throw new RuntimeException('Không thể tải tài liệu của bản nháp.');
                }

                $url = Storage::disk('r2')->url($path);
                $payload[$libraryKey][] = $url;
                $editorState['draft_materials'][(string)$subjectId][] = [
                    'name' => $file->getClientOriginalName(),
                    'url' => $url,
                ];

                foreach ($editorState['subjects'] ?? [] as &$subject) {
                    if ((int)($subject['id'] ?? 0) !== (int)$subjectId) {
                        continue;
                    }

                    $subject['giao_trinh_uploads'] = array_values(array_filter(
                        $subject['giao_trinh_uploads'] ?? [],
                        fn ($upload): bool => (is_array($upload) ? ($upload['name'] ?? '') : (string)$upload)
                            !== $file->getClientOriginalName()
                    ));
                    $subject['giao_trinh_add_lib'][] = [
                        'name' => $file->getClientOriginalName(),
                        'val' => $url,
                    ];
                }
                unset($subject);
            }
        }
    }

    /**
     * @param Request $request
     * @param int $programId
     * @param array $hpIds
     * @param bool $normalizeValues
     *
     * @return void
     */
    private function syncWizardSessions(Request $request, int $programId, array $hpIds, bool $normalizeValues): void
    {
        $lessonSubj = $request->input('lesson_subj', []);
        $lessonTitle = $request->input('lesson_title', []);
        $contentSubj = $request->input('content_subj', []);
        $contentLesson = $request->input('content_lesson', []);
        $contentType = $request->input('content_type', []);
        $contentName = $request->input('content_name', []);
        $contentSourceId = $request->input('content_source_id', []);
        $contentProgramCopy = $request->input('content_program_copy', []);
        $contentFlashcardCopy = $request->input('content_flashcard_copy', []);
        $contentFlashcardsPayload = $request->input('content_flashcards_payload', []);
        $contentDialogueCopy = $request->input('content_dialogue_copy', []);
        $contentDialoguePayload = $request->input('content_dialogue_payload', []);
        $contentVocabularyCopy = $request->input('content_vocabulary_copy', []);
        $contentVocabularyPayload = $request->input('content_vocabulary_payload', []);
        $contentAutoSnapshot = $request->input('content_auto_snapshot', []);
        $contentSnapshotSourceId = $request->input('content_snapshot_source_id', []);
        $contentUrl = $request->input('content_url', []);
        $contentDescription = $request->input('content_description', []);
        $contentPreview = $request->input('content_preview', []);
        $programLectureIds = $this->chuongTrinhRepository->getPinnedLectureIds($programId);
        $programHomeworkIds = in_array('hw', $contentType, true) || in_array('homework', $contentType, true)
            ? $this->chuongTrinhRepository->getProgramOwnedHomeworkIds($programId)
            : [];

        $lecturesById = [];
        $lectureSourceIds = [];

        foreach ($contentSourceId as $index => $sourceId) {
            $type = $contentType[$index] ?? 'doc';
            $sourceId = trim((string)$sourceId);
            $sourceIdInt = (int)$sourceId;

            if (
                in_array($type, ['video', 'audio', 'scorm', 'xapi'], true)
                && '' !== $sourceId
                && 'undefined' !== $sourceId
                && $sourceIdInt > 0
            ) {
                $lectureSourceIds[] = $sourceIdInt;
            }
        }

        if (!empty($lectureSourceIds)) {
            $lecturesById = $this->chuongTrinhRepository->getLecturesByIds($lectureSourceIds);
        }

        $lessonTree = [];

        foreach ($lessonSubj as $index => $subjectIndex) {
            $subjectIndex = (int)$subjectIndex;

            if (!isset($lessonTree[$subjectIndex])) {
                $lessonTree[$subjectIndex] = [];
            }
            $lessonTree[$subjectIndex][] = [
                'title' => $lessonTitle[$index] ?? 'Bài học ' . ($index + 1),
                'comps' => [],
            ];
        }

        $copyCheckIds = [];

        foreach ($contentSubj as $idx => $_unusedSubject) {
            $itemType = $contentType[$idx] ?? 'doc';
            $sid = (int)($contentSourceId[$idx] ?? 0);

            if (
                $sid > 0
                && (
                    ('flashcard' === $itemType && !empty($contentFlashcardCopy[$idx]))
                    || ('dialogue' === $itemType && !empty($contentDialogueCopy[$idx]))
                    || ('vocabulary' === $itemType && !empty($contentVocabularyCopy[$idx]))
                )
            ) {
                $copyCheckIds[$sid] = $sid;
            }
        }

        $copySourceTypes = !empty($copyCheckIds)
            ? DB::table('table_center_tailieu')
                ->whereIn('id', array_values($copyCheckIds))
                ->pluck('loai', 'id')
                ->all()
            : [];

        foreach ($contentSubj as $index => $subjectIndex) {
            $subjectIndex = (int)$subjectIndex;
            $lessonIndex = (int)($contentLesson[$index] ?? 0);

            if (!isset($lessonTree[$subjectIndex])) {
                $lessonTree[$subjectIndex] = [];
            }

            while (count($lessonTree[$subjectIndex]) <= $lessonIndex) {
                $lessonTree[$subjectIndex][] = [
                    'title' => 'Bài học ' . (count($lessonTree[$subjectIndex]) + 1),
                    'comps' => [],
                ];
            }

            $type = $contentType[$index] ?? 'doc';
            $name = $contentName[$index] ?? '';
            $sourceId = $contentSourceId[$index] ?? '';
            $sourceIdInt = (int)$sourceId;
            $snapshotSourceId = (int)($contentSnapshotSourceId[$index] ?? 0);
            $flashcardCopy = 'flashcard' === $type && !empty($contentFlashcardCopy[$index]);
            $flashcardsPayload = null;

            if ($flashcardCopy) {
                if ($sourceIdInt <= 0 || 'flashcard' !== ($copySourceTypes[$sourceIdInt] ?? null)) {
                    throw ValidationException::withMessages(['content_flashcard_copy' => 'Bộ Flashcard gốc không còn trong Kho học liệu.']);
                }

                $flashcardsPayload = $this->normalizeProgramFlashcardsPayload($contentFlashcardsPayload[$index] ?? null);
            }
            $dialogueCopy = 'dialogue' === $type && !empty($contentDialogueCopy[$index]);
            $dialoguePayload = null;

            if ($dialogueCopy) {
                if ($sourceIdInt <= 0 || 'dialogue' !== ($copySourceTypes[$sourceIdInt] ?? null)) {
                    throw ValidationException::withMessages(['content_dialogue_copy' => 'Mẫu hội thoại gốc không còn trong Kho học liệu.']);
                }

                $dialoguePayload = $this->normalizeProgramDialoguePayload($contentDialoguePayload[$index] ?? null);
            }
            $vocabularyCopy = 'vocabulary' === $type && !empty($contentVocabularyCopy[$index]);
            $vocabularyPayload = null;

            if ($vocabularyCopy) {
                if ($sourceIdInt <= 0 || 'vocabulary' !== ($copySourceTypes[$sourceIdInt] ?? null)) {
                    throw ValidationException::withMessages(['content_vocabulary_copy' => 'Danh sách từ vựng gốc không còn trong Kho học liệu.']);
                }

                $vocabularyPayload = $this->normalizeProgramVocabularyPayload($contentVocabularyPayload[$index] ?? null);
            }

            $programCopy = !empty($contentProgramCopy[$index])
                && (in_array($type, ['hw', 'homework'], true)
                    ? isset($programHomeworkIds[$sourceIdInt])
                    : isset($programLectureIds[$sourceIdInt]));

            if (in_array($type, ['hw', 'homework'], true) && !empty($contentAutoSnapshot[$index]) && !$programCopy) {
                $snapshot = $this->homeworkRepository->copyForProgram(
                    $sourceIdInt,
                    $programId,
                    (string)session('emailtrungtam'),
                    true
                );

                if (!$snapshot) {
                    throw new RuntimeException('Không thể tạo bản BTVN riêng khi lưu chương trình.');
                }

                $snapshotSourceId = $sourceIdInt;
                $sourceId = (string)$snapshot['id'];
                $programCopy = true;
            }
            $url = $contentUrl[$index] ?? '';
            $description = $contentDescription[$index] ?? '';

            if (in_array($type, ['video', 'audio', 'scorm', 'xapi'], true)) {
                $sourceId = $this->ensureLectureForWizardContent(
                    $type,
                    $name,
                    $sourceId,
                    $url,
                    $programCopy,
                    $lecturesById
                );

                $programCopy = '' !== $sourceId;
            }

            $lessonTree[$subjectIndex][$lessonIndex]['comps'][] = [
                'type' => $type,
                'name' => $name,
                'sourceId' => $sourceId,
                'program_copy' => $programCopy,
                'program_flashcard_copy' => $flashcardCopy,
                'flashcards_payload' => $flashcardsPayload,
                'program_dialogue_copy' => $dialogueCopy,
                'dialogue_payload' => $dialoguePayload,
                'program_vocabulary_copy' => $vocabularyCopy,
                'vocabulary_payload' => $vocabularyPayload,
                'snapshot_source_id' => $snapshotSourceId > 0 ? $snapshotSourceId : null,
                'url' => $url,
                'mo_ta' => $description,
                'cho_phep_xem_truoc' => !empty($contentPreview[$index]),
            ];
        }

        $sessionRows = [];

        foreach ($hpIds as $subjectIndex => $hpId) {
            $subjectIndex = (int)$subjectIndex;

            $sessions = $lessonTree[$subjectIndex] ?? [];

            if ($normalizeValues) {
                $sessions = array_values($sessions);
            }

            $sessionRows[] = [
                'program_id' => $programId,
                'id_hocphan' => (int)$hpId,
                'thu_tu' => $subjectIndex + 1,
                'bat_buoc' => true,
                'sessions_json' => json_encode($sessions, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->chuongTrinhRepository->saveWizardSubjectSessions($sessionRows);
    }

    /**
     * Validate and encode a program-only Flashcard set.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeProgramFlashcardsPayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $cards = is_array($data) ? ($data['cards'] ?? null) : null;

        if (!is_array($cards) || count($cards) < 1 || count($cards) > 200) {
            throw ValidationException::withMessages(['content_flashcards_payload' => 'Bản Flashcard riêng cần có từ 1 đến 200 thẻ.']);
        }

        $normalized = [];

        foreach ($cards as $card) {
            $front = is_array($card) ? trim((string)($card['front'] ?? '')) : '';
            $back = is_array($card) ? trim((string)($card['back'] ?? '')) : '';

            if ('' === $front || '' === $back || mb_strlen($front) > 2000 || mb_strlen($back) > 2000) {
                throw ValidationException::withMessages(['content_flashcards_payload' => 'Mỗi thẻ cần đủ hai mặt, tối đa 2000 ký tự mỗi mặt.']);
            }

            $normalized[] = ['front' => $front, 'back' => $back];
        }

        return json_encode(['cards' => $normalized], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Ensure media content has a lecture record and return its source id.
     *
     * @param string $type
     * @param string $name
     * @param string|null $sourceId
     * @param string|null $url
     * @param bool $programCopy
     * @param array $lecturesById
     *
     * @return string
     */
    private function ensureLectureForWizardContent(
        string $type,
        string $name,
        ?string $sourceId,
        ?string $url,
        bool $programCopy,
        array $lecturesById
    ): string {
        $sourceId = trim((string)$sourceId);
        $sourceIdInt = (int)$sourceId;

        if ('' !== $sourceId && 'undefined' !== $sourceId && $sourceIdInt > 0) {
            $lecture = $lecturesById[$sourceIdInt] ?? null;

            $sameResource = $lecture && ('' === trim((string)$url)
                || in_array(trim((string)$url), array_filter([
                    trim((string)$lecture->url),
                    trim((string)$lecture->file_path),
                ]), true));

            if ($sameResource) {
                if ($programCopy && ('' === trim($name) || trim((string)$lecture->ten) === trim($name))) {
                    return (string)$sourceIdInt;
                }

                return $this->copyWizardLecture($lecture, $name);
            }
        }

        $url = trim((string)$url);

        if ('' === $url) {
            return '';
        }

        $existing = $this->chuongTrinhRepository->findLectureByTypeAndUrl($type, $url);

        if ($existing) {
            return $this->copyWizardLecture($existing, $name);
        }

        $data = [
            'ten' => '' !== trim($name) ? $name : $url,
            'loai' => $type,
            'url' => $url,
            'duration_seconds' => 0,
            'is_active' => 1,
            'created_by' => session('emailtrungtam') ?? session('email'),
            'storage_type' => 'public',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $insertedId = $this->chuongTrinhRepository->insertProgramLecture($data);

        return (string)$insertedId;
    }

    /**
     * Copy lecture metadata for a program without changing the linked library record.
     *
     * @param object $lecture
     * @param string $name
     *
     * @return string
     */
    private function copyWizardLecture(object $lecture, string $name): string
    {
        $data = (array)$lecture;
        unset($data['id']);
        $data['ten'] = '' !== trim($name) ? $name : $data['ten'];

        if (array_key_exists('view_count', $data)) {
            $data['view_count'] = 0;
        }

        $data['created_by'] = session('emailtrungtam') ?? session('email');
        $data['created_at'] = now();
        $data['updated_at'] = now();

        foreach (['program_id', 'center_lhp_id', 'monhoc_id'] as $ownerColumn) {
            if (array_key_exists($ownerColumn, $data)) {
                $data[$ownerColumn] = null;
            }
        }

        return (string)$this->chuongTrinhRepository->insertProgramLecture($data);
    }

    /**
     * @param Request $request
     * @param int $programId
     * @param array $hpIds
     *
     * @return void
     */
    private function syncWizardGiaoTrinh(Request $request, int $programId, array $hpIds): void
    {
        $subjects = $this->chuongTrinhRepository->getWizardSubjectMaterials($programId);
        $materialRows = [];
        $documentRows = [];

        foreach ($hpIds as $index => $hpId) {
            $giaoTrinhKey = 'giao_trinh_' . $hpId;
            $libKey = 'add_giao_trinh_lib_' . $hpId;
            $removeKey = 'remove_giao_trinh_' . $hpId;

            $subject = $subjects->get((int)$hpId);

            if (!$subject) {
                continue;
            }

            $existingFiles = $subject->giao_trinh_files ? explode(',', $subject->giao_trinh_files) : [];

            $removeFiles = $request->input($removeKey, []);

            if (!empty($removeFiles)) {
                $existingFiles = array_filter($existingFiles, function ($file) use ($removeFiles) {
                    return !in_array(trim($file), $removeFiles);
                });
            }

            if ($request->hasFile($giaoTrinhKey)) {
                $files = $request->file($giaoTrinhKey);

                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {
                    if (!$file instanceof UploadedFile || !$file->isValid()) {
                        continue;
                    }

                    $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '-' . time() . '-' . Str::lower(Str::random(6))
                        . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs('center_monhoc', $fileName, 'r2');

                    if (false === $path) {
                        throw new RuntimeException('Cannot upload program material file.');
                    }

                    $publicUrl = Storage::disk('r2')->url($path);
                    $existingFiles[] = $publicUrl;
                    $extension = strtolower($file->getClientOriginalExtension());
                    $typeMap = [
                        'pdf' => 'pdf',
                        'doc' => 'word',
                        'docx' => 'word',
                        'ppt' => 'ppt',
                        'pptx' => 'ppt',
                        'xls' => 'excel',
                        'xlsx' => 'excel',
                        'jpg' => 'image',
                        'jpeg' => 'image',
                        'png' => 'image',
                        'gif' => 'image',
                    ];

                    $documentRows[] = [
                        'ten' => $file->getClientOriginalName(),
                        'file_path' => $publicUrl,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'loai' => $typeMap[$extension] ?? 'other',
                        'is_public' => 1,
                        'uploaded_by' => session('emailtrungtam'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            $libFiles = $request->input($libKey, []);

            foreach ($libFiles as $libFile) {
                if (!in_array($libFile, $existingFiles)) {
                    $existingFiles[] = $libFile;
                }
            }

            $materialRows[] = [
                'program_id' => $programId,
                'id_hocphan' => (int)$hpId,
                'thu_tu' => $index + 1,
                'bat_buoc' => true,
                'giao_trinh_files' => implode(',', array_filter($existingFiles)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->chuongTrinhRepository->insertWizardMaterialFiles($documentRows);
        $this->chuongTrinhRepository->saveWizardSubjectMaterials($materialRows);
    }

    /**
     * Upload thumbnail to storage.
     *
     * @param UploadedFile $file
     * @param string $fileName
     *
     * @throws RuntimeException
     *
     * @return string
     */
    private function uploadThumbnail(UploadedFile $file, string $fileName): string
    {
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');
        $path = 'center_programs/' . $fileName;

        $fileRealPath = $file->getRealPath();
        $contents = (false !== $fileRealPath && file_exists($fileRealPath)) ? file_get_contents($fileRealPath) : false;

        if (false === $contents) {
            Log::error('Failed to read uploaded center program thumbnail file content.', [
                'path' => $path,
            ]);

            throw new RuntimeException('Cannot read uploaded thumbnail file.');
        }

        if (!$r2Url) {
            try {
                $saved = Storage::disk('public')->put($path, $contents);

                if (!$saved || !Storage::disk('public')->exists($path)) {
                    throw new RuntimeException('Upload thumbnail to local storage failed. Program data was not saved.');
                }

                return asset('storage/' . $path);
            } catch (Exception $e) {
                Log::error('Failed to upload center program thumbnail locally.', [
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]);

                throw $e instanceof RuntimeException ? $e : new RuntimeException('Upload thumbnail to local storage failed. Program data was not saved.', 0, $e);
            }
        }

        try {
            $saved = Storage::disk('r2')->put($path, $contents, 'public');

            if (!$saved) {
                throw new RuntimeException('Upload thumbnail to R2 failed. Program data was not saved.');
            }

            return rtrim($r2Url, '/') . '/' . $path;
        } catch (Exception $e) {
            Log::error('Failed to upload center program thumbnail to R2.', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);

            throw $e instanceof RuntimeException ? $e : new RuntimeException('Upload thumbnail to R2 failed. Program data was not saved.', 0, $e);
        }
    }

    /**
     * Generate a safe thumbnail file name for R2 object keys.
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    private function generateThumbnailFileName(UploadedFile $file): string
    {
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug(Str::ascii($baseName));

        if ('' === $slug) {
            $slug = 'thumbnail';
        }

        return time() . '_' . $slug . ($extension ? '.' . $extension : '');
    }

    /**
     * Normalize thumbnail URL to R2 URL when legacy domain URLs exist in database.
     *
     * @param string|null $thumbnail
     *
     * @return string
     */
    private function normalizeThumbnailUrl(?string $thumbnail): string
    {
        if (empty($thumbnail)) {
            return config('site_assets.public_images_default2');
        }

        $trimmed = trim($thumbnail);

        if ((str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://'))
            && !str_contains($trimmed, 'dev-ptit.ig-sol.com/storage/')) {
            return $trimmed;
        }

        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');

        if (str_contains($trimmed, 'center_programs/')) {
            $fileName = basename(parse_url($trimmed, PHP_URL_PATH) ?: $trimmed);
            $localRelPath = 'center_programs/' . $fileName;

            if (Storage::disk('public')->exists($localRelPath)) {
                return asset('storage/' . $localRelPath);
            }

            if ($r2Url) {
                return rtrim($r2Url, '/') . '/' . $localRelPath;
            }

            return asset('storage/' . $localRelPath);
        }

        return $trimmed;
    }

    /**
     * Get filtered program IDs for wizard index stats.
     *
     * @param string|null $search
     * @param string|null $status
     * @param string|null $author
     * @param mixed $categoryId
     * @param string|null $tag
     *
     * @return array
     */
    private function getWizardFilteredProgramIds(
        ?string $search,
        ?string $status,
        ?string $author,
        mixed $categoryId,
        ?string $tag = null
    ): array {
        $query = DB::table('table_center_program')->whereNull('deleted_at');

        if (!empty($search)) {
            $query->where(function ($filterQuery) use ($search) {
                $filterQuery->where('ten', 'like', '%' . $search . '%')
                    ->orWhere('ma', 'like', '%' . $search . '%');
            });
        }

        if (!empty($status)) {
            $query->where('trang_thai', $status);
        }

        if (!empty($author)) {
            $query->where('tac_gia', $author);
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($tag)) {
            $this->applyTagFilter($query, $tag);
        }

        return $query->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->filter(fn (int $id) => $id > 0)
            ->values()
            ->all();
    }

    /**
     * Build catalog totals for the wizard program list header.
     *
     * @param array $programIds
     * @param array $enrollmentStats
     *
     * @return array
     */
    private function buildWizardIndexStats(array $programIds, array $enrollmentStats): array
    {
        if (empty($programIds)) {
            return [
                'programs' => 0,
                'classes' => 0,
                'students' => 0,
            ];
        }

        return [
            'programs' => count($programIds),
            'classes' => $enrollmentStats['total_classes'],
            'students' => $enrollmentStats['total_students'],
        ];
    }

    /**
     * Prepare display-ready fields for a program card.
     *
     * @param object $program
     *
     * @return void
     */
    private function prepareProgramCardDisplay(object $program): void
    {
        $status = (string)$program->trang_thai;
        $statusDisplay = match ($status) {
            CenterProgramConstants::STATUS_ACTIVE => [
                'label' => 'Công khai',
                'icon' => 'fa-globe',
                'color' => '#059669',
                'bg' => 'rgba(236, 253, 245, 0.88)',
                'border' => 'rgba(167, 243, 208, 0.8)',
            ],
            default => [
                'label' => 'Cá nhân',
                'icon' => 'fa-lock',
                'color' => '#d97706',
                'bg' => 'rgba(254, 243, 199, 0.88)',
                'border' => 'rgba(253, 230, 138, 0.8)',
            ],
        };

        $createdAt = !empty($program->created_at) ? Carbon::parse($program->created_at) : null;
        $updatedAt = !empty($program->updated_at) ? Carbon::parse($program->updated_at) : null;

        $program->card_cover_url = $this->normalizeThumbnailUrl($program->thumbnail);
        $program->card_status_label = $statusDisplay['label'];
        $program->card_status_icon = $statusDisplay['icon'];
        $program->card_status_color = $statusDisplay['color'];
        $program->card_status_bg = $statusDisplay['bg'];
        $program->card_status_border = $statusDisplay['border'];
        $program->card_status_options = [
            [
                'value' => CenterProgramConstants::STATUS_ACTIVE,
                'label' => 'Công khai',
                'icon' => 'fa-globe',
                'color' => '#059669',
            ],
            [
                'value' => CenterProgramConstants::STATUS_ARCHIVED,
                'label' => 'Cá nhân',
                'icon' => 'fa-lock',
                'color' => '#d97706',
            ],
        ];
        $program->card_description = Str::limit(
            $program->mota ?? ($program->muc_tieu ?? 'Đang cập nhật nội dung...'),
            80
        );
        $program->card_created_at_timestamp = $createdAt?->timestamp ?? 0;
        $program->card_created_at_label = $createdAt?->format('d/m/Y') ?? 'chưa rõ';
        $program->card_updated_at_label = $updatedAt?->format('d/m/Y') ?? 'chưa rõ';
    }

    /**
     * Extract certificate required subjects from request.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function extractCertRequiredSubjects(Request $request): ?string
    {
        $subjects = $request->input('cert_required_subjects', $request->input('cert_req_subjects', []));

        if (is_string($subjects)) {
            $decoded = json_decode($subjects, true);

            if (is_array($decoded)) {
                $subjects = $decoded;
            }
        }

        if (!is_array($subjects)) {
            return null;
        }

        $ids = array_values(array_filter(array_map('intval', $subjects), fn ($id) => $id > 0));

        return !empty($ids) ? json_encode($ids) : null;
    }

    /**
     * Extract coordinates JSON from request.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function extractCoordinatesJson(Request $request): ?string
    {
        $coords = $request->input('coordinates_json');

        if (empty($coords)) {
            return null;
        }

        if (is_array($coords)) {
            return json_encode($coords, JSON_UNESCAPED_UNICODE);
        }

        return is_string($coords) ? trim($coords) : null;
    }

    /**
     * Upload certificate background image file.
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    private function uploadCertBackgroundImage(UploadedFile $file): string
    {
        $fileName = 'cert_bg_' . Str::random(10) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');
        $path = 'center_certificates/' . $fileName;

        $fileRealPath = $file->getRealPath();
        $contents = (false !== $fileRealPath && file_exists($fileRealPath)) ? file_get_contents($fileRealPath) : false;

        if (false === $contents) {
            Log::error('Failed to read uploaded certificate background file content.', [
                'path' => $path,
            ]);

            throw new RuntimeException('Cannot read uploaded certificate background file.');
        }

        if (!$r2Url) {
            try {
                $saved = Storage::disk('public')->put($path, $contents);

                if (!$saved || !Storage::disk('public')->exists($path)) {
                    throw new RuntimeException('Upload certificate background to local storage failed.');
                }

                return asset('storage/' . $path);
            } catch (Exception $e) {
                Log::error('Failed to upload certificate background locally.', [
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]);

                throw $e instanceof RuntimeException ? $e : new RuntimeException('Upload certificate background failed.', 0, $e);
            }
        } else {
            try {
                $saved = Storage::disk('r2')->put($path, $contents);

                if (!$saved) {
                    throw new RuntimeException('Upload certificate background to R2 failed.');
                }

                return rtrim($r2Url, '/') . '/' . $path;
            } catch (Exception $e) {
                Log::error('Failed to upload certificate background to R2.', [
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]);

                throw $e instanceof RuntimeException ? $e : new RuntimeException('Upload certificate background failed.', 0, $e);
            }
        }
    }

    /**
     * Validate and encode a program-only dialogue.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeProgramDialoguePayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $content = is_array($data) ? trim((string)($data['content'] ?? '')) : '';

        if ('' === $content || mb_strlen($content) > 65535) {
            throw ValidationException::withMessages(['content_dialogue_payload' => 'Bản hội thoại riêng cần có nội dung và không quá 65.535 ký tự.']);
        }

        return json_encode(['content' => $content], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Validate and encode a program-only vocabulary list.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeProgramVocabularyPayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $content = is_array($data) ? ($data['content'] ?? null) : null;

        if (is_string($content)) {
            if ('' === trim($content) || mb_strlen($content) > 65535) {
                throw ValidationException::withMessages(['content_vocabulary_payload' => 'Nội dung từ vựng cần có từ 1 đến 65.535 ký tự.']);
            }

            return json_encode(['content' => $content], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }
        $words = is_array($data) ? ($data['words'] ?? null) : null;

        if (!is_array($words) || count($words) < 1 || count($words) > 500) {
            throw ValidationException::withMessages(['content_vocabulary_payload' => 'Bản từ vựng riêng cần có từ 1 đến 500 dòng.']);
        }

        $normalized = [];

        foreach ($words as $word) {
            if (!is_array($word)) {
                throw ValidationException::withMessages(['content_vocabulary_payload' => 'Dòng từ vựng không hợp lệ.']);
            }

            $row = [];

            foreach (['term', 'reading', 'meaning', 'example', 'translation'] as $field) {
                $value = trim((string)($word[$field] ?? ''));

                if (mb_strlen($value) > 2000) {
                    throw ValidationException::withMessages(['content_vocabulary_payload' => 'Mỗi ô từ vựng tối đa 2000 ký tự.']);
                }
                $row[$field] = $value;
            }
            $normalized[] = $row;
        }

        return json_encode(['words' => $normalized], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Apply exact tag filter to program query.
     *
     * @param object $query
     * @param string $tag
     *
     * @return void
     */
    private function applyTagFilter(object $query, string $tag): void
    {
        $tag = trim($tag);

        if ('' === $tag) {
            return;
        }

        $query->where(function ($tagQuery) use ($tag) {
            $tagQuery->whereRaw("FIND_IN_SET(?, REPLACE(tags, ', ', ',')) > 0", [$tag])
                ->orWhereRaw("CONCAT(',', REPLACE(REPLACE(tags, ' ,', ','), ', ', ','), ',') LIKE ?", ['%,' . $tag . ',%']);
        });
    }

    /**
     * Build hierarchical category select options for program forms.
     *
     * @param Collection $categories
     *
     * @return array<int, array{value: string, label: string, title: string}>
     */
    private function buildProgramCategorySelectOptions(Collection $categories): array
    {
        $byParent = $categories->groupBy(fn (object $c) => (string)($c->parent_id ?? 0));
        $result = [];

        $walk = function (string $parentId, int $depth) use (&$walk, &$result, $byParent): void {
            foreach ($byParent->get($parentId, collect()) as $category) {
                $prefix = $depth > 0 ? str_repeat('— ', $depth) : '';
                $result[] = [
                    'value' => (string)$category->id,
                    'label' => $prefix . (string)$category->ten,
                    'title' => (string)$category->ten,
                ];
                $walk((string)$category->id, $depth + 1);
            }
        };

        $walk('0', 0);

        $visitedIds = array_column($result, 'value');

        foreach ($categories as $category) {
            if (!in_array((string)$category->id, $visitedIds, true)) {
                $result[] = [
                    'value' => (string)$category->id,
                    'label' => (string)$category->ten,
                    'title' => (string)$category->ten,
                ];
            }
        }

        return $result;
    }

    /**
     * @return array
     */
    private function getAllTags(): array
    {
        $programs = DB::table('table_center_program')
            ->whereNotNull('tags')
            ->whereNull('deleted_at')
            ->pluck('tags')
            ->toArray();

        $tags = [];

        foreach ($programs as $tagStr) {
            $parts = explode(',', $tagStr);

            foreach ($parts as $tag) {
                $tag = trim($tag);

                if ('' !== $tag && !in_array($tag, $tags)) {
                    $tags[] = $tag;
                }
            }
        }
        sort($tags);

        return $tags;
    }
}
