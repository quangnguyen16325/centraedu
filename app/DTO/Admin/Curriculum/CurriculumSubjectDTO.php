<?php

namespace App\DTO\Admin\Curriculum;

use App\DTO\BaseDTO;

class CurriculumSubjectDTO extends BaseDTO
{
    public function __construct(
        public int $id_khung,
        public int $id_hocphan,
        public string $hocky,
        public ?array $list_id_hptt = [],
        public ?array $list_id_hptq = [],
        public ?array $list_id_hpht = [],
        public ?array $list_id_hpsh = [],
        public ?array $list_id_hptd = [],
        public ?array $list_id_hphg = [],
        public int $tuchon = 0,
        public string $khoikienthuc = ''
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id_khung: (int) $request->input('khungchuongtrinh'),
            id_hocphan: (int) $request->input('id_ten_hoc_phan'),
            hocky: (string) $request->input('hocky'),
            list_id_hptt: (array) $request->input('list_id_hptt', []),
            list_id_hptq: (array) $request->input('list_id_hptq', []),
            list_id_hpht: (array) $request->input('list_id_hpht', []),
            list_id_hpsh: (array) $request->input('list_id_hpsh', []),
            list_id_hptd: (array) $request->input('list_id_hptd', []),
            list_id_hphg: (array) $request->input('list_id_hphg', []),
            tuchon: (int) $request->input('tuchon', 0),
            khoikienthuc: (string) $request->input('khoiluongkienthuc', '')
        );
    }
}
