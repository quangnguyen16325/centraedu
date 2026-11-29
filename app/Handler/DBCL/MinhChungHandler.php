<?php

namespace App\Handler\DBCL;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Service\GiangvienService;
use App\Service\LophocphanService;
use App\DTO\DBCL\GradingWeightDTO;

class MinhChungHandler extends BaseHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
    }

    public function saveNoiBanHanh($minhChungID, $noiBanHanh)
    {
        DB::update(
            'update table_kiemdinh_minhchung set NoiBanHanh = ? where MinhChungID = ?',
            [$noiBanHanh, $minhChungID]
        );
    }

    public function getGiangVienByEmail($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    public function getLopHocPhan($idLhp)
    {
        return $this->lophocphanService->findById($idLhp, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky']);
    }

    public function updateTrongSoLhp($idLhp, GradingWeightDTO $dto)
    {
        $this->updateSingleTrongSo($idLhp, 1, $dto->chuyen_can);
        $this->updateSingleTrongSo($idLhp, 2, $dto->bai_tap);
        $this->updateSingleTrongSo($idLhp, 3, $dto->giua_ky);
        $this->updateSingleTrongSo($idLhp, 4, $dto->cuoi_ky);
        $this->updateSingleTrongSo($idLhp, 5, $dto->do_an);
    }

    private function updateSingleTrongSo($idLhp, $idTrongso, $value)
    {
        $query = DB::select('SELECT * FROM table_trongso_lhp WHERE id_lhp=? AND id_trongso=?', [$idLhp, $idTrongso]);

        if (0 == count($query)) {
            DB::update('insert into table_trongso_lhp(trongso,id_lhp, id_trongso) VALUES(?,?,?)', [$value, $idLhp, $idTrongso]);
        } else {
            DB::update('update table_trongso_lhp set trongso = ? where id_lhp =? and id_trongso = ?', [$value, $idLhp, $idTrongso]);
        }
    }

    public function getTrongSoList($idLhp)
    {
        return DB::table('table_trongso')
            ->leftJoin(DB::raw('(select * from table_trongso_lhp where id_lhp=' . $idLhp . ') as b'), 'table_trongso.ID', '=', 'b.id_trongso')
            ->select('table_trongso.tentrongso', 'table_trongso.matrongso', 'b.id_trongso', 'b.trongso')
            ->get();
    }
}
