<?php

namespace App\Handler\TCHC;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Service\GiangvienService;
use App\DTO\TCHC\CongvanDTO;

class DocumentariesHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    public function getDocPermissions($docId)
    {
        return DB::select('SELECT a.*, b.* FROM table_congvan_docpermission AS a, table_giangvien AS b WHERE a.id_user = b.id AND  a.id_cong_van_den = ?', [$docId]);
    }

    public function getAllLecturers()
    {
        return DB::select('SELECT * FROM table_giangvien');
    }

    public function getDepartmentsByEmail($email)
    {
        return DB::select("SELECT b.id, a.phongban_id, a.doanthe_id, b.tenphongkhoa FROM table_giangvien AS a, table_donvi_phongban AS b WHERE a.doanthe_id LIKE concat('%', b.id, '%') AND a.email LIKE ? UNION  SELECT b.id, a.phongban_id, a.doanthe_id, b.tenphongkhoa FROM table_giangvien AS a, table_donvi_phongban AS b WHERE (a.phongban_id = b.id) AND a.email LIKE ?", [$email, $email]);
    }

    public function checkDocPermission($docId, $userId)
    {
        return DB::select('SELECT id FROM table_congvan_docpermission WHERE id_cong_van_den = ? AND id_user = ?', [$docId, $userId]);
    }

    public function grantDocPermission($docId, $userId)
    {
        return DB::update('INSERT INTO table_congvan_docpermission (id_cong_van_den, id_user, created_at, updated_at) VALUES(?,?,?,?)', [$docId, $userId, Carbon::now(), Carbon::now()]);
    }

    public function getGiangVienByEmail($email)
    {
        return $this->giangvienService->findByEmail($email, ['id', 'email', 'chucdanh', 'hodem', 'ten']);
    }

    public function getPaginatedCongVanDen()
    {
        return \App\Entity\CongVanDen::query()->where('type', 0)->orderBy('local_index', 'desc')->paginate(12);
    }

    public function getTasksForUser($userId)
    {
        return \App\Entity\SmallTask::query()->where('id_user_to', $userId)->get();
    }

    public function getAllLoaiCongVan()
    {
        return \App\Entity\LoaiCongVan::all();
    }

    public function getAllNoiBanHanh()
    {
        return \App\Entity\NoiBanHanh::all();
    }

    public function createCongVanDen(CongvanDTO $dto)
    {
        $doc = \App\Entity\CongVanDen::query()->create($dto->toArray());
        $doc->save();

        return $doc;
    }

    public function createDocumentFile($docId, $filename)
    {
        $file = new \App\Entity\File();
        $file->id_cong_van = $docId;
        $file->filename = $filename;
        $file->save();

        return $file;
    }

    public function getFilenameById($id)
    {
        $file = \App\Entity\File::find($id);

        return $file ? $file->filename : null;
    }

    public function getCongVanDenDetail($id)
    {
        return \App\Entity\CongVanDen::query()->where('id', $id)->with('belongsToType')->with('from')->with('filenames')->first();
    }

    public function getCongVanDenById($id)
    {
        return \App\Entity\CongVanDen::query()->find($id);
    }

    public function getAllDonVi()
    {
        return \App\Entity\Donvi::all();
    }

    public function getAllUsers()
    {
        return \App\Entity\User::all();
    }

    public function updateCongVanDen($id, CongvanDTO $dto)
    {
        $doc = \App\Entity\CongVanDen::query()->find($id);
        $doc->update($dto->toArray());
        $doc->save();

        return $doc;
    }

    public function destroyCongVanDen($id)
    {
        return \App\Entity\CongVanDen::destroy($id);
    }
}
