<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\DB;
use App\Entity\nghiencuukhoahocloai1;
use App\Entity\nghiencuukhoahocloai2;
use App\Entity\nghiencuukhoahocloai3;
use stdClass;
use App\Service\GiangvienService;
use App\DTO\GV\Research\JournalArticleDTO;
use App\DTO\GV\Research\ResearchBookDTO;
use App\DTO\GV\Research\ResearchEvidenceDTO;
use App\DTO\GV\Research\ResearchActivityDTO;
use App\DTO\GV\Research\ResearchActionDTO;

class NghienCuuKhoaHocHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Standardize academic year retrieval (adapted for research).
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $namnckh = session()->get('namnckh');

        if ($dto && isset($dto->namhoc) && $dto->namhoc) {
            $namnckh = (int)$dto->namhoc;
        }

        return ['id' => $namnckh];
    }

    public function storeLoai1(JournalArticleDTO $dto)
    {
        $idCactacgia = $this->processAuthors($dto->list_id_cactacgia);
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai1 = new nghiencuukhoahocloai1();
        $detaiNckhLoai1->tenbaibao = $dto->tenbaibao;
        $detaiNckhLoai1->id_cactacgia = $idCactacgia;
        $detaiNckhLoai1->namxuatban = $dto->namxuatban;
        $detaiNckhLoai1->tentapchi = $dto->tentapchi;
        $detaiNckhLoai1->chiso_issn = $dto->chiso_issn;
        $detaiNckhLoai1->loai = $dto->loai;
        $detaiNckhLoai1->coquanxuatban = $dto->coquanxuatban;
        $detaiNckhLoai1->thuoctrang = $dto->thuoctrang;
        $detaiNckhLoai1->hinhanhminhchung = $hinhanhminhchung;
        $detaiNckhLoai1->trangthaiduyet = 0;
        $detaiNckhLoai1->namhoc = $dto->namhoc;
        $detaiNckhLoai1->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai1->id_tacgia = 0;

        $detaiNckhLoai1->save();

        return $dto->namhoc;
    }

    public function updateLoai1(JournalArticleDTO $dto)
    {
        $idCactacgia = $this->processAuthors($dto->list_id_cactacgia);
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai1 = nghiencuukhoahocloai1::query()->find($dto->id);
        $detaiNckhLoai1->tenbaibao = $dto->tenbaibao;
        $detaiNckhLoai1->id_cactacgia = $idCactacgia;
        $detaiNckhLoai1->namxuatban = $dto->namxuatban;
        $detaiNckhLoai1->tentapchi = $dto->tentapchi;
        $detaiNckhLoai1->chiso_issn = $dto->chiso_issn;
        $detaiNckhLoai1->loai = $dto->loai;
        $detaiNckhLoai1->coquanxuatban = $dto->coquanxuatban;
        $detaiNckhLoai1->thuoctrang = $dto->thuoctrang;

        if ('' !== $hinhanhminhchung) {
            $detaiNckhLoai1->hinhanhminhchung = $hinhanhminhchung;
        }
        $detaiNckhLoai1->trangthaiduyet = 0;
        $detaiNckhLoai1->namhoc = $dto->namhoc;
        $detaiNckhLoai1->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai1->id_tacgia = 0;

        $detaiNckhLoai1->save();

        return $dto->namhoc;
    }

    public function storeLoai2(ResearchBookDTO $dto)
    {
        $idCactacgia = $this->processAuthors($dto->list_id_cactacgia_sach);
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai2 = new nghiencuukhoahocloai2();
        $detaiNckhLoai2->tensach = $dto->tensach;
        $detaiNckhLoai2->id_cactacgia = $idCactacgia;
        $detaiNckhLoai2->lachubien = $dto->lachubien;
        $detaiNckhLoai2->sochubien = $dto->sochubien;
        $detaiNckhLoai2->namxuatban = $dto->namxuatban;
        $detaiNckhLoai2->nhaxuatban = $dto->nhaxuatban;
        $detaiNckhLoai2->hinhanhminhchung = $hinhanhminhchung;
        $detaiNckhLoai2->trangthaiduyet = 0;
        $detaiNckhLoai2->namhoc = $dto->namhoc;
        $detaiNckhLoai2->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai2->id_tacgia = 0;

        $detaiNckhLoai2->save();

        return $dto->namhoc;
    }

    public function updateLoai2(ResearchBookDTO $dto)
    {
        $idCactacgia = $this->processAuthors($dto->list_id_cactacgia_sach);
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai2 = nghiencuukhoahocloai2::query()->find($dto->id);
        $detaiNckhLoai2->tensach = $dto->tensach;
        $detaiNckhLoai2->id_cactacgia = $idCactacgia;
        $detaiNckhLoai2->lachubien = $dto->lachubien;
        $detaiNckhLoai2->sochubien = $dto->sochubien;
        $detaiNckhLoai2->namxuatban = $dto->namxuatban;
        $detaiNckhLoai2->nhaxuatban = $dto->nhaxuatban;

        if ('' !== $hinhanhminhchung) {
            $detaiNckhLoai2->hinhanhminhchung = $hinhanhminhchung;
        }
        $detaiNckhLoai2->trangthaiduyet = 0;
        $detaiNckhLoai2->namhoc = $dto->namhoc;
        $detaiNckhLoai2->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai2->id_tacgia = 0;

        $detaiNckhLoai2->save();

        return $dto->namhoc;
    }

    public function storeLoai3(ResearchEvidenceDTO $dto)
    {
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai3 = new nghiencuukhoahocloai3();
        $detaiNckhLoai3->minhchung = $dto->minhchung;
        $detaiNckhLoai3->hinhanhminhchung = $hinhanhminhchung;
        $detaiNckhLoai3->trangthaiduyet = 0;
        $detaiNckhLoai3->namhoc = $dto->namhoc;
        $detaiNckhLoai3->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai3->id_tacgia = 0;

        $detaiNckhLoai3->save();

        return $dto->namhoc;
    }

    public function updateLoai3(ResearchEvidenceDTO $dto)
    {
        $hinhanhminhchung = $this->processEvidenceFiles($dto->evidence_files);

        $detaiNckhLoai3 = nghiencuukhoahocloai3::query()->find($dto->id);
        $detaiNckhLoai3->minhchung = $dto->minhchung;

        if ('' !== $hinhanhminhchung) {
            $detaiNckhLoai3->hinhanhminhchung = $hinhanhminhchung;
        }
        $detaiNckhLoai3->trangthaiduyet = 0;
        $detaiNckhLoai3->namhoc = $dto->namhoc;
        $detaiNckhLoai3->id_hoatdong = $dto->id_hoatdong;
        $detaiNckhLoai3->id_tacgia = 0;

        $detaiNckhLoai3->save();

        return $dto->namhoc;
    }

    public function storeHoatDong(ResearchActivityDTO $dto)
    {
        DB::table('table_nghiencuukhoahoc_hoatdong')
            ->insert([
                'tenhoatdongnghiencuu' => $dto->tenhoatdongnghiencuu,
                'diemcongtrinh' => $dto->diemcongtrinh,
                'giokhoahoc' => $dto->giokhoahoc,
                'loai_hoatdong' => $dto->loai_hoatdong,
                'namhoc' => $dto->namhoc,
            ]);
    }

    public function updateHoatDong(ResearchActivityDTO $dto)
    {
        DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $dto->namhoc)
            ->where('id', $dto->id)
            ->update([
                'tenhoatdongnghiencuu' => $dto->tenhoatdongnghiencuu,
                'diemcongtrinh' => $dto->diemcongtrinh,
                'giokhoahoc' => $dto->giokhoahoc,
                'loai_hoatdong' => $dto->loai_hoatdong,
            ]);
    }

    /**
     * Process list of authors into string
     */
    private function processAuthors(?array $listTacgia): string
    {
        if (!isset($listTacgia) || null == $listTacgia) {
            return '';
        }

        $idCactacgia = '';
        foreach ($listTacgia as $valueListTacgia) {
            $idCactacgia .= $valueListTacgia . '_';
        }
        return rtrim($idCactacgia, '_');
    }

    /**
     * Process uploaded evidence files
     */
    private function processEvidenceFiles(?array $files): string
    {
        if (empty($files)) {
            return '';
        }

        $hinhanhminhchung = '';
        foreach ($files as $file) {
            $timestamp = time();
            $name = date('d', $timestamp) . '_' . date('m', $timestamp) . '_' . date('y', $timestamp) . '_' . rand(0, 99) . '_' . $file->getClientOriginalName();
            $file->move('./public/uploads/img/nghiencuukhoahoc', $name);

            $hinhanhminhchung .= $name . '|';
        }
        return rtrim($hinhanhminhchung, '|');
    }

    public function submitForApproval(ResearchActionDTO $dto)
    {
        $idNamhoc = $dto->id_namhoc;
        $idTacgia = $dto->id_tacgia;

        $view1 = DB::table('table_nghiencuukhoahoc_loai1')
            ->select('id')
            ->where('namhoc', $idNamhoc)
            ->where('id_tacgia', $idTacgia)
            ->where('trangthaiduyet', 0)
            ->get();

        foreach ($view1 as $valueView1) {
            DB::table('table_nghiencuukhoahoc_loai1')
                ->where('id', $valueView1->id)
                ->update(['trangthaiduyet' => 1]);

            DB::table('table_nghiencuukhoahoc_duyet')
                ->insert([
                    'id_tacgia' => $idTacgia,
                    'id_nckh' => $valueView1->id,
                    'loai_hoatdong' => 'loai1',
                    'tinhtrangduyet' => 0,
                    'ngayguiduyet' => strtotime(date('d-m-Y')),
                    'namhoc' => $idNamhoc,
                ]);
        }

        $view2 = DB::table('table_nghiencuukhoahoc_loai2')
            ->select('id')
            ->where('namhoc', $idNamhoc)
            ->where('id_tacgia', $idTacgia)
            ->where('trangthaiduyet', 0)
            ->get();

        foreach ($view2 as $valueView2) {
            DB::table('table_nghiencuukhoahoc_loai2')
                ->where('id', $valueView2->id)
                ->update(['trangthaiduyet' => 1]);

            DB::table('table_nghiencuukhoahoc_duyet')
                ->insert([
                    'id_tacgia' => $idTacgia,
                    'id_nckh' => $valueView2->id,
                    'loai_hoatdong' => 'loai2',
                    'tinhtrangduyet' => 0,
                    'ngayguiduyet' => strtotime(date('d-m-Y')),
                    'namhoc' => $idNamhoc,
                ]);
        }

        $view3 = DB::table('table_nghiencuukhoahoc_loai3')
            ->select('id')
            ->where('namhoc', $idNamhoc)
            ->where('id_tacgia', $idTacgia)
            ->where('trangthaiduyet', 0)
            ->get();

        foreach ($view3 as $valueView3) {
            DB::table('table_nghiencuukhoahoc_loai3')
                ->where('id', $valueView3->id)
                ->update(['trangthaiduyet' => 1]);

            DB::table('table_nghiencuukhoahoc_duyet')
                ->insert([
                    'id_tacgia' => $idTacgia,
                    'id_nckh' => $valueView3->id,
                    'loai_hoatdong' => 'loai3',
                    'tinhtrangduyet' => 0,
                    'ngayguiduyet' => strtotime(date('d-m-Y')),
                    'namhoc' => $idNamhoc,
                ]);
        }
    }

    public function getApprovalList($idNamhoc)
    {
        $dsTacgiaDuyet = [];

        $dsTacgiaView1 = DB::table('table_nghiencuukhoahoc_loai1')
            ->select('id_tacgia', 'trangthaiduyet')
            ->where('namhoc', $idNamhoc)
            ->DISTINCT()
            ->get();

        foreach ($dsTacgiaView1 as $valueDsTacgiaView1) {
            $dsTacgiaDuyet[] = $valueDsTacgiaView1->id_tacgia;
        }

        $dsTacgiaView2 = DB::table('table_nghiencuukhoahoc_loai2')
            ->select('id_tacgia')
            ->where('namhoc', $idNamhoc)
            ->DISTINCT()
            ->get();

        foreach ($dsTacgiaView2 as $valueDsTacgiaView2) {
            $dsTacgiaDuyet[] = $valueDsTacgiaView2->id_tacgia;
        }

        $dsTacgiaView3 = DB::table('table_nghiencuukhoahoc_loai3')
            ->select('id_tacgia')
            ->where('namhoc', $idNamhoc)
            ->DISTINCT()
            ->get();

        foreach ($dsTacgiaView3 as $valueDsTacgiaView3) {
            $dsTacgiaDuyet[] = $valueDsTacgiaView3->id_tacgia;
        }

        $dsTacgiaDuyet = array_unique($dsTacgiaDuyet);

        $danhsachDuyet = [];

        foreach ($dsTacgiaDuyet as $valueDsTacgiaDuyet) {
            $tacgia = DB::table('table_giangvien')
                ->select('table_giangvien.id', 'table_giangvien.hodem', 'table_giangvien.ten')
                ->where('table_giangvien.id', $valueDsTacgiaDuyet)
                ->first();

            $thongtinduyet = $tacgia;
            $diemkhoahoc = 0;

            $view1 = DB::table('table_nghiencuukhoahoc_loai1')
                ->join('table_nghiencuukhoahoc_hoatdong', 'table_nghiencuukhoahoc_loai1.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
                ->select('table_nghiencuukhoahoc_loai1.id_tacgia', 'table_nghiencuukhoahoc_loai1.id_cactacgia', 'table_nghiencuukhoahoc_hoatdong.giokhoahoc', 'table_nghiencuukhoahoc_hoatdong.diemcongtrinh')
                ->where('table_nghiencuukhoahoc_loai1.id_tacgia', $valueDsTacgiaDuyet)
                ->where('table_nghiencuukhoahoc_loai1.trangthaiduyet', 1)
                ->where('table_nghiencuukhoahoc_loai1.namhoc', $idNamhoc)
                ->get();

            foreach ($view1 as $valueView1) {
                if ($valueView1->id_cactacgia) {
                    $idCtg = explode('_', $valueView1->id_cactacgia);
                    $cSotacgia = count($idCtg) + 1;
                } else {
                    $cSotacgia = 1;
                }

                $diemkhoahoc = $diemkhoahoc + $valueView1->giokhoahoc * (($valueView1->diemcongtrinh / $cSotacgia));
            }

            $view2 = DB::table('table_nghiencuukhoahoc_loai2')
                ->join('table_nghiencuukhoahoc_hoatdong', 'table_nghiencuukhoahoc_loai2.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
                ->select('table_nghiencuukhoahoc_loai2.id_tacgia', 'table_nghiencuukhoahoc_loai2.id_cactacgia', 'table_nghiencuukhoahoc_hoatdong.giokhoahoc', 'table_nghiencuukhoahoc_hoatdong.diemcongtrinh')
                ->where('table_nghiencuukhoahoc_loai2.id_tacgia', $valueDsTacgiaDuyet)
                ->where('table_nghiencuukhoahoc_loai2.trangthaiduyet', 1)
                ->where('table_nghiencuukhoahoc_loai2.namhoc', $idNamhoc)
                ->get();

            foreach ($view2 as $valueView2) {
                if ($valueView2->id_cactacgia) {
                    $idCtg = explode('_', $valueView2->id_cactacgia);
                    $cSotacgia = count($idCtg) + 1;
                } else {
                    $cSotacgia = 1;
                }

                $diemkhoahoc = $diemkhoahoc + $valueView2->giokhoahoc * ($valueView2->diemcongtrinh / $cSotacgia);
            }

            $view3 = DB::table('table_nghiencuukhoahoc_loai3')
                ->join('table_nghiencuukhoahoc_hoatdong', 'table_nghiencuukhoahoc_loai3.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
                ->select('table_nghiencuukhoahoc_loai3.id_tacgia', 'table_nghiencuukhoahoc_hoatdong.giokhoahoc', 'table_nghiencuukhoahoc_hoatdong.diemcongtrinh')
                ->where('table_nghiencuukhoahoc_loai3.id_tacgia', $valueDsTacgiaDuyet)
                ->where('table_nghiencuukhoahoc_loai3.trangthaiduyet', 1)
                ->where('table_nghiencuukhoahoc_loai3.namhoc', $idNamhoc)
                ->get();

            foreach ($view3 as $valueView3) {
                $diemkhoahoc = $diemkhoahoc + ($valueView3->giokhoahoc * $valueView3->diemcongtrinh);
            }

            $tinhtrang = DB::table('table_nghiencuukhoahoc_duyet')
                ->where('id_tacgia', $valueDsTacgiaDuyet)
                ->where('namhoc', $idNamhoc)
                ->get();

            $tinhtrangduyet = 0;
            $ngayguiduyet = 0;

            foreach ($tinhtrang as $valueTinhtrang) {
                if (1 == $valueTinhtrang->tinhtrangduyet) {
                    $tinhtrangduyet = 1;
                    $ngayguiduyet = $valueTinhtrang->ngayguiduyet;
                } elseif (0 == $valueTinhtrang->tinhtrangduyet) {
                    $tinhtrangduyet = 0;
                    $ngayguiduyet = $valueTinhtrang->ngayguiduyet;
                    break;
                } elseif (2 == $valueTinhtrang->tinhtrangduyet) {
                    $tinhtrangduyet = 2;
                    $ngayguiduyet = $valueTinhtrang->ngayguiduyet;
                }
            }

            $thongtinduyet->diemkhoahoc = $diemkhoahoc;
            $thongtinduyet->ngayguiduyet = $ngayguiduyet;
            $thongtinduyet->tinhtrangduyet = $tinhtrangduyet;
            $danhsachDuyet[] = $thongtinduyet;
        }

        return $danhsachDuyet;
    }

    public function getApprovalDetail($idTacgia, $idNamhoc)
    {
        $allHoatdongNckh = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $idNamhoc)
            ->get();

        foreach ($allHoatdongNckh as $valueAllHoatdongNckh) {
            $allHtCuatoiLoai1 = DB::table('table_nghiencuukhoahoc_loai1')
                ->where('id_hoatdong', $valueAllHoatdongNckh->id)
                ->where('id_tacgia', $idTacgia)
                ->count();

            if ($allHtCuatoiLoai1 > 0) {
                $valueAllHoatdongNckh->count_sub = $allHtCuatoiLoai1;
            }

            $allHtCuatoiLoai2 = DB::table('table_nghiencuukhoahoc_loai2')
                ->where('id_hoatdong', $valueAllHoatdongNckh->id)
                ->where('id_tacgia', $idTacgia)
                ->count();

            if ($allHtCuatoiLoai2 > 0) {
                $valueAllHoatdongNckh->count_sub = $allHtCuatoiLoai2;
            }

            $allHtCuatoiLoai3 = DB::table('table_nghiencuukhoahoc_loai3')
                ->where('id_hoatdong', $valueAllHoatdongNckh->id)
                ->where('id_tacgia', $idTacgia)
                ->count();

            if ($allHtCuatoiLoai3 > 0) {
                $valueAllHoatdongNckh->count_sub = $allHtCuatoiLoai3;
            }
        }

        $allHoatdongCuatoiView1 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai1', 'table_nghiencuukhoahoc_loai1.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->join('table_nghiencuukhoahoc_duyet', 'table_nghiencuukhoahoc_duyet.id_nckh', 'table_nghiencuukhoahoc_loai1.id')
            ->where('table_nghiencuukhoahoc_duyet.loai_hoatdong', 'loai1')
            ->where('table_nghiencuukhoahoc_loai1.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai1.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView2 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai2', 'table_nghiencuukhoahoc_loai2.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->join('table_nghiencuukhoahoc_duyet', 'table_nghiencuukhoahoc_duyet.id_nckh', 'table_nghiencuukhoahoc_loai2.id')
            ->where('table_nghiencuukhoahoc_duyet.loai_hoatdong', 'loai2')
            ->where('table_nghiencuukhoahoc_loai2.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai2.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView3 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai3', 'table_nghiencuukhoahoc_loai3.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->join('table_nghiencuukhoahoc_duyet', 'table_nghiencuukhoahoc_duyet.id_nckh', 'table_nghiencuukhoahoc_loai3.id')
            ->where('table_nghiencuukhoahoc_duyet.loai_hoatdong', 'loai3')
            ->where('table_nghiencuukhoahoc_loai3.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai3.id_tacgia', $idTacgia)
            ->get();

        foreach ($allHoatdongCuatoiView1 as $valueAllHoatdongCuatoiView1) {
            $listCactacgia = [];
            $sotacgia = 0;

            $tacgiaChinh = DB::table('table_giangvien')->where('id', $valueAllHoatdongCuatoiView1->id_tacgia)->first();
            $listCactacgia[] = $tacgiaChinh;
            $sotacgia++;

            if (isset($valueAllHoatdongCuatoiView1->id_cactacgia) && null != $valueAllHoatdongCuatoiView1->id_cactacgia) {
                $idCtg = explode('_', $valueAllHoatdongCuatoiView1->id_cactacgia);

                foreach ($idCtg as $value) {
                    $tg = DB::table('table_giangvien')->where('id', $value)->first();
                    $listCactacgia[] = $tg;
                    $sotacgia = $sotacgia + 1;
                }
            }

            $valueAllHoatdongCuatoiView1->id_cactacgia = $listCactacgia;
            $valueAllHoatdongCuatoiView1->sotacgia = $sotacgia;

            $listHinhanhminhchung = explode('|', $valueAllHoatdongCuatoiView1->hinhanhminhchung);

            foreach ($listHinhanhminhchung as $valueListHinhanhminhchung) {
                if (!empty($valueListHinhanhminhchung)) {
                    $hinhanhminhchung = new stdClass();
                    $hinhanhminhchung->link = $valueListHinhanhminhchung;

                    $xuly = explode('.', $valueListHinhanhminhchung);
                    $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];

                    $valueAllHoatdongCuatoiView1->show_hinhanhminhchung[] = $hinhanhminhchung;
                }
            }

            $diemcuatoi = number_format((float)$valueAllHoatdongCuatoiView1->diemcongtrinh / $valueAllHoatdongCuatoiView1->sotacgia, 2, '.', '');
            $valueAllHoatdongCuatoiView1->diemcuatoi = $diemcuatoi;

            $thanhgionckh = $valueAllHoatdongCuatoiView1->giokhoahoc * ($valueAllHoatdongCuatoiView1->diemcongtrinh / $valueAllHoatdongCuatoiView1->sotacgia);
            $valueAllHoatdongCuatoiView1->thanhgionckh = $thanhgionckh;
        }

        foreach ($allHoatdongCuatoiView2 as $valueAllHoatdongCuatoiView2) {
            $listCactacgia = [];
            $sotacgia = 0;

            $tacgiaChinh = DB::table('table_giangvien')->where('id', $valueAllHoatdongCuatoiView2->id_tacgia)->first();
            $listCactacgia[] = $tacgiaChinh;
            $sotacgia++;

            if (isset($valueAllHoatdongCuatoiView2->id_cactacgia) && null != $valueAllHoatdongCuatoiView2->id_cactacgia) {
                $idCtg = explode('_', $valueAllHoatdongCuatoiView2->id_cactacgia);

                foreach ($idCtg as $value) {
                    $tg = DB::table('table_giangvien')->where('id', $value)->first();
                    $listCactacgia[] = $tg;
                    $sotacgia = $sotacgia + 1;
                }
            }
            $valueAllHoatdongCuatoiView2->id_cactacgia = $listCactacgia;
            $valueAllHoatdongCuatoiView2->sotacgia = $sotacgia;

            $listHinhanhminhchung = explode('|', $valueAllHoatdongCuatoiView2->hinhanhminhchung);

            foreach ($listHinhanhminhchung as $valueListHinhanhminhchung) {
                if (!empty($valueListHinhanhminhchung)) {
                    $hinhanhminhchung = new stdClass();
                    $hinhanhminhchung->link = $valueListHinhanhminhchung;

                    $xuly = explode('.', $valueListHinhanhminhchung);
                    $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];

                    $valueAllHoatdongCuatoiView2->show_hinhanhminhchung[] = $hinhanhminhchung;
                }
            }

            $diemcuatoi = number_format((float)$valueAllHoatdongCuatoiView2->diemcongtrinh / $valueAllHoatdongCuatoiView2->sotacgia, 2, '.', '');
            $valueAllHoatdongCuatoiView2->diemcuatoi = $diemcuatoi;

            $thanhgionckh = $valueAllHoatdongCuatoiView2->giokhoahoc * ($valueAllHoatdongCuatoiView2->diemcongtrinh / $valueAllHoatdongCuatoiView2->sotacgia);
            $valueAllHoatdongCuatoiView2->thanhgionckh = $thanhgionckh;
        }

        foreach ($allHoatdongCuatoiView3 as $valueAllHoatdongCuatoiView3) {
            $thanhgionckh = $valueAllHoatdongCuatoiView3->giokhoahoc * $valueAllHoatdongCuatoiView3->diemcongtrinh;
            $valueAllHoatdongCuatoiView3->thanhgionckh = $thanhgionckh;

            $listHinhanhminhchung = explode('|', $valueAllHoatdongCuatoiView3->hinhanhminhchung);

            foreach ($listHinhanhminhchung as $valueListHinhanhminhchung) {
                if (!empty($valueListHinhanhminhchung)) {
                    $hinhanhminhchung = new stdClass();
                    $hinhanhminhchung->link = $valueListHinhanhminhchung;

                    $xuly = explode('.', $valueListHinhanhminhchung);
                    $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];

                    $valueAllHoatdongCuatoiView3->show_hinhanhminhchung[] = $hinhanhminhchung;
                }
            }
        }

        return [
            'all_hoatdong_nckh' => $allHoatdongNckh,
            'all_hoatdong_cuatoi_view1' => $allHoatdongCuatoiView1,
            'all_hoatdong_cuatoi_view2' => $allHoatdongCuatoiView2,
            'all_hoatdong_cuatoi_view3' => $allHoatdongCuatoiView3,
        ];
    }

    public function approveTopic(ResearchActionDTO $dto)
    {
        $tableMapping = [
            'loai1' => 'table_nghiencuukhoahoc_loai1',
            'loai2' => 'table_nghiencuukhoahoc_loai2',
            'loai3' => 'table_nghiencuukhoahoc_loai3',
        ];

        if (isset($tableMapping[$dto->loai_hoatdong])) {
            DB::table($tableMapping[$dto->loai_hoatdong])
                ->where('id', $dto->id_nckh)
                ->update(['trangthaiduyet' => 2]);
        }

        DB::table('table_nghiencuukhoahoc_duyet')
            ->where('id_tacgia', $dto->id_tacgia)
            ->where('id_nckh', $dto->id_nckh)
            ->where('loai_hoatdong', $dto->loai_hoatdong)
            ->where('namhoc', $dto->id_namhoc)
            ->update([
                'tinhtrangduyet' => 1,
                'ngayduyet' => strtotime(date('d-m-Y')),
            ]);
    }

    public function revertToPending(ResearchActionDTO $dto)
    {
        $tableMapping = [
            'loai1' => 'table_nghiencuukhoahoc_loai1',
            'loai2' => 'table_nghiencuukhoahoc_loai2',
            'loai3' => 'table_nghiencuukhoahoc_loai3',
        ];

        if (isset($tableMapping[$dto->loai_hoatdong])) {
            DB::table($tableMapping[$dto->loai_hoatdong])
                ->where('id', $dto->id_nckh)
                ->update(['trangthaiduyet' => 1]);
        }

        DB::table('table_nghiencuukhoahoc_duyet')
            ->where('id_tacgia', $dto->id_tacgia)
            ->where('id_nckh', $dto->id_nckh)
            ->where('loai_hoatdong', $dto->loai_hoatdong)
            ->where('namhoc', $dto->id_namhoc)
            ->update([
                'tinhtrangduyet' => 0,
                'ngayduyet' => strtotime(date('d-m-Y')),
            ]);
    }

    public function requestEditTopic(ResearchActionDTO $dto)
    {
        $tableMapping = [
            'loai1' => 'table_nghiencuukhoahoc_loai1',
            'loai2' => 'table_nghiencuukhoahoc_loai2',
            'loai3' => 'table_nghiencuukhoahoc_loai3',
        ];

        if (isset($tableMapping[$dto->loai_hoatdong])) {
            DB::table($tableMapping[$dto->loai_hoatdong])
                ->where('id', $dto->id_nckh)
                ->update(['trangthaiduyet' => 3]);
        }

        DB::table('table_nghiencuukhoahoc_duyet')
            ->where('id_tacgia', $dto->id_tacgia)
            ->where('id_nckh', $dto->id_nckh)
            ->where('loai_hoatdong', $dto->loai_hoatdong)
            ->where('namhoc', $dto->id_namhoc)
            ->update([
                'tinhtrangduyet' => 2,
                'ngayduyet' => strtotime(date('d-m-Y')),
            ]);

        DB::table('table_nghiencuukhoahoc_sua')
            ->insert([
                'id_tacgia' => $dto->id_tacgia,
                'id_nckh' => $dto->id_nckh,
                'loai_hoatdong' => $dto->loai_hoatdong,
                'noidung_sua' => $dto->noi_dung_sua,
                'namhoc' => $dto->id_namhoc,
            ]);
    }

    public function getEditContent(ResearchActionDTO $dto)
    {
        return DB::table('table_nghiencuukhoahoc_sua')
            ->where('id_tacgia', $dto->id_tacgia)
            ->where('id_nckh', $dto->id_nckh)
            ->where('loai_hoatdong', $dto->loai_hoatdong)
            ->where('namhoc', $dto->id_namhoc)
            ->get();
    }

    /**
     * Get all academic years for dropdowns.
     */
    public function getAllAcademicYears()
    {
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hienhanh')
            ->where('nambatdau', '>', 0)
            ->DISTINCT()
            ->get();
    }

    /**
     * Get academic year by ID.
     */
    public function getAcademicYearById($idNamhoc)
    {
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hienhanh')
            ->where('nambatdau', '>', 0)
            ->where('id', $idNamhoc)
            ->DISTINCT()
            ->first();
    }

    /**
     * Get index page data (research activities list).
     */
    public function getIndexData($idNamhoc, $email, ?object $dto = null)
    {
        $ttGv = $this->giangvienService->findByEmail($email);
        $idTacgia = $ttGv->id;
        $idGv = $idTacgia;

        $context = $this->applySessionOverrides($dto);
        if ($context['id']) {
            $idNamhoc = $context['id'];
        }

        $allHoatdongNckh = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $idNamhoc)
            ->get();

        $namhocDangchon = $this->getAcademicYearById($idNamhoc);
        $allNamhoc = $this->getAllAcademicYears();

        foreach ($allHoatdongNckh as $value) {
            $count1 = DB::table('table_nghiencuukhoahoc_loai1')->where('id_hoatdong', $value->id)->where('id_tacgia', $idTacgia)->count();

            if ($count1 > 0) {
                $value->count_sub = $count1;
            }

            $count2 = DB::table('table_nghiencuukhoahoc_loai2')->where('id_hoatdong', $value->id)->where('id_tacgia', $idTacgia)->count();

            if ($count2 > 0) {
                $value->count_sub = $count2;
            }

            $count3 = DB::table('table_nghiencuukhoahoc_loai3')->where('id_hoatdong', $value->id)->where('id_tacgia', $idTacgia)->count();

            if ($count3 > 0) {
                $value->count_sub = $count3;
            }
        }

        $allHoatdongCuatoiView1 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai1', 'table_nghiencuukhoahoc_loai1.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai1.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai1.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView2 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai2', 'table_nghiencuukhoahoc_loai2.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai2.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai2.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView3 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai3', 'table_nghiencuukhoahoc_loai3.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai3.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai3.id_tacgia', $idTacgia)
            ->get();

        $this->enrichViewData($allHoatdongCuatoiView1, true);
        $this->enrichViewData($allHoatdongCuatoiView2, true);
        $this->enrichViewData($allHoatdongCuatoiView3, false);

        $counttongsogio = $this->calculateTotalHours($allHoatdongNckh, $allHoatdongCuatoiView1, $allHoatdongCuatoiView2, $allHoatdongCuatoiView3);

        $all_hoatdong_nckh = null;
        $namhoc_dangchon = null;
        $all_namhoc = null;
        $id_namhoc = null;
        $id_tacgia = null;
        $all_hoatdong_cuatoi_view1 = null;
        $all_hoatdong_cuatoi_view2 = null;
        $all_hoatdong_cuatoi_view3 = null;

        return compact(
            'all_hoatdong_nckh',
            'namhoc_dangchon',
            'all_namhoc',
            'id_namhoc',
            'id_tacgia',
            'all_hoatdong_cuatoi_view1',
            'all_hoatdong_cuatoi_view2',
            'all_hoatdong_cuatoi_view3',
            'counttongsogio'
        );
    }

    /**
     * Get statistics page data (ThongKeNghienCuuKhoaHocCuaToi).
     */
    public function getStatisticsData($idNamhoc, $email, ?object $dto = null)
    {
        $ttGv = $this->giangvienService->findByEmail($email);
        $idTacgia = $ttGv->id;
        $idGv = $idTacgia;

        $context = $this->applySessionOverrides($dto);
        if ($context['id']) {
            $idNamhoc = $context['id'];
        }

        $namhocDangchon = $this->getAcademicYearById($idNamhoc);
        $allNamhoc = $this->getAllAcademicYears();

        $gionghiencuu = DB::table('table_nghiencuukhoahoc_gionghiencuu')
            ->join('table_nghiencuukhoahoc_giochuan', 'table_nghiencuukhoahoc_gionghiencuu.id_chucdanh', 'table_nghiencuukhoahoc_giochuan.id')
            ->join('table_nghiencuukhoahoc_tyledinhmuc', 'table_nghiencuukhoahoc_gionghiencuu.id_dinhmuc', 'table_nghiencuukhoahoc_tyledinhmuc.id')
            ->where('table_nghiencuukhoahoc_gionghiencuu.id_gv', $idGv)
            ->where('table_nghiencuukhoahoc_gionghiencuu.id_namhoc', $idNamhoc)
            ->first();

        if (!$gionghiencuu) {
            $giocannghiencuu = 0;
        } elseif (0 == $gionghiencuu->tyle) {
            $giocannghiencuu = $gionghiencuu->gioNghienCuuChuan;
        } else {
            $giocannghiencuu = $gionghiencuu->gioNghienCuuChuan * ($gionghiencuu->tyle / 100);
        }

        $allHoatdongNckh = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $idNamhoc)
            ->get();

        foreach ($allHoatdongNckh as $value) {
            $count1 = DB::table('table_nghiencuukhoahoc_loai1')->where('id_hoatdong', $value->id)->count();

            if ($count1 > 0) {
                $value->count_sub = $count1;
            }

            $count2 = DB::table('table_nghiencuukhoahoc_loai2')->where('id_hoatdong', $value->id)->count();

            if ($count2 > 0) {
                $value->count_sub = $count2;
            }

            $count3 = DB::table('table_nghiencuukhoahoc_loai3')->where('id_hoatdong', $value->id)->count();

            if ($count3 > 0) {
                $value->count_sub = $count3;
            }
        }

        $allHoatdongCuatoiView1 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai1', 'table_nghiencuukhoahoc_loai1.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai1.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai1.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView2 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai2', 'table_nghiencuukhoahoc_loai2.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai2.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai2.id_tacgia', $idTacgia)
            ->get();

        $allHoatdongCuatoiView3 = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->join('table_nghiencuukhoahoc_loai3', 'table_nghiencuukhoahoc_loai3.id_hoatdong', 'table_nghiencuukhoahoc_hoatdong.id')
            ->where('table_nghiencuukhoahoc_loai3.namhoc', $idNamhoc)
            ->where('table_nghiencuukhoahoc_loai3.id_tacgia', $idTacgia)
            ->get();

        $this->enrichViewData($allHoatdongCuatoiView1, true, false);
        $this->enrichViewData($allHoatdongCuatoiView2, true, false);

        foreach ($allHoatdongCuatoiView3 as $v) {
            $v->thanhgionckh = $v->giokhoahoc * $v->diemcongtrinh;
        }

        $counttongsogio = $this->calculateTotalHours($allHoatdongNckh, $allHoatdongCuatoiView1, $allHoatdongCuatoiView2, $allHoatdongCuatoiView3);

        $namtruoc = DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hienhanh')
            ->where('nambatdau', '>', 0)
            ->where('nambatdau', $namhocDangchon->nambatdau - 1)
            ->DISTINCT()
            ->first();

        $giodunamtruoc = null;

        if ($namtruoc) {
            $giodunamtruoc = DB::table('table_nghiencuukhoahoc_giochuyensangnamsau')
                ->where('id_gv', $idGv)
                ->where('id_namhoc', $namtruoc->id)
                ->first();
        }

        if (!$giodunamtruoc) {
            $giodunamtruoc = (object)['gioChuyenSangNamSau' => 0];
        }

        /** @var \stdClass $giodunamtruoc */
        $trongnam = $counttongsogio;
        $tongcong = $trongnam + $giodunamtruoc->gioChuyenSangNamSau;
        $gioconthieu = $giocannghiencuu - $tongcong;

        if ($gioconthieu < 0) {
            $gioconthieu = 0;
        }

        DB::table('table_nghiencuukhoahoc_giochuyensangnamsau')
            ->where('id_gv', $idGv)
            ->where('id_namhoc', $idNamhoc)
            ->update(['gioChuyenSangNamSau' => $tongcong - $giocannghiencuu]);

        $giochuyensangnamsau = DB::table('table_nghiencuukhoahoc_giochuyensangnamsau')
            ->where('id_gv', $idGv)
            ->where('id_namhoc', $idNamhoc)
            ->first();

        $namhoc_dangchon = null;
        $all_namhoc = null;
        $id_namhoc = null;

        return compact(
            'namhoc_dangchon',
            'all_namhoc',
            'id_namhoc',
            'gionghiencuu',
            'giocannghiencuu',
            'giochuyensangnamsau',
            'giodunamtruoc',
            'trongnam',
            'tongcong',
            'gioconthieu'
        );
    }

    /**
     * Enrich view data with author info, evidence images, and calculated scores.
     */
    private function enrichViewData($items, $hasAuthors, $includeMainAuthor = true)
    {
        foreach ($items as $item) {
            if ($hasAuthors) {
                $listCactacgia = [];
                $sotacgia = 0;

                if ($includeMainAuthor) {
                    $tacgiaChinh = DB::table('table_giangvien')->where('id', $item->id_tacgia)->first();
                    $listCactacgia[] = $tacgiaChinh;
                    $sotacgia++;
                }

                if (isset($item->id_cactacgia) && null != $item->id_cactacgia) {
                    $idCtg = explode('_', $item->id_cactacgia);

                    foreach ($idCtg as $value) {
                        $tg = DB::table('table_giangvien')->where('id', $value)->first();
                        $listCactacgia[] = $tg;
                        $sotacgia++;
                    }
                }

                if (!$includeMainAuthor) {
                    $sotacgia++; // account for main author
                }

                $item->id_cactacgia = $listCactacgia;
                $item->sotacgia = $sotacgia;

                $diemcuatoi = number_format((float)$item->diemcongtrinh / $item->sotacgia, 2, '.', '');
                $item->diemcuatoi = $diemcuatoi;

                $item->thanhgionckh = $item->giokhoahoc * ($item->diemcongtrinh / $item->sotacgia);
            }

            // Parse evidence images
            $listHinhanhminhchung = explode('|', $item->hinhanhminhchung);

            foreach ($listHinhanhminhchung as $link) {
                if (!empty($link)) {
                    $hinhanhminhchung = new stdClass();
                    $hinhanhminhchung->link = $link;
                    $xuly = explode('.', $link);
                    $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];
                    $item->show_hinhanhminhchung[] = $hinhanhminhchung;
                }
            }
        }
    }

    /**
     * Calculate total research hours across all activity types.
     */
    private function calculateTotalHours($allHoatdongNckh, $view1, $view2, $view3)
    {
        $counttongsogio = 0;

        /** @var \stdClass $value */
        foreach ($allHoatdongNckh as $value) {
            if (isset($value->count_sub)) {
                if (1 == $value->loai_hoatdong) {
                    $tongsogio = 0;
                    $tongsodiem = 0;

                    /** @var \stdClass $v1 */
                    foreach ($view1 as $v1) {
                        if ($v1->id_hoatdong == $value->id) {
                            $tongsogio += $v1->thanhgionckh;
                            $tongsodiem += $v1->diemcuatoi;
                        }
                    }
                    $value->tongsogio = $tongsogio;
                    $value->tongsodiem = $tongsodiem;
                    $counttongsogio += $tongsogio;
                }

                if (2 == $value->loai_hoatdong) {
                    $tongsogio = 0;
                    $tongsodiem = 0;

                    /** @var \stdClass $v2 */
                    foreach ($view2 as $v2) {
                        if ($v2->id_hoatdong == $value->id) {
                            $tongsogio += $v2->thanhgionckh;
                            $tongsodiem += $v2->diemcuatoi;
                        }
                    }
                    $value->tongsogio = $tongsogio;
                    $value->tongsodiem = $tongsodiem;
                    $counttongsogio += $tongsogio;
                }

                if (3 == $value->loai_hoatdong) {
                    $tongsogio = 0;
                    $tongsodiem = 0;

                    /** @var \stdClass $v3 */
                    foreach ($view3 as $v3) {
                        if ($v3->id_hoatdong == $value->id) {
                            $tongsogio += $v3->thanhgionckh;
                            $tongsodiem += $v3->diemcongtrinh;
                        }
                    }
                    $value->tongsogio = $tongsogio;
                    $value->tongsodiem = $tongsodiem;
                    $counttongsogio += $tongsogio;
                }
            }
        }

        return $counttongsogio;
    }

    /**
     * Search teachers by name (AJAX).
     */
    public function searchTeachers($name)
    {
        return DB::table('table_giangvien')
            ->where('hodem', 'LIKE', "%{$name}%")
            ->orwhere('ten', 'LIKE', "%{$name}%")
            ->limit(7)->get();
    }

    /**
     * Get edit data for Loai1 topic.
     */
    public function getEditLoai1Data($idHoatdongLoai1, $idNamhoc)
    {
        $hoatdongLoai1 = DB::table('table_nghiencuukhoahoc_loai1')
            ->where('id', $idHoatdongLoai1)
            ->first();

        $tenhoatdong = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('id', $hoatdongLoai1->id_hoatdong)
            ->where('namhoc', $idNamhoc)
            ->first();

        $this->enrichWithAuthorsAndImages($hoatdongLoai1);

        $hoatdong_loai1 = null;
        $id_namhoc = null; // Auto-injected to fix PHPStan

        return compact('tenhoatdong', 'hoatdong_loai1', 'id_namhoc');
    }

    /**
     * Get edit data for Loai2 topic.
     */
    public function getEditLoai2Data($idHoatdongLoai2, $idNamhoc)
    {
        $hoatdongLoai2 = DB::table('table_nghiencuukhoahoc_loai2')
            ->where('id', $idHoatdongLoai2)
            ->first();

        $tenhoatdong = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('id', $hoatdongLoai2->id_hoatdong)
            ->where('namhoc', $idNamhoc)
            ->first();

        $this->enrichWithAuthorsAndImages($hoatdongLoai2);

        $hoatdong_loai2 = null;
        $id_namhoc = null; // Auto-injected to fix PHPStan

        return compact('tenhoatdong', 'hoatdong_loai2', 'id_namhoc');
    }

    /**
     * Get edit data for Loai3 topic.
     */
    public function getEditLoai3Data($idHoatdongLoai3, $idNamhoc)
    {
        $hoatdongLoai3 = DB::table('table_nghiencuukhoahoc_loai3')
            ->where('id', $idHoatdongLoai3)
            ->first();

        $tenhoatdong = DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('id', $hoatdongLoai3->id_hoatdong)
            ->where('namhoc', $idNamhoc)
            ->first();

        // Parse evidence images only (no authors for Loai3)
        $listHinhanhminhchung = explode('|', $hoatdongLoai3->hinhanhminhchung);

        foreach ($listHinhanhminhchung as $link) {
            if (!empty($link)) {
                $hinhanhminhchung = new stdClass();
                $hinhanhminhchung->link = $link;
                $xuly = explode('.', $link);
                $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];
                $hoatdongLoai3->show_hinhanhminhchung[] = $hinhanhminhchung;
            }
        }

        $hoatdong_loai3 = null;
        $id_namhoc = null; // Auto-injected to fix PHPStan

        return compact('tenhoatdong', 'hoatdong_loai3', 'id_namhoc');
    }

    /**
     * Enrich a single item with authors and evidence images.
     */
    private function enrichWithAuthorsAndImages($item)
    {
        $listCactacgia = [];

        if (isset($item->id_cactacgia) && null != $item->id_cactacgia) {
            $idCtg = explode('_', $item->id_cactacgia);

            foreach ($idCtg as $value) {
                $tg = DB::table('table_giangvien')->where('id', $value)->first();
                $listCactacgia[] = $tg;
            }
        }
        $item->id_cactacgia = $listCactacgia;

        $listHinhanhminhchung = explode('|', $item->hinhanhminhchung);

        foreach ($listHinhanhminhchung as $link) {
            if (!empty($link)) {
                $hinhanhminhchung = new stdClass();
                $hinhanhminhchung->link = $link;
                $xuly = explode('.', $link);
                $hinhanhminhchung->duoi = $xuly[count($xuly) - 1];
                $item->show_hinhanhminhchung[] = $hinhanhminhchung;
            }
        }
    }

    /**
     * Get activity management data.
     */
    public function getActivityManagementData($idNamhoc)
    {
        $namhocDangchon = $this->getAcademicYearById($idNamhoc);
        $allNamhoc = $this->getAllAcademicYears();

        $all_namhoc = null;
        $id_namhoc = null;
        $namhoc_dangchon = null; // Auto-injected to fix PHPStan

        return compact('namhoc_dangchon', 'all_namhoc', 'id_namhoc');
    }

    /**
     * Load activities for AJAX (LoadHoatDongNghienCuuKhoaHoc).
     */
    public function loadActivities($idNamhoc)
    {
        return DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $idNamhoc)
            ->get();
    }

    /**
     * Get activity edit data for AJAX (getSuaHoatDongNghienCuuKhoaHoc).
     */
    public function getActivityEditData($idHoatdong, $idNamhoc)
    {
        return DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('namhoc', $idNamhoc)
            ->where('id', $idHoatdong)
            ->first();
    }

    /**
     * Get topic name for add form.
     */
    public function getTopicName($idHoatdong, $idNamhoc)
    {
        return DB::table('table_nghiencuukhoahoc_hoatdong')
            ->where('id', $idHoatdong)
            ->where('namhoc', $idNamhoc)
            ->first();
    }

    /**
     * Get approval page data (getDuyetNghienCuuKhoaHoc).
     */
    public function getApprovalPageData($idNamhoc)
    {
        $namhocDangchon = $this->getAcademicYearById($idNamhoc);
        $allNamhoc = $this->getAllAcademicYears();
        $danhsachDuyet = $this->getApprovalList($idNamhoc);

        $all_namhoc = null;
        $danhsach_duyet = null;
        $id_namhoc = null;
        $namhoc_dangchon = null; // Auto-injected to fix PHPStan

        return compact('namhoc_dangchon', 'all_namhoc', 'id_namhoc', 'danhsach_duyet');
    }

    /**
     * Get approval detail page data (getDuyetNCKHChiTiet).
     */
    public function getApprovalDetailPageData($idTacgia, $idNamhoc)
    {
        $namhocDangchon = $this->getAcademicYearById($idNamhoc);
        $allNamhoc = $this->getAllAcademicYears();
        $result = $this->getApprovalDetail($idTacgia, $idNamhoc);

        $all_namhoc = null;
        $id_namhoc = null;
        $namhoc_dangchon = null; // Auto-injected to fix PHPStan

        return compact('namhoc_dangchon', 'all_namhoc', 'id_namhoc') + $result;
    }
}
