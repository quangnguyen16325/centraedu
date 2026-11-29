<?php

namespace App\Handler\Center;

use App\Repository\Center\AdminCertificateRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterCertificatePrintService;
use App\Validators\Request\AdminCertificateValidator;
use Illuminate\Http\Request;

class AdminCertificateHandler
{
    public function __construct(
        private readonly AdminCertificateRepository $repository,
        private readonly CenterAutoNotificationService $autoNotificationService,
        private readonly CenterCertificatePrintService $certificatePrintService,
        private readonly AdminCertificateValidator $validator
    ) {
    }

    /**
     * Get index data for Certificate Management page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $filters = [
            'program_id' => $request->input('program_id'),
            'loai' => $request->input('loai'),
            'q' => $request->input('q'),
        ];

        $certificates = $this->repository->getCertificatesQuery($filters)
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => $this->repository->countCertificatesByLoai(),
            'completion' => $this->repository->countCertificatesByLoai('completion'),
            'excellence' => $this->repository->countCertificatesByLoai('excellence'),
            'participation' => $this->repository->countCertificatesByLoai('participation'),
        ];

        $programs = $this->repository->getPrograms();
        $certTemplates = $this->repository->getPublicCertificateTemplates();
        $students = $this->repository->getStudents();
        $studentOptions = $students->map(function ($s) {
            $name = trim(($s->hodem ?? '') . ' ' . ($s->ten ?? ''));
            $label = $s->masv . ' - ' . $name;

            return [
                'value' => (string)$s->masv,
                'label' => $label,
                'title' => $label,
                'keywords' => $s->masv . ' ' . $name,
            ];
        })->toArray();

        return [
            'certificates' => $certificates,
            'stats' => $stats,
            'programs' => $programs,
            'certTemplates' => $certTemplates,
            'studentOptions' => $studentOptions,
            'filters' => $filters,
            'has_filter' => !empty($filters['program_id']) || !empty($filters['loai']) || !empty($filters['q']),
        ];
    }

    /**
     * Issue a new certificate.
     *
     * @param Request $request
     * @param string $issuedBy
     *
     * @return string
     */
    public function issueCertificate(Request $request, string $issuedBy): string
    {
        $validated = $this->validator->validateStore($request);

        $certNo = 'CC-' . date('Ymd') . '-' . str_pad($this->repository->getCertificateCount() + 1, 4, '0', STR_PAD_LEFT);

        $this->repository->insertCertificate([
            'masv' => trim($validated['masv']),
            'program_id' => $validated['program_id'] ?: null,
            'cert_template_id' => $validated['cert_template_id'],
            'certificate_no' => $certNo,
            'title' => trim($validated['title']),
            'issue_date' => now()->toDateString(),
            'issued_by' => $issuedBy,
            'loai' => $validated['loai'] ?? 'completion',
            'ghi_chu' => $validated['ghi_chu'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->autoNotificationService->notifyCertificateIssued(
            trim($validated['masv']),
            $certNo,
            trim($validated['title'])
        );

        return $certNo;
    }

    /**
     * Delete a certificate.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteCertificate(int $id): void
    {
        $this->repository->deleteCertificate($id);
    }

    /**
     * Get certificate detail for printing.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getCertificateForPrint(int $id): ?object
    {
        return $this->repository->getCertificateForPrint($id);
    }

    /**
     * Get certificate and template data for printing.
     *
     * @param int $id
     * @param bool $isDownloadPng
     *
     * @return array
     */
    public function getCertificatePrintData(int $id, bool $isDownloadPng = false): array
    {
        $cert = $this->repository->getCertificateForPrint($id);

        if (!$cert) {
            return [
                'cert' => null,
            ];
        }

        $template = $this->repository->resolveCertificateTemplate(
            isset($cert->cert_template_id) ? (int)$cert->cert_template_id : null,
            isset($cert->program_id) ? (int)$cert->program_id : null
        );

        return $this->certificatePrintService->buildPrintViewData($cert, $template, $isDownloadPng);
    }
}
