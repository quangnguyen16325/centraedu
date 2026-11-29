<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;
use App\Handler\KhaoThi\DeCuongHandler;
use Illuminate\Support\Facades\Request as FacadeRequest;

class DeCuongAjax extends AbstractKhaoThiController
{
    protected DeCuongHandler $handler;

    public function __construct(DeCuongHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function ajtenhocphan()
    {
        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $data = $this->handler->searchHocPhan($query);

            $output = '<ul>';
            $temp = 0;

            foreach ($data as $row) {
                if (0 == $temp) {
                    $output .= '<li data-value="' . $row->id . '" class="active" >' . $row->tenhocphan . ' (' . $row->mahocphan . ' - ' . $row->soTC . 'TC)</li>';
                } else {
                    $output .= '<li data-value="' . $row->id . '">' . $row->tenhocphan . ' (' . $row->mahocphan . ' - ' . $row->soTC . ')</li>';
                }

                $temp++;
            }

            $output .= '</ul>';
            echo $output;
        }
    }

    public function ajgiangvienphutrach()
    {
        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $data = $this->handler->searchGiangVien($query);

            $temp = 0;
            $output = '<ul>';

            foreach ($data as $row) {
                if (0 == $temp) {
                    $output .= '<li data-value="' . $row->id . '" class="active" >' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
                } else {
                    $output .= '<li data-value="' . $row->id . '">' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
                }

                $temp++;
            }

            $output .= '</ul>';
            echo $output;
        }
    }

    public function ajgiangviendaycung()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $idGvptc = (string)FacadeRequest::input('id_gvptc');
            $data = $this->handler->searchGiangVien($query);

            $temp = 0;
            $output = '<ul>';

            foreach ($data as $row) {
                if ($row->id != $idGvptc) {
                    if (0 == $temp) {
                        $output .= '<li data-value="' . $row->id . '" class="active" >' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
                    } else {
                        $output .= '<li data-value="' . $row->id . '">' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
                    }

                    $temp++;
                }
            }

            $output .= '</ul>';
            echo $output;
        }
    }

    public function ajselectnganh()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $idNganh = (string)FacadeRequest::input('id_nganh');
            $idHocphan = (string)FacadeRequest::input('id_hocphan');
            $khungchuongtrinh = (string)FacadeRequest::input('khungchuongtrinh');

            $result = $this->handler->getNganhCdrData($idNganh, $idHocphan, $khungchuongtrinh);
            $data = $result['data_cdr_chung'];
            $allMoilienhe = $result['all_moilienhe'];
            $allChuandaura = $result['all_chuandaura'];

            $output = '';
            $sttCdrChung = 1;

            foreach ($data as $valueCdrChung) {
                $output .= '<tr>';
                $output .= '<td class="stt-cdr">' . $sttCdrChung++ . '</td>';
                $output .= '<td class="noi-cdr-chung">' . $valueCdrChung->noidung_cdr_chung . '</td>';
                $output .= '<td class="list-cdr-hoc-phan" id="ds-cdr" >';
                $output .= '<div id="add-parent-cdr-' . $valueCdrChung->id_cdr_chung . '">';

                foreach ($allMoilienhe as $valueAllMoilienhe) {
                    if ($valueAllMoilienhe->id_chuandaura_chung == $valueCdrChung->id_cdr_chung) {
                        $output .= '<div class="line-add-cdr">';
                        $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
                        $output .= '<select name="list_cdr[]" multiple="multiple" required size="4" id="select_chuandaura">';

                        foreach ($allChuandaura as $valueAllChuandaura) {
                            $output .= '<option value="' . $valueAllChuandaura->stt . '" ';

                            if ($valueAllChuandaura->stt == $valueAllMoilienhe->id_chuandaura_monhoc) {
                                $output .= 'selected';
                            }

                            $output .= '>' . $valueAllChuandaura->noi_dung . '</option>';
                        }

                        $output .= '</select>';
                        $output .= '<select name="list_cdr[]" multiple="multiple" required id="select_mucdo">';
                        $output .= '<option value="0" ';

                        if (0 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>I</option>';

                        $output .= '<option value="1" ';

                        if (1 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>R</option>';

                        $output .= '<option value="2" ';

                        if (2 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>M</option>';

                        $output .= ' </select>';
                        $output .= '<span id="delete-moilienhe" data-value="' . $valueAllMoilienhe->id . '" >Xóa</span>';
                        $output .= '</div>';
                    }
                }

                $output .= '<div class="line-add-cdr">';
                $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
                $output .= '<select name="list_cdr[]" multiple="multiple" size="4" id="select_chuandaura">';

                foreach ($allChuandaura as $valueAllChuandaura) {
                    $output .= '<option value="' . $valueAllChuandaura->stt . '" >' . $valueAllChuandaura->noi_dung . '</option>';
                }

                $output .= '</select>';
                $output .= '<select name="list_cdr[]" multiple="multiple" id="select_mucdo">';
                $output .= '<option value="0" selected>I</option>';
                $output .= '<option value="1">R</option>';
                $output .= '<option value="2">M</option>';
                $output .= ' </select>';
                $output .= '<h5 id="add-moilienhe" data-value="' . $valueCdrChung->id_cdr_chung . '" >Thêm</h5>';
                $output .= '</div>';

                $output .= '</div>';
                $output .= '</td>';
                $output .= '</tr>';
            }

            echo $output;
        }
    }

    public function timkiemdecuong()
    {
        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $idKhoa = (string)FacadeRequest::input('id_khoa');
            $namhoc = (string)FacadeRequest::input('namhoc');

            $result = $this->handler->searchDecuong($query, $idKhoa, $namhoc);
            $allDecuong = $result['all_decuong'];

            $output = '';
            $stt = 1;

            foreach ($allDecuong as $valueDecuong) {
                if (0 == $idKhoa) {
                    $output .= '<tr>';
                    $output .= '<td>' . $stt++ . '</td>';
                    $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
                    $output .= '<td>' . $valueDecuong->hodem;
                    $output .= $valueDecuong->ten . '</td>';

                    if (0 == $valueDecuong->has_dghp) {
                        $output .= '<td>';
                        $output .= "<a href='" . url("admincp/decuong/danh-gia-hoc-phan/{$valueDecuong->id_decuong}") . "' class='add-dsdc'>Thêm đánh giá học phần</a>";
                        $output .= '</td>';
                    } else {
                        $output .= '<td>';
                        $output .= "<a href='" . url("admincp/decuong/edit-danh-gia-hoc-phan/{$valueDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa đánh giá học phần</a>";
                        $output .= '</td>';
                    }

                    if (0 == $valueDecuong->has_khgd) {
                        $output .= '<td>';
                        $output .= "<a href='" . url("admincp/decuong/ke-hoach-giang-day/{$valueDecuong->id_decuong}") . "' class='add-dsdc'>Thêm Kế hoạch giảng dạy và học</a>";
                        $output .= '</td>';
                    } else {
                        $output .= '<td>';
                        $output .= "<a href='" . url("admincp/decuong/ke-hoach-giang-day/{$valueDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa Kế hoạch giảng dạy và học</a>";
                        $output .= '</td>';
                    }

                    $output .= '<td class="list-icon l-icon-views">';
                    $output .= "<a href='" . url("admincp/decuong/xem-de-cuong/{$valueDecuong->id_decuong}") . "' >";
                    $output .= "<img src='" . url('./public/Images/icons/views.png') . "' >";
                    $output .= '</a>';
                    $output .= '</td>';

                    $output .= '<td class="list-icon">';
                    $output .= "<a href='" . url("admincp/decuong/edit-de-cuong/{$valueDecuong->id_decuong}") . "'>";
                    $output .= "<img src='" . url('./public/Images/icons/edit.png') . "' >";
                    $output .= '</a>';
                    $output .= '</td>';

                    $output .= '<td class="list-icon">';
                    $output .= "<a href='" . url("admincp/decuong/delete-de-cuong/{$valueDecuong->id_decuong}") . "'>";
                    $output .= "<img src='" . url('./public/Images/icons/delete.png') . "' >";
                    $output .= '</a>';
                    $output .= '</td>';

                    $output .= '</tr>';
                } else {
                    if ($valueDecuong->khoaphutrach == $idKhoa) {
                        $output .= '<tr>';
                        $output .= '<td>' . $stt++ . '</td>';
                        $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
                        $output .= '<td>' . $valueDecuong->hodem;
                        $output .= $valueDecuong->ten . '</td>';

                        if (0 == $valueDecuong->has_dghp) {
                            $output .= '<td>';
                            $output .= "<a href='" . url("admincp/decuong/danh-gia-hoc-phan/{$valueDecuong->id_decuong}") . "' class='add-dsdc'>Thêm đánh giá học phần</a>";
                            $output .= '</td>';
                        } else {
                            $output .= '<td>';
                            $output .= "<a href='" . url("admincp/decuong/edit-danh-gia-hoc-phan/{$valueDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa đánh giá học phần</a>";
                            $output .= '</td>';
                        }

                        if (0 == $valueDecuong->has_khgd) {
                            $output .= '<td>';
                            $output .= "<a href='" . url("admincp/decuong/ke-hoach-giang-day/{$valueDecuong->id_decuong}") . "' class='add-dsdc'>Thêm Kế hoạch giảng dạy và học</a>";
                            $output .= '</td>';
                        } else {
                            $output .= '<td>';
                            $output .= "<a href='" . url("admincp/decuong/ke-hoach-giang-day/{$valueDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa Kế hoạch giảng dạy và học</a>";
                            $output .= '</td>';
                        }

                        $output .= '<td class="list-icon l-icon-views">';
                        $output .= "<a href='" . url("admincp/decuong/xem-de-cuong/{$valueDecuong->id_decuong}") . "' >";
                        $output .= "<img src='" . url('./public/Images/icons/views.png') . "' >";
                        $output .= '</a>';
                        $output .= '</td>';

                        $output .= '<td class="list-icon">';
                        $output .= "<a href='" . url("admincp/decuong/edit-de-cuong/{$valueDecuong->id_decuong}") . "'>";
                        $output .= "<img src='" . url('./public/Images/icons/edit.png') . "' >";
                        $output .= '</a>';
                        $output .= '</td>';

                        $output .= '<td class="list-icon">';
                        $output .= "<a href='" . url("admincp/decuong/delete-de-cuong/{$valueDecuong->id_decuong}") . "'>";
                        $output .= "<img src='" . url('./public/Images/icons/delete.png') . "' >";
                        $output .= '</a>';
                        $output .= '</td>';

                        $output .= '</tr>';
                    }
                }
            }

            echo $output;
        }
    }

    public function timkiemdecuongthemmoi()
    {
        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $namhoc = (string)FacadeRequest::input('namhoc');

            $allDecuong = $this->handler->searchDecuongThemMoi($query, $namhoc);

            $output = '';
            $stt = 1;

            foreach ($allDecuong as $valueDecuong) {
                $output .= '<tr>';
                $output .= '<td>' . $stt++ . '</td>';
                $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
                $output .= '<td>' . $valueDecuong->hodem;
                $output .= ' ' . $valueDecuong->ten . '</td>';
                $output .= '<td>' . $valueDecuong->tenKhoa . '</td>';
                $output .= '<td>' . $valueDecuong->tennamhoc . '</td>';

                $output .= '<td>';
                $output .= "<a href='" . url("admincp/decuong/chinh-sua-them-moi-de-cuong/{$valueDecuong->id_decuong}/{$valueDecuong->id_decuong}") . "' style='color:#f64e60;' >";
                $output .= 'Chỉnh sửa và nhân bản';
                $output .= '</a>';
                $output .= '</td>';

                $output .= '</tr>';
            }

            echo $output;
        }
    }

    public function sua_chuan_dau_ra_chung()
    {
        if (FacadeRequest::ajax()) {
            $idCdrChung = (string)FacadeRequest::input('id_cdr_chung');
            $noidung = (string)FacadeRequest::input('noidung');

            $this->handler->updateChuandaurachung($idCdrChung, $noidung);

            echo 'Successfull';
        }
    }

    public function xoa_chuan_dau_ra_chung()
    {
        if (FacadeRequest::ajax()) {
            $idCdrChung = (string)FacadeRequest::input('id_cdr_chung');

            $this->handler->deleteChuandaurachung($idCdrChung);

            echo 'Successfull';
        }
    }

    public function them_chuan_dau_ra_chung()
    {
        if (FacadeRequest::ajax()) {
            $idNganh = (string)FacadeRequest::input('id_nganh');
            $noidung = (string)FacadeRequest::input('noidung');

            $this->handler->createChuandaurachung($idNganh, $noidung);

            echo 'Successfull';
        }
    }

    public function up_khgd()
    {
        if (FacadeRequest::ajax()) {
            $idKhgd = (string)FacadeRequest::input('id_khgd');
            $idHocphanKhgd = (string)FacadeRequest::input('id_hocphan_khgd');
            $thuochocphanKhgd = (string)FacadeRequest::input('thuochocphan_khgd');
            $khungchuongtrinhKhgd = (string)FacadeRequest::input('khungchuongtrinh_khgd');

            $this->handler->swapKhgd($idKhgd, $idHocphanKhgd, $thuochocphanKhgd, $khungchuongtrinhKhgd, -1);

            echo 'Successfull';
        }
    }

    public function down_khgd()
    {
        if (FacadeRequest::ajax()) {
            $idKhgd = (string)FacadeRequest::input('id_khgd');
            $idHocphanKhgd = (string)FacadeRequest::input('id_hocphan_khgd');
            $thuochocphanKhgd = (string)FacadeRequest::input('thuochocphan_khgd');
            $khungchuongtrinhKhgd = (string)FacadeRequest::input('khungchuongtrinh_khgd');

            $this->handler->swapKhgd($idKhgd, $idHocphanKhgd, $thuochocphanKhgd, $khungchuongtrinhKhgd, +1);

            echo 'Successfull';
        }
    }

    public function decuong_khungchuongtrinh()
    {
        if (FacadeRequest::ajax()) {
            $idDecuong = (string)FacadeRequest::input('id_decuong');
            $allDecuong = $this->handler->getDecuongChiTietAjax($idDecuong);

            $output = '';
            $output .= '<table class="table-danh-sach">';
            $output .= '<thead>';
            $output .= '<tr>';
            $output .= '<td>#</td>';
            $output .= '<td>Tên đề cương</td>';
            $output .= '<td>Giảng viên phụ trách</td>';
            $output .= '<td></td>';
            $output .= '<td></td>';
            $output .= '<td>Xem</td>';
            $output .= '<td>Sửa</td>';
            $output .= '<td>Xoá</td>';
            $output .= '</tr>';
            $output .= '</thead>';
            $output .= '<tbody >';
            $output .= '<tr>';
            $output .= '<td>1</td>';
            $output .= '<td>' . $allDecuong->tenhocphan . '</td>';
            $output .= '<td>' . $allDecuong->hodem . ' ' . $allDecuong->ten . '</td>';

            if (0 == $allDecuong->has_dghp) {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/decuong/danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='add-dsdc' >";
                $output .= 'Thêm đánh giá học phần';
                $output .= '</a>';
                $output .= '</td>';
            } else {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/decuong/edit-danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='edit-dsdc' >";
                $output .= 'Sửa đánh giá học phần';
                $output .= '</a>';
                $output .= '</td>';
            }

            if (0 == $allDecuong->has_khgd) {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/decuong/ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='add-dsdc' >";
                $output .= 'Thêm Kế hoạch giảng dạy và học';
                $output .= '</a>';
                $output .= '</td>';
            } else {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/decuong/edit-ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='edit-dsdc' >";
                $output .= 'Sửa Kế hoạch giảng dạy và học';
                $output .= '</a>';
                $output .= '</td>';
            }

            $output .= '<td class="list-icon l-icon-views">';
            $output .= "<a href='" . url("admincp/decuong/xem-de-cuong/{$allDecuong->id_decuong}") . "' target='_blank' >";
            $output .= "<img src='" . url('./public/Images/icons/views.png') . "' >";
            $output .= '</a>';
            $output .= '</td>';

            $output .= '<td class="list-icon">';
            $output .= "<a href='" . url("admincp/decuong/edit-de-cuong/{$allDecuong->id_decuong}") . "'>";
            $output .= "<img src='" . url('./public/Images/icons/edit.png') . "' >";
            $output .= '</a>';
            $output .= '</td>';

            $output .= '<td class="list-icon">';
            $output .= "<a href='" . url("admincp/decuong/delete-de-cuong/{$allDecuong->id_decuong}") . "'>";
            $output .= "<img src='" . url('./public/Images/icons/delete.png') . "' >";
            $output .= '</a>';
            $output .= '</td>';

            $output .= '</tr>';
            $output .= '</tbody>';
            $output .= '</table>';

            echo $output;
        }
    }

    public function nhanban_decuong_khungchuongtrinh()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $idHocphan = (string)FacadeRequest::input('id_hocphan');
            $idKhung = (string)FacadeRequest::input('id_khung');

            $decuong = $this->handler->getDecuongListForClone($idHocphan, $idKhung);

            $output = '';
            $output .= '<p style="text-align:center;">';
            $output .= "<a href='" . url("admincp/decuong/them-moi-de-cuong/{$idHocphan}/{$idKhung}") . "' style='color:#f64e60;' >";
            $output .= 'Thêm mới đề cương ';
            $output .= '</a>';
            $output .= 'hoặc chọn đề cương để nhân bản</p>';

            if ($decuong->count()) {
                $output .= '<table class="table-danh-sach dsdc-them">';
                $output .= '<thead>';
                $output .= '<tr>';
                $output .= '<td>#</td>';
                $output .= '<td>Mã học phần</td>';
                $output .= '<td>Tên học phần</td>';
                $output .= '<td>Giảng viên phụ trách</td>';
                $output .= '<td>Khoa</td>';
                $output .= '<td>Khung chương trình</td>';
                $output .= '<td></td>';
                $output .= '</tr>';
                $output .= '</thead>;';
                $output .= '<tbody>';

                $sttDsdc = 1;

                foreach ($decuong as $valueDecuong) {
                    $output .= '<tr>';
                    $output .= '<td>' . $sttDsdc++ . '</td>';
                    $output .= '<td>' . $valueDecuong->mahocphan . '</td>';
                    $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
                    $output .= '<td>' . $valueDecuong->hodem . ' ' . $valueDecuong->ten . '</td>';
                    $output .= '<td>' . $valueDecuong->tenKhoa . '</td>';
                    $output .= '<td>' . $valueDecuong->tenkhungchuongtrinh . '</td>';
                    $output .= '<td>';
                    $output .= "<a href='" . url("admincp/decuong/chinh-sua-them-moi-de-cuong/{$valueDecuong->id_decuong}/{$idKhung}") . "' style='color:#f64e60;' >";
                    $output .= 'Chỉnh sửa và nhân bản';
                    $output .= '</a>';
                    $output .= '</td>';
                    $output .= '</tr>';
                }

                $output .= '</tbody>';
                $output .= '</table>';
            }

            echo $output;
        }
    }

    public function get_hocphan_kcthp()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $data = $this->handler->searchHocPhan($query);

            $output = '<ul>';

            foreach ($data as $row) {
                $output .= '<li data-value="' . $row->id . '">' . $row->tenhocphan . '</li>';
            }

            $output .= '</ul>';
            echo $output;
        }
    }

    public function up_kct_hp()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $idKctHp = (string)FacadeRequest::input('id_kct_hp');
            $idKhung = (string)FacadeRequest::input('id_khung');

            $this->handler->swapKctHp($idKctHp, $idKhung, -1);

            echo 'Successfull';
        }
    }

    public function down_kct_hp()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $idKctHp = (string)FacadeRequest::input('id_kct_hp');
            $idKhung = (string)FacadeRequest::input('id_khung');

            $this->handler->swapKctHp($idKctHp, $idKhung, +1);

            echo 'Successfull';
        }
    }

    public function timkiem_hocphan_khungchuongtrinh()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (FacadeRequest::ajax()) {
            $query = (string)FacadeRequest::input('query');
            $kct = (string)FacadeRequest::input('kct');

            $allKctHocphan = $this->handler->searchHocPhanKCTDetailed($query, $kct);

            $output = '';

            foreach ($allKctHocphan as $valueAllKctHocphan) {
                $output .= '<tr>';
                $output .= '<td>' . $valueAllKctHocphan->stt . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->mahocphan . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->tenhocphan . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->ds_hptq . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->ds_hpht . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->ds_hpsh . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->tuchon . '</td>';
                $output .= '<td>' . $valueAllKctHocphan->stt . '</td>';

                if (isset($valueAllKctHocphan->has_decuong)) {
                    $output .= '<td style="text-align: center;">';
                    $output .= "<img src='" . url('./public/Images/icons/check-yes.png') . "' style='width:24px;height:24px;' >";
                    $output .= '</td>';
                    $output .= '<td style="color: #4169e1;cursor: pointer;" id="myBtn_1" data-value="' . $valueAllKctHocphan->id_decuong . '">Sửa đề cương</td>';
                } else {
                    $output .= '<td style="text-align: center;">';
                    $output .= "<img src='" . url('./public/Images/icons/check-no.png') . "' style='width:24px;height:24px;' >";
                    $output .= '</td>';
                    $output .= '<td style="color: #f64e60;cursor: pointer;" id="myBtn_2" data-value="' . $valueAllKctHocphan->id_hocphan . '" >Nhân bản đề cương</td>';
                }

                $output .= '</tr>';
            }

            echo $output;
        }
    }

    public function addclo()
    {
        if (FacadeRequest::ajax()) {
            $idHocphan = (string)FacadeRequest::input('id_hocphan');
            $idKhung = (string)FacadeRequest::input('id_khung');
            $noidungClo = (string)FacadeRequest::input('noidung_clo');

            $this->handler->addClo($idHocphan, $idKhung, $noidungClo);

            echo 'Sucessfully';
        }
    }

    public function loadclo()
    {
        if (FacadeRequest::ajax()) {
            $idHocphan = (string)FacadeRequest::input('id_hocphan');
            $idKhung = (string)FacadeRequest::input('id_khung');

            $allClo = $this->handler->loadClo($idHocphan, $idKhung);

            $output = '';

            foreach ($allClo as $valueAllClo) {
                $output .= '<tr>';
                $output .= '<td class="align-middle">' . $valueAllClo->stt . '</td>';
                $output .= '<td class="align-middle">';
                $output .= '<textarea name="" id="noidung_clo" cols="70" rows="2" placeholder="Nhập chuẩn đầu ra học phần">' . $valueAllClo->noi_dung . '</textarea>';
                $output .= '</td>';
                $output .= '<td class="align-middle">';
                $output .= '<p id="edit-clo" data-value="' . $valueAllClo->id . '" >Sửa</p>';
                $output .= '<p id="delete-clo" data-value="' . $valueAllClo->id . '" >Xóa</p>';
                $output .= '</td>';
                $output .= '</tr>';
            }

            echo $output;
        }
    }

    public function editclo()
    {
        if (FacadeRequest::ajax()) {
            $idHocphan = (string)FacadeRequest::input('id_hocphan');
            $idKhung = (string)FacadeRequest::input('id_khung');
            $noidungClo = (string)FacadeRequest::input('noidung_clo');
            $idClo = (string)FacadeRequest::input('id_clo');

            $this->handler->editClo($idHocphan, $idKhung, $idClo, $noidungClo);

            echo 'Sucessfully';
        }
    }

    public function deleteclo()
    {
        if (FacadeRequest::ajax()) {
            $idClo = (string)FacadeRequest::input('id_clo');

            $this->handler->deleteClo($idClo);

            echo 'Sucessfully';
        }
    }

    public function add_moilienhecloplo()
    {
        if (FacadeRequest::ajax()) {
            $data = [
                'id_chuandaura_chung' => (string)FacadeRequest::input('id_chuandaura_chung'),
                'id_chuandaura' => (string)FacadeRequest::input('id_chuandaura'),
                'mucdo' => (string)FacadeRequest::input('mucdo'),
                'id_hocphan' => (string)FacadeRequest::input('id_hocphan'),
                'id_khung' => (string)FacadeRequest::input('id_khung'),
            ];

            $this->handler->addMoilienhecloplo($data);

            echo 'Successfull';
        }
    }

    public function edit_moilienhecloplo_cdr()
    {
        if (FacadeRequest::ajax()) {
            $idMoilienhe = (string)FacadeRequest::input('id_moilienhe');
            $idChuandaura = (string)FacadeRequest::input('id_chuandaura');

            $this->handler->editMoilienhecloplo_cdr($idMoilienhe, $idChuandaura);

            echo 'Successfull';
        }
    }

    public function edit_moilienhecloplo_mucdo()
    {
        if (FacadeRequest::ajax()) {
            $idMoilienhe = (string)FacadeRequest::input('id_moilienhe');
            $mucdo = (string)FacadeRequest::input('mucdo');

            $this->handler->editMoilienhecloplo_mucdo($idMoilienhe, $mucdo);

            echo 'Successfull';
        }
    }

    public function delete_moilienhecloplo()
    {
        if (FacadeRequest::ajax()) {
            $idMoilienhe = (string)FacadeRequest::input('id_moilienhe');

            $this->handler->deleteMoilienhecloplo($idMoilienhe);

            echo 'Successfull';
        }
    }
}
