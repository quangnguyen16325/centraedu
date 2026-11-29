<?php

namespace App\Handler\Api;

use App\Constants\CompanyPolicyConstants;
use App\Repository\Api\InfoApiRepository;

class InfoApiHandler
{
    public function __construct(
        private readonly InfoApiRepository $repository
    ) {
    }

    /**
     * @return array
     */
    public function getPrograms(): array
    {
        $programs = $this->repository->getActivePrograms();

        foreach ($programs as $p) {
            $p->thumbnail = $this->resolveMediaUrl($p->thumbnail);
            $p->thumbnail_url = $p->thumbnail;
            $p->video_intro = $this->resolveMediaUrl($p->video_intro_url ?? null);
            $p->video_intro_url = $p->video_intro;
        }

        return ['programs' => $programs];
    }

    /**
     * @param int $id
     *
     * @return array|null
     */
    public function getProgramDetail(int $id): ?array
    {
        $program = $this->repository->getProgramById($id);

        if (!$program) {
            return null;
        }

        $subjects = $this->repository->getSubjectsByCategoryId((int)$program->category_id);
        $classes = $this->repository->getUpcomingClassesByProgramId($id);

        $thumbnailUrl = $this->resolveMediaUrl($program->thumbnail);
        $videoIntroUrl = $this->resolveMediaUrl($program->video_intro_url ?? null);

        return [
            'program' => [
                'id' => $program->id,
                'code' => $program->ma,
                'name' => $program->ten,
                'description' => $program->mota,
                'thumbnail' => $thumbnailUrl,
                'thumbnail_url' => $thumbnailUrl,
                'video_intro' => $videoIntroUrl,
                'video_intro_url' => $videoIntroUrl,
                'video_url' => $videoIntroUrl,
                'preview_video' => $videoIntroUrl,
                'price_from' => $program->gia_tu,
                'level' => $program->level,
                'total_sessions' => $program->so_buoi_hoc,
                'max_absences' => $program->so_buoi_nghi_toi_da,
                'objectives' => $program->muc_tieu,
                'registration_rules' => $program->quy_dinh_dang_ky,
                'graduation_conditions' => $program->dieu_kien_tot_nghiep,
                'cert_name' => $program->cert_name,
                'tags' => $program->tags,
            ],
            'subjects' => $subjects,
            'upcoming_classes' => $classes,
        ];
    }

    /**
     * Get FAQ list payload.
     *
     * @param int|null $programId
     *
     * @return array
     */
    public function getFaqs(?int $programId = null): array
    {
        return [
            'faqs' => $this->repository->getActiveFaqs($programId),
        ];
    }

    /**
     * Get public app info and statistics payload.
     *
     * @return array
     */
    public function getAppInfo(): array
    {
        return [
            'app_name' => 'Edura',
            'version' => '1.0.0',
            'api_version' => 'v1',
            'stats' => $this->repository->getAppStats(),
            'contact' => [
                'email' => 'support@edura.vn',
                'phone' => '0236.123.456',
            ],
        ];
    }

    /**
     * Get active company policies payload.
     *
     * @param string|null $type
     *
     * @return array
     */
    public function getCompanyPolicies(?string $type = null): array
    {
        $rows = $this->repository->getActiveCompanyPolicies($type);

        $policies = $rows->map(fn (object $row): array => $this->formatCompanyPolicy($row));

        return ['policies' => $policies];
    }

    /**
     * Get one active company policy detail payload.
     *
     * @param string $typeOrId
     *
     * @return array|null
     */
    public function getCompanyPolicyDetail(string $typeOrId): ?array
    {
        $row = $this->repository->findActiveCompanyPolicy($typeOrId);

        if (!$row) {
            return null;
        }

        return $this->formatCompanyPolicy($row);
    }

    /**
     * Format one company policy row for API responses.
     *
     * @param object $row
     *
     * @return array
     */
    private function formatCompanyPolicy(object $row): array
    {
        return [
            'id' => (int)$row->id,
            'title' => (string)$row->title,
            'type' => (string)$row->type,
            'type_label' => CompanyPolicyConstants::TYPE_LABELS[$row->type] ?? 'Khác',
            'content' => (string)$row->content,
            'created_at' => (string)($row->created_at ?? ''),
            'updated_at' => (string)($row->updated_at ?? ''),
        ];
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $target = trim($path);

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }

        $normalized = ltrim($target, '/');
        $r2Url = env('CLOUDFLARE_R2_URL') ?: config('filesystems.disks.r2.url');

        if (!empty($r2Url)) {
            if (str_starts_with($normalized, 'storage/')) {
                $normalized = substr($normalized, 8);
            }

            return rtrim($r2Url, '/') . '/' . ltrim($normalized, '/');
        }

        if (str_starts_with($normalized, 'center_classes/') || str_starts_with($normalized, 'center_programs/') || str_starts_with($normalized, 'uploads/') || str_starts_with($normalized, 'avatars/')) {
            return url('storage/' . $normalized);
        }

        return url($normalized);
    }
}
