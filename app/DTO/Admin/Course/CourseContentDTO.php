<?php

namespace App\DTO\Admin\Course;

use App\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;

class CourseContentDTO extends BaseDTO
{
    /**
     * @param int|null $id
     * @param array $noidung
     * @param array $id_noidung
     * @param array $files array of UploadedFile arrays
     * @param array $mo_ta descriptions per lesson
     * @param array $media_url media URLs per lesson
     * @param array $ngay_hien_thi display dates per lesson
     * @param array $han_hoan_thanh deadlines per lesson
     */
    public function __construct(
        public ?int $id = null,
        public array $noidung = [],
        public array $id_noidung = [],
        public array $files = [],
        public array $mo_ta = [],
        public array $media_url = [],
        public array $ngay_hien_thi = [],
        public array $han_hoan_thanh = []
    ) {}

    public static function fromRequest(\Illuminate\Http\Request $request, ...$args): self
    {
        $id = $args[0] ?? $request->route('id');
        return new self(
            id: $id,
            noidung: $request->input('noidung', []),
            id_noidung: $request->input('id_noidung', []),
            files: $request->file('files', []),
            mo_ta: $request->input('mo_ta', []),
            media_url: $request->input('media_url', []),
            ngay_hien_thi: $request->input('ngay_hien_thi', []),
            han_hoan_thanh: $request->input('han_hoan_thanh', [])
        );
    }
}
