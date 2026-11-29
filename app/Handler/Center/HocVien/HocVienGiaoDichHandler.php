<?php

namespace App\Handler\Center\HocVien;

use App\Repository\Center\HocVienGiaoDichRepository;

class HocVienGiaoDichHandler
{
    public function __construct(
        private readonly HocVienGiaoDichRepository $giaoDichRepository
    ) {
    }

    /**
     * Get payment history for a student.
     *
     * @param string $masv
     * @param array $filters
     *
     * @return array
     */
    public function getPaymentHistory(string $masv, array $filters = []): array
    {
        return $this->giaoDichRepository->getPaymentHistory($masv, $filters);
    }
}
