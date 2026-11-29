<?php

namespace App\DTO\Admin\DeCuong;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class SyllabusDetailsDTO extends BaseDTO
{
    public function __construct(
        public ?int $subjectId = null,
        public int $theoryPeriods = 0,
        public int $exercisePeriods = 0,
        public int $practicePeriods = 0,
        public int $selfStudyPeriods = 0,
        public ?int $mentorId = null,
        public ?int $curriculumId = null,
        public array $coMentorIds = [],
        public ?int $departmentId = null,
        public ?string $subjectType = null,
        public ?string $knowledgeBlock = null,
        public ?string $summaryDescription = null,
        public ?string $knowledgeGoals = null,
        public ?string $skillGoals = null,
        public ?string $attitudeGoals = null,
        public ?string $tasks = null,
        public ?string $approvalDate = null,
        public array $textbooks = [],
        public array $referenceBooks = []
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            subjectId: (int)$request->input('id_ten_hoc_phan'),
            theoryPeriods: (int)$request->input('so_tiet_ly_thuyet', 0),
            exercisePeriods: (int)$request->input('so_tiet_bai_tap', 0),
            practicePeriods: (int)$request->input('so_tiet_thuc_hanh', 0),
            selfStudyPeriods: (int)$request->input('so_tiet_tu_hoc', 0),
            mentorId: (int)$request->input('id_giang_vien_phu_trach'),
            curriculumId: (int)$request->input('khungchuongtrinh'),
            coMentorIds: (array)$request->input('list_id_gvdc', []),
            departmentId: (int)$request->input('khoa_phu_trach'),
            subjectType: $request->input('loai_hoc_phan'),
            knowledgeBlock: $request->input('khoi_kien_thuc'),
            summaryDescription: $request->input('mota_tomtat'),
            knowledgeGoals: $request->input('muctieu_kienthuc'),
            skillGoals: $request->input('muctiey_kynang'),
            attitudeGoals: $request->input('muctieu_thaido'),
            tasks: $request->input('nhiemvu'),
            approvalDate: $request->input('ngay_phe_duyet'),
            textbooks: (array)$request->input('tai_lieu_tham_khao_giao_trinh', []),
            referenceBooks: (array)$request->input('tai_lieu_tham_khao_sach', [])
        );
    }
}
