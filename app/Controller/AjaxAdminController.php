<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;

class AjaxAdminController extends AbstractAdminController
{
    public function get_ajax_create_roomtest_admincp()
    {
        $idlop = request()->input('idlop');
        $loaibangdiem = request()->input('loaibangdiem');
        $toidamoilop = request()->input('toidamoilop');

        if (0 == $toidamoilop) {
            exit();
        }
        $htmlLhp = '';

        $handler = app(\App\Handler\Admin\AjaxHandler::class);
        $lophp = $handler->getLophocphanData($idlop);
        $nhHienhanh = $handler->getNamhocData($lophp['namhoc'], $lophp['hocky']);

        $ab = $handler->getEligibleStudents(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $idlop);

        $soluong = count($ab);

        if (0 == $soluong % $toidamoilop) {
            $solop = (int)($soluong / $toidamoilop);
        } else {
            $solop = (int)($soluong / $toidamoilop) + 1;
        }
        $soluongsv = 0;
        $tam = 0;
        $htmlLhp = '
        	<div class="x_panel">
		        <div class="x_title">
		            <h2>In danh sách thi</h2>

		            <div class="clearfix"></div>
		        </div>
		        <div class="x_content">
        			<form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="' . route('ad.bangDiemgiuaky', $idlop) . '" method="POST"  enctype="multipart/form-data">
	            	<input type="hidden" name="_token" value="' . csrf_token() . '">
	            	<input type="hidden" name="loaibangdiem" value="' . $loaibangdiem . '">
	            	<input type="hidden" name="solop" value="' . $solop . '">
	            	';
        $stt = 0;

        for ($i = 1; $i <= $solop; $i++) {
            if (1 == $i && 1 == $solop) {
                $soluongsv = $toidamoilop;
            }

            if (1 == $i && $solop > 1) {
                $soluongsv = $toidamoilop;
            }

            if (2 == $i && 2 == $solop) {
                $soluongsv = $soluong % $toidamoilop;
            }

            $stt++;

            $phongs = $handler->getAllRooms();
            $phong = '';

            foreach ($phongs as $p) {
                if ('A' == $p->tenphong[0] || 'B' == $p->tenphong[0]) {
                    $p->tenphong = 'V.' . $p->tenphong;
                }
                $phong .= '<option>' . $p->tenphong . '</option>';
            }

            $htmlLhp .= '
        	<div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ngaythi"><h3>Xuất thi ' . $stt . '</h3>
                </label>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giothi">Lớp thi <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <input type="text" id="lop-thi" name="lopthi[]" required="required" value="' . $lophp['tenlop'] . '_' . $stt . '" class="form-control col-md-7 col-xs-12">
                </div>
            </div>

        	<div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ngaythi">Ngày thi<span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <input type="text" id="ngay-thi" name="ngaythi[]"  class="ngaythi form-control col-md-7 col-xs-12">
                </div>
            </div>
        
            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giothi">Giờ thi <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">               	
	                <select class="giothi form-control" id="giothi" name="giothi[]">
	                    <option></option>
                        <option>7h30</option>
	                    <option>8h00</option>
                        <option>8h30</option>
                        <option>9h00</option>
	                    <option>9h30</option>
                        <option>10h00</option>
                        <option>10h30</option>
                        <option>13h30</option>
	                    <option>14h00</option>
                        <option>14h30</option>
                        <option>15h00</option>
	                    <option>15h30</option>
	                </select>                            
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="phongthi">Phòng thi <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                	<select class="phongthi form-control" id="phongthi" name="phongthi[]">
	                    <option></option>
	                    ' . $phong . '
	                </select>    
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="soluongsv">Số lượng SV <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <input type="text" id="so-luong-sv" name="soluongsv[]" required="required" value="' . $soluongsv . '" class="form-control col-md-7 col-xs-12">                  
                    <input type="hidden" name="lichthi_id[]" value="" class="lichthi_id form-control col-md-7 col-xs-12">                  
                </div>
            </div>
            <div class="ln_solid"></div>
            ';
        }

        $htmlLhp .= '        	
	                <div class="form-group">
	                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
	                        <button type="submit" class="btn btn-success">Xuất danh sách</button>
	                    </div>
	                </div>
	        	</form>
	        </div>
	    </div>';

        return $htmlLhp;
    }
}
