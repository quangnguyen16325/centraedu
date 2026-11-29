<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DMGiangVienHandler;

class DM_GiangVien_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DMGiangVienHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Return all teachers with linked users.
     *
     * @return mixed
     */
    public function index(): mixed
    {
        return $this->handler->getAllTeachersWithUser();
    }
}
