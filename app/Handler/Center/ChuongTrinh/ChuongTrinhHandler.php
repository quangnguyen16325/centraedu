<?php

namespace App\Handler\Center\ChuongTrinh;

use App\Constants\CenterProgramConstants;
use App\Repository\Center\BaiTapVeNhaRepository;
use App\Repository\Center\ChuongTrinhRepository;
use App\Repository\Center\TaiLieuRepository;
use App\Services\Center\ClassCurriculumProgramSyncService;
use App\Services\Center\ProgramContactService;
use App\Services\Center\ProgramFaqService;
use App\Services\Center\ProgramLearningRulesService;
use App\Services\Center\ProgramOverviewService;
use App\Services\Center\ProgramReviewService;
use App\Services\Center\ProgramVersionService;
use App\Services\Center\ProgramRevisionPublishService;
use App\Services\Center\ProgramRevisionDraftService;
use App\Validators\Request\CenterProgramDetailValidator;
use App\Validators\Request\CenterProgramWizardValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use App\Services\Center\ProgramImportService;
use App\Services\Center\ProgramLearnAndDetailService;
use App\Services\Center\ProgramWizardService;

class ChuongTrinhHandler
{
    public function __construct(
        private readonly ProgramLearningRulesService $learningRulesService,
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly ProgramReviewService $programReviewService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramVersionService $programVersionService,
        private readonly ProgramContactService $programContactService,
        private readonly CenterProgramDetailValidator $detailValidator,
        private readonly CenterProgramWizardValidator $wizardValidator,
        private readonly ProgramOverviewService $programOverviewService,
        private readonly ProgramRevisionPublishService $revisionPublishService,
        private readonly ProgramRevisionDraftService $revisionDraftService,
        private readonly BaiTapVeNhaRepository $homeworkRepository,
        private readonly TaiLieuRepository $taiLieuRepository,
        private readonly ClassCurriculumProgramSyncService $classCurriculumSyncService,
        private readonly ProgramImportService $programImportService,
        private readonly ProgramWizardService $programWizardService,
        private readonly ProgramLearnAndDetailService $programLearnAndDetailService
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
        return $this->programWizardService->getWizardIndexData($request);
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
        $this->programWizardService->validateWizardStoreRequest($request);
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
        $this->programWizardService->validateWizardUpdateRequest($request, $id);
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
        return $this->programWizardService->createCompletionConfig($request);
    }

    /**
     * @param string|null $search
     * @param string|null $status
     * @param string|null $tag
     * @param string|null $sortBy
     *
     * @return Collection
     */
    public function getList(
        ?string $search = null,
        ?string $status = null,
        ?string $tag = null,
        ?string $sortBy = 'id_desc'
    ): Collection {
        $query = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->select(
                'id',
                'ma',
                'ten',
                'tac_gia',
                'mota',
                'muc_tieu',
                'tags',
                'trang_thai',
                'thumbnail',
                'category_id',
                'created_at',
                'updated_at',
                DB::raw('(SELECT COUNT(*) FROM table_center_lophocphan WHERE program_id = table_center_program.id AND deleted_at IS NULL) AS so_lop'),
                DB::raw('(SELECT COUNT(DISTINCT slhp.masv) FROM table_center_sv_lophocphan slhp JOIN table_center_lophocphan lhp ON slhp.center_lhp_id = lhp.id WHERE lhp.program_id = table_center_program.id AND lhp.deleted_at IS NULL) AS so_sv'),
                DB::raw("(SELECT COUNT(DISTINCT masv) FROM table_center_certificate WHERE program_id = table_center_program.id AND (loai IN ('completion', 'excellence') OR loai IS NULL)) AS so_tot_nghiep")
            );

        if ($search) {
            $query->where('ten', 'LIKE', "%{$search}%");
        }

        if ($status) {
            $query->where('trang_thai', $status);
        }

        if ($tag) {
            $this->applyTagFilter($query, $tag);
        }

        switch ($sortBy) {
            case 'name_asc':
            case 'ten_asc':
                $query->orderBy('ten', 'asc');
                break;
            case 'name_desc':
            case 'ten_desc':
                $query->orderBy('ten', 'desc');
                break;
            case 'asc':
            case 'id_asc':
                $query->orderBy('id', 'asc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $programs = $query->get();
        $programIds = $programs->pluck('id')->map(fn ($id) => (int)$id)->all();
        $ratingData = $this->programReviewService->getProgramListRatingData($programIds);

        return $programs->map(function ($program) use ($ratingData) {
            $rating = $ratingData[(int)$program->id] ?? null;
            $program->avg_rating = $rating?->avg_rating ?? 0;
            $program->avg_rating_display = $rating?->avg_rating_display ?? '0.0';
            $program->review_count = $rating?->review_count ?? 0;
            $program->rating_stars = $rating?->rating_stars ?? '';
            $program->rating_label = $rating?->rating_label ?? '(0)';

            return $program;
        })->values();
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        $program = DB::table('table_center_program')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$program) {
            return null;
        }

        $program->hocphan_count = DB::table('table_center_program_hocphan')
            ->where('program_id', $id)
            ->count();

        $program->cdr_count = DB::table('table_center_program_cdr')
            ->where('program_id', $id)
            ->count();

        $program->lop_count = DB::table('table_center_lophocphan')
            ->where('program_id', $id)
            ->whereNull('deleted_at')
            ->count();

        return $program;
    }

    /**
     * @param int $id
     *
     * @return array|null
     */
    public function getDetail(int $id): ?array
    {
        $program = $this->getById($id);

        if (!$program) {
            return null;
        }

        $hocphans = DB::table('table_center_program_hocphan AS cph')
            ->join('table_center_monhoc AS hp', 'cph.id_hocphan', '=', 'hp.id')
            ->where('cph.program_id', $id)
            ->orderBy('cph.thu_tu')
            ->select(
                'cph.id',
                'cph.id_hocphan',
                'cph.bat_buoc',
                'cph.thu_tu',
                'hp.ma_monhoc AS mahocphan',
                'hp.ten_monhoc AS tenhocphan',
                'hp.so_tin_chi AS soTC',
                DB::raw('COALESCE(cph.sessions_json, hp.sessions_json) as sessions_json')
            )
            ->get()
            ->toArray();

        $cdrs = DB::table('table_center_program_cdr')
            ->where('program_id', $id)
            ->orderBy('thu_tu')
            ->get()
            ->toArray();

        return [
            'program' => $program,
            'hocphans' => $hocphans,
            'cdrs' => $cdrs,
        ];
    }

    /**
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        $id = DB::table('table_center_program')->insertGetId($this->chuongTrinhRepository->withStrengthsColumn(
            $this->chuongTrinhRepository->withRequirementsColumn([
            'ten' => $data['ten'],
            'mota' => $data['mota'] ?? null,
            'muc_tieu' => $data['muc_tieu'] ?? null,
            'tac_gia' => $data['tac_gia'] ?? null,
            'quy_dinh_dang_ky' => $data['quy_dinh_dang_ky'] ?? null,
            'dieu_kien_tot_nghiep' => $data['dieu_kien_tot_nghiep'] ?? null,
            'tags' => $data['tags'] ?? null,
            'thumbnail' => $data['thumbnail'] ?? null,
            'trang_thai' => $data['trang_thai'] ?? CenterProgramConstants::STATUS_ARCHIVED,
            'created_by' => $data['created_by'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ] + (Schema::hasColumn(CenterProgramConstants::TABLE, 'category_id')
            ? ['category_id' => ($data['category_id'] ?? null)]
            : []), $data['yeu_cau_chuong_trinh'] ?? null),
            $data['diem_manh'] ?? null
        ));

        $ma = 'CT' . now()->format('Ym') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT);
        DB::table('table_center_program')->where('id', $id)->update(['ma' => $ma]);

        return $id;
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $updateData = array_filter([
            'ma' => $data['ma'] ?? null,
            'ten' => $data['ten'] ?? null,
            'mota' => $data['mota'] ?? null,
            'muc_tieu' => $data['muc_tieu'] ?? null,
            'tac_gia' => $data['tac_gia'] ?? null,
            'quy_dinh_dang_ky' => $data['quy_dinh_dang_ky'] ?? null,
            'dieu_kien_tot_nghiep' => $data['dieu_kien_tot_nghiep'] ?? null,
            'tags' => $data['tags'] ?? null,
            'thumbnail' => $data['thumbnail'] ?? null,
            'category_id' => Schema::hasColumn(CenterProgramConstants::TABLE, 'category_id')
                ? ($data['category_id'] ?? null)
                : null,
            'trang_thai' => $data['trang_thai'] ?? null,
        ], fn ($value) => null !== $value);

        $requirements = $data[CenterProgramConstants::COLUMN_YEU_CAU_CHUONG_TRINH]
            ?? $data['yeu_cau_chuong_trinh']
            ?? null;

        if (null !== $requirements) {
            $updateData = $this->chuongTrinhRepository->withRequirementsColumn(
                $updateData,
                $requirements
            );
        }

        if (array_key_exists('diem_manh', $data)) {
            $updateData = $this->chuongTrinhRepository->withStrengthsColumn(
                $updateData,
                $data['diem_manh']
            );
        }

        $updateData['updated_at'] = now();

        return DB::table(CenterProgramConstants::TABLE)
            ->where('id', $id)
            ->update($updateData) > 0;
    }

    /**
     * Record the completed program save in its history.
     *
     * @param int $programId
     * @param string $actor
     * @param string $note
     *
     * @return void
     */
    public function recordProgramSave(int $programId, string $actor, string $note): void
    {
        $this->revisionPublishService->updateCurrent($programId, $note, $actor);
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function softDelete(int $id): bool
    {
        return DB::table('table_center_program')
            ->where('id', $id)
            ->update(['deleted_at' => now()]) > 0;
    }

    /**
     * @param int $programId
     * @param int $hocphanId
     * @param int $thuTu
     * @param bool $batBuoc
     *
     * @return void
     */
    public function addHocPhan(int $programId, int $hocphanId, int $thuTu = 0, bool $batBuoc = true): void
    {
        DB::table('table_center_program_hocphan')->updateOrInsert(
            ['program_id' => $programId, 'id_hocphan' => $hocphanId],
            ['thu_tu' => $thuTu, 'bat_buoc' => $batBuoc, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    /**
     * @param int $programId
     * @param int $hocphanId
     *
     * @return bool
     */
    public function removeHocPhan(int $programId, int $hocphanId): bool
    {
        return DB::table('table_center_program_hocphan')
            ->where('program_id', $programId)
            ->where('id_hocphan', $hocphanId)
            ->delete() > 0;
    }

    /**
     * @param int $programId
     * @param array $order
     *
     * @return void
     */
    public function reorderHocPhan(int $programId, array $order): void
    {
        foreach ($order as $index => $hocphanId) {
            DB::table('table_center_program_hocphan')
                ->where('program_id', $programId)
                ->where('id_hocphan', $hocphanId)
                ->update(['thu_tu' => $index + 1]);
        }
    }

    /**
     * @param int $programId
     * @param string $tenCdr
     * @param string $noidung
     * @param int $thuTu
     *
     * @return int
     */
    public function addCdr(int $programId, string $tenCdr, string $noidung, int $thuTu = 0): int
    {
        return DB::table('table_center_program_cdr')->insertGetId([
            'program_id' => $programId,
            'ten_cdr' => $tenCdr,
            'noidung' => $noidung,
            'thu_tu' => $thuTu,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param int $id
     * @param string $tenCdr
     * @param string $noidung
     *
     * @return bool
     */
    public function updateCdr(int $id, string $tenCdr, string $noidung): bool
    {
        return DB::table('table_center_program_cdr')
            ->where('id', $id)
            ->update([
                'ten_cdr' => $tenCdr,
                'noidung' => $noidung,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function deleteCdr(int $id): bool
    {
        return DB::table('table_center_program_cdr')
            ->where('id', $id)
            ->delete() > 0;
    }

    /**
     * @return array
     */
    public function getAllHocPhan(): array
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->select('id', 'ma_monhoc AS mahocphan', 'ten_monhoc AS tenhocphan', 'so_tin_chi AS soTC', 'sessions_json', 'giao_trinh_files')
            ->get()
            ->toArray();
    }

    /**
     * Get subjects for the question picker.
     *
     * @return array
     */
    public function getSubjectsForQuestionPicker(): array
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->select('id', 'ten_monhoc')
            ->get()
            ->toArray();
    }

    /**
     * @return array
     */
    public function getAllTags(): array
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

    /**
     * @param int $programId
     *
     * @return array
     */
    public function getLearnResources(int $programId): array
    {
        return $this->programLearnAndDetailService->getLearnResources($programId);
    }

    /**
     * Get resources used for program creation and editing.
     *
     * @param int|null $selectedCertTemplateId
     *
     * @return array
     */
    public function getCreateResources(?int $selectedCertTemplateId = null): array
    {
        return $this->programLearnAndDetailService->getCreateResources($selectedCertTemplateId);
    }

    /**
     * Get learning data for a program.
     *
     * @param int $id
     *
     * @return array
     */
    public function getLearnData(int $id): array
    {
        return $this->programLearnAndDetailService->getLearnData($id);
    }

    /**
     * Get program detail data for display.
     *
     * @param int $id
     * @param Request $request
     *
     * @return array
     */
    public function getProgramDetailData(int $id, Request $request): array
    {
        return $this->programLearnAndDetailService->getProgramDetailData($id, $request);
    }

    /**
     * Extract learning rules accordion data for program detail.
     *
     * @param object $program
     *
     * @return array
     */
    public function getLearningRulesData(object $program): array
    {
        return $this->programLearnAndDetailService->getLearningRulesData($program);
    }

    /**
     * Extract FAQ accordion data for program detail.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getFaqDetailData(int $programId): array
    {
        return $this->programLearnAndDetailService->getFaqDetailData($programId);
    }

    /**
     * Extract student review list data for program detail.
     *
     * @param int $programId
     * @param string|null $tab
     * @param int $page
     *
     * @return array
     */
    public function getStudentReviewsListData(int $programId, ?string $tab = null, int $page = 1): array
    {
        return $this->programLearnAndDetailService->getStudentReviewsListData($programId, $tab, $page);
    }

    /**
     * Get detail json data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getDetailJsonData(int $id): ?array
    {
        return $this->programLearnAndDetailService->getDetailJsonData($id);
    }

    /**
     * Update status.
     *
     * @param int $id
     * @param string $status
     *
     * @return void
     */
    public function updateStatus(int $id, string $status): void
    {
        $this->chuongTrinhRepository->updateWizardProgram($id, ['trang_thai' => $status]);
    }

    /**
     * Check if ma exists.
     *
     * @param string $ma
     *
     * @return bool
     */
    public function checkMaExists(string $ma): bool
    {
        return DB::table('table_center_program')->where('ma', $ma)->whereNull('deleted_at')->exists();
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
        return $this->programWizardService->storeWizardProgram($request, $createdBy);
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
        return $this->programWizardService->createExamWithConfig($data, $createdBy);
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
        return $this->programWizardService->getWizardEditData($id);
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
        return $this->programWizardService->updateWizardProgram($id, $request, $savedBy);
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
        $this->programWizardService->publishWizardDraft($programId, $savedBy);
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
        $this->programWizardService->destroyWizardProgram($id);
    }

    /**
     * Import programs from rows of Excel/CSV data.
     *
     * @param array $rows
     * @param string $createdBy
     *
     * @return array
     */
    public function importPrograms(array $rows, string $createdBy): array
    {
        return $this->programImportService->importPrograms($rows, $createdBy);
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
}
