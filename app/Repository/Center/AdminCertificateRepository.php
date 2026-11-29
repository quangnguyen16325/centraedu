<?php

namespace App\Repository\Center;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminCertificateRepository
{
    /**
     * Get certificate list query builder.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function getCertificatesQuery(array $filters = []): Builder
    {
        $q = DB::table('table_center_certificate AS c')
            ->leftJoin('table_sinhvien AS sv', 'c.masv', '=', 'sv.masv')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->select(
                'c.id',
                'c.certificate_no',
                'c.masv',
                'c.program_id',
                'c.title',
                'c.issue_date',
                'c.loai',
                DB::raw("COALESCE(CONCAT(sv.hodem,' ',sv.ten), c.masv) AS hoten"),
                'p.ten AS ten_chuong_trinh'
            );

        if (!empty($filters['program_id'])) {
            $q->where('c.program_id', $filters['program_id']);
        }

        if (!empty($filters['loai'])) {
            $q->where('c.loai', $filters['loai']);
        }

        if (!empty($filters['q'])) {
            $kw = '%' . trim($filters['q']) . '%';
            $q->where(function ($sub) use ($kw) {
                $sub->where('c.certificate_no', 'LIKE', $kw)
                    ->orWhere('c.masv', 'LIKE', $kw)
                    ->orWhere(DB::raw("CONCAT(sv.hodem, ' ', sv.ten)"), 'LIKE', $kw);
            });
        }

        return $q->orderByDesc('c.issue_date')->orderByDesc('c.id');
    }

    /**
     * Get list of programs.
     *
     * @return Collection
     */
    public function getPrograms(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get list of students.
     *
     * @param int|null $limit
     *
     * @return Collection
     */
    public function getStudents(?int $limit = null): Collection
    {
        $q = DB::table('table_sinhvien AS s')
            ->select('s.masv', 's.hodem', 's.ten', 's.is_center')
            ->leftJoin('table_center_sv_lophocphan AS lhp', 's.masv', '=', 'lhp.masv')
            ->selectRaw('MAX(CASE WHEN s.is_center = 1 OR lhp.id IS NOT NULL THEN 1 ELSE 0 END) AS is_center_student')
            ->groupBy('s.masv', 's.hodem', 's.ten', 's.is_center')
            ->orderByDesc('is_center_student')
            ->orderBy('s.ten')
            ->orderBy('s.hodem');

        if (null !== $limit) {
            $q->limit($limit);
        }

        return $q->get();
    }

    /**
     * Get public certificate templates.
     *
     * @return Collection
     */
    public function getPublicCertificateTemplates(): Collection
    {
        return DB::table('table_center_cert_template')
            ->where('visibility', 'public')
            ->orderBy('id')
            ->get();
    }

    /**
     * Count certificates by type (completion, excellence, participation) globally.
     *
     * @param string|null $loai
     *
     * @return int
     */
    public function countCertificatesByLoai(?string $loai = null): int
    {
        $q = DB::table('table_center_certificate');

        if (null !== $loai) {
            $q->where('loai', $loai);
        }

        return $q->count();
    }

    /**
     * Insert a new certificate.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertCertificate(array $data): int
    {
        return DB::table('table_center_certificate')->insertGetId($data);
    }

    /**
     * Get the next certificate sequence number for automatic generation.
     *
     * @return int
     */
    public function getCertificateCount(): int
    {
        return DB::table('table_center_certificate')->count();
    }

    /**
     * Delete a certificate.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteCertificate(int $id): int
    {
        return DB::table('table_center_certificate')->where('id', $id)->delete();
    }

    /**
     * Get a single certificate detail for print.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getCertificateForPrint(int $id): ?object
    {
        return DB::table('table_center_certificate AS c')
            ->join('table_sinhvien AS sv', 'c.masv', '=', 'sv.masv')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->where('c.id', $id)
            ->select(
                'c.id',
                'c.certificate_no',
                'c.masv',
                'c.program_id',
                'c.cert_template_id',
                'c.title',
                'c.issue_date',
                'c.issued_by',
                'c.loai',
                'c.ghi_chu',
                DB::raw("CONCAT(sv.hodem,' ',sv.ten) AS hoten"),
                'p.ten AS ten_chuong_trinh'
            )
            ->first();
    }

    /**
     * Resolve the certificate template used by a certificate.
     *
     * @param int|null $certTemplateId
     * @param int|null $programId
     *
     * @return object|null
     */
    public function resolveCertificateTemplate(?int $certTemplateId, ?int $programId): ?object
    {
        if (!empty($certTemplateId)) {
            return DB::table('table_center_cert_template')
                ->where('id', $certTemplateId)
                ->first();
        }

        if (empty($programId)) {
            return null;
        }

        $program = DB::table('table_center_program')
            ->where('id', $programId)
            ->select('cert_template_id')
            ->first();

        if (!$program || empty($program->cert_template_id)) {
            return null;
        }

        return DB::table('table_center_cert_template')
            ->where('id', $program->cert_template_id)
            ->first();
    }
}
