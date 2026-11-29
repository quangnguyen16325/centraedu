<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\DTO\Admin\Survey\MauKhaoSatDTO;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * MauKhaoSatHandler - Handles survey template (mẫu khảo sát) operations
 */
class MauKhaoSatHandler extends BaseHandler
{
    /**
     * Get all active survey templates
     */
    public function getDSMau()
    {
        return DB::table('khaosat_mau')->where('trangthai', 1)->get();
    }

    /**
     * Get all question types
     */
    public function getDSLoai()
    {
        return DB::table('khaosat_loai')->get();
    }

    /**
     * Create a new survey template with questions (transactional)
     */
    public function createKhaoSat(MauKhaoSatDTO $dto): bool
    {
        DB::beginTransaction();

        $thongtin = [
            'tenmau' => $dto->tenmau,
            'mota' => $dto->mota,
            'slug' => $dto->slug,
            'trangthai' => 1,
            'created_at' => Carbon::now(),
        ];
        $mauId = DB::table('khaosat_mau')->insertGetId($thongtin);

        if (!$mauId) {
            DB::rollBack();

            return false;
        }

        $arrayCauhoi = [];

        if (!empty($dto->noidungcauhoi)) {
            foreach ($dto->noidungcauhoi as $key => $cauhoi) {
                $arrayCauhoi[] = [
                    'cauhoi' => $cauhoi,
                    'loai' => $dto->loai[$key],
                    'mau_id' => $mauId,
                    'trangthai' => 1,
                    'created_at' => Carbon::now(),
                ];
            }
        }

        if (!empty($arrayCauhoi)) {
            $insert = DB::table('khaosat_cauhoi')->insert($arrayCauhoi);

            if (!$insert) {
                DB::rollBack();

                return false;
            }
        }

        DB::commit();

        return true;
    }

    /**
     * Get survey template for editing
     */
    public function getKhaoSatForEdit(int $id): array
    {
        $mau = DB::table('khaosat_mau')->where('id', $id)->first();

        if (!$mau) {
            return [];
        }
        $ds_cauhoi = DB::table('khaosat_cauhoi')->where('mau_id', $id)->where('trangthai', '=', 1)->get();
        $ds_loai = DB::table('khaosat_loai')->get();

        return compact('mau', 'ds_cauhoi', 'ds_loai');
    }

    /**
     * Update survey template with questions (transactional)
     */
    public function updateKhaoSat(int $id, MauKhaoSatDTO $dto): bool
    {
        // Delete questions if requested
        if (!empty($dto->delete_key)) {
            $deleteIds = explode(',', $dto->delete_key);
            DB::table('khaosat_cauhoi')->whereIn('id', $deleteIds)->update(['trangthai' => 2, 'updated_at' => Carbon::now()]);
        }

        DB::beginTransaction();

        // Update template
        $thongtin = [
            'tenmau' => $dto->tenmau,
            'mota' => $dto->mota,
            'slug' => $dto->slug,
            'updated_at' => Carbon::now(),
        ];
        $updateMau = DB::table('khaosat_mau')->where('id', $id)->update($thongtin);

        // Update existing questions
        $updateCauhoi = 0;

        if (!empty($dto->noidungcauhoi)) {
            foreach ($dto->noidungcauhoi as $key => $cauhoi) {
                $update = DB::table('khaosat_cauhoi')->where('id', $dto->cauhoi_id[$key])->update([
                    'cauhoi' => $cauhoi,
                    'loai' => $dto->loai[$key],
                    'mau_id' => $id,
                    'updated_at' => Carbon::now(),
                ]);

                if ($update) {
                    $updateCauhoi = 1;
                }
            }
        }

        // Add new questions
        $insertCauhoi = null;

        if (!empty($dto->noidungcauhoi_add)) {
            $arrayAdd = [];

            foreach ($dto->noidungcauhoi_add as $key => $cauhoi) {
                $arrayAdd[] = [
                    'cauhoi' => $cauhoi,
                    'loai' => $dto->loai_add[$key],
                    'mau_id' => $id,
                    'trangthai' => 1,
                    'created_at' => Carbon::now(),
                ];
            }
            $insertCauhoi = DB::table('khaosat_cauhoi')->insert($arrayAdd);

            if (!$insertCauhoi) {
                DB::rollBack();

                return false;
            }
        }

        DB::commit();

        return true;
    }

    /**
     * Soft delete a survey template
     */
    public function deleteKhaoSat(int $id): bool
    {
        return (bool)DB::table('khaosat_mau')->where('id', $id)->update(['trangthai' => 2]);
    }

    /**
     * Generate raw report (table output) for a survey
     */
    public function generateRawReport(int $id): string
    {
        $cauhoi = DB::select('SELECT * FROM khaosat_cauhoi WHERE mau_id = ?', [$id]);
        $cautraloi = DB::table('khaosat_traloi')->where('mau_id', $id)->get();

        $html = '<table border=1>';
        $html .= "<tr style='font-weight:bold;'>";
        $html .= '<td>STT</td><td>Thời gian trả lời</td><td>Masv</td>';

        foreach ($cauhoi as $ch) {
            if (8 == $ch->loai) {
                $cacdapan = DB::select('SELECT * FROM khaosat_mautraloi WHERE mau_id = ?', [$ch->id]);

                foreach ($cacdapan as $da) {
                    $html .= "<td style='vertical-align:top'>" . $ch->cauhoi . ' [<i>' . $da->dapan . '</i>]</td>';
                }
                $html .= "<td style='background: black'></td>";
            } else {
                $html .= "<td style='vertical-align:top'>" . $ch->cauhoi . '</td>';
                $html .= "<td style='background: black'></td>";
            }
        }

        $i = 0;

        foreach ($cautraloi as $ctl) {
            $html .= '<tr>';
            $html .= '<td>' . ++$i . '</td>';
            $html .= '<td>' . $ctl->updated_at . '</td>';
            $html .= '<td>' . $ctl->masv . '</td>';

            $traloi = explode(',', $ctl->traloi);
            $tuluan = explode('][', $ctl->tuluan);
            $iiTraloi = 0;
            $iiTuluan = 0;

            foreach ($cauhoi as $ch) {
                if (8 == $ch->loai) {
                    $cacdapan = DB::select('SELECT * FROM khaosat_mautraloi WHERE mau_id = ?', [$ch->id]);

                    foreach ($cacdapan as $da) {
                        $giatri = '';

                        if (array_key_exists($iiTraloi, $traloi)) {
                            $giatri = $traloi[$iiTraloi];
                            $tam = DB::select('SELECT dapan FROM khaosat_mautraloi WHERE id = ?', [(int)$giatri]);

                            if (null != $tam) {
                                $giatri = $tam[0]->dapan;
                            }
                        }

                        if ($giatri == $da->dapan) {
                            $html .= "<td style='vertical-align:top'>" . $giatri . '</td>';
                        } else {
                            $html .= '<td></td>';
                        }
                    }
                    $iiTraloi++;
                    $html .= "<td style='background: black'></td>";
                } elseif (3 == $ch->loai) {
                    $html .= "<td style='vertical-align:top'></td>";
                    $html .= "<td style='background: black'></td>";
                } else {
                    $giatri = array_key_exists($iiTuluan, $tuluan) ? $tuluan[$iiTuluan] : '';
                    $html .= "<td style='vertical-align:top'>" . $giatri . '</td>';
                    $html .= "<td style='background: black'></td>";
                    $iiTuluan++;
                }
            }
            $html .= '</tr>';
        }
        $html .= '</table>';

        return $html;
    }

    /**
     * Generate statistics report data for a survey
     */
    public function generateReportData(int $id): array
    {
        $sinhvien = DB::table('table_sinhvien')->where('trangthai', 0)->count();
        $mau = DB::table('khaosat_mau')->where('id', $id)->first();

        if (!$mau) {
            return [];
        }
        $cauhoi = DB::table('khaosat_cauhoi')->where('mau_id', $id)->where('trangthai', '=', 1)->get();
        $cauhoiThongke = clone $cauhoi;
        $phieutraloi = DB::table('khaosat_traloi')->where('mau_id', $id)->get();

        // Pre-load all mautraloi for loai==8 questions to avoid N+1
        $loai8Ids = $cauhoiThongke->where('loai', 8)->pluck('id')->toArray();
        $allMautraloi = !empty($loai8Ids)
            ? DB::table('khaosat_mautraloi')->whereIn('mau_id', $loai8Ids)->get()->groupBy('mau_id')
            : collect();

        // Initialize answer structure
        foreach ($cauhoiThongke as $key => $value) {
            if (4 == $value->loai) {
                $value->traloi = ['1' => 0, '2' => 0, '3' => 0, '4' => 0, '5' => 0];
            } elseif (8 == $value->loai) {
                $dapanRaw = $allMautraloi->get($value->id, collect());

                foreach ($dapanRaw as $valueDapan) {
                    $value->traloi[$valueDapan->id] = 0;
                }
            } elseif (2 == $value->loai) {
                $value->traloi = [];
            }
        }

        // Process responses
        foreach ($phieutraloi as $phieu) {
            $cauhoiCanhan = $cauhoi;
            $tracnghiem = explode(',', $phieu->traloi);
            $tuluan = explode('][', $phieu->tuluan);

            foreach ($cauhoiCanhan as $key => $value) {
                if (4 == $value->loai || 8 == $value->loai) {
                    $value->traloi = array_shift($tracnghiem);
                } elseif (2 == $value->loai) {
                    $value->traloi = array_shift($tuluan);
                } else {
                    unset($cauhoiCanhan[$key]);
                }
            }

            foreach ($cauhoiCanhan as $key => $value) {
                try {
                    if (is_numeric($key)) {
                        if (4 == $value->loai) {
                            $cauhoiThongke[$key]->traloi[$value->traloi] = $cauhoiThongke[$key]->traloi[$value->traloi] + 1;
                        } elseif (8 == $value->loai) {
                            if (array_key_exists($value->traloi, $cauhoiThongke[$key]->traloi)) {
                                $cauhoiThongke[$key]->traloi[$value->traloi]++;
                            }
                        } elseif (2 == $value->loai) {
                            array_push($cauhoiThongke[$key]->traloi, $value->traloi);
                        }
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        // Calculate section averages and percentages
        $section2Sum = 0;
        $section2Count = 0;
        $remember2Key = 0;

        foreach ($cauhoiThongke as $key2Section => $value) {
            if (1 == $value->loai) {
                $section2Sum = 0;
                $section2Count = 0;
                $remember2Key = $key2Section;
                $value->section_2_avg = 0;
                $value->avg = 0;
            }

            if (4 == $value->loai) {
                $total = array_sum($value->traloi);
                $value->label = ['Hoàn toàn không đồng ý', 'Không đồng ý', 'Phân vân', 'Đồng ý', 'Hoàn toàn không đồng ý'];
                $value->data = array_values($value->traloi);
                $sum = 0;

                foreach ($value->traloi as $key2 => $value2) {
                    $sum += (int)$key2 * $value2;
                }
                $avg = round(@($sum / array_sum($value->traloi)), 2);
                $section2Sum += (float)$avg;
                $value->avg = $avg;
                $section2Count++;
                $cauhoiThongke[$remember2Key]->avg = round(@($section2Sum / $section2Count), 2);
                $value->traloi_percent = [
                    '1' => ceil(@((int)$value->traloi['1'] / $total * 100)),
                    '2' => ceil(@((int)$value->traloi['2'] / $total * 100)),
                    '3' => ceil(@((int)$value->traloi['3'] / $total * 100)),
                    '4' => ceil(@((int)$value->traloi['4'] / $total * 100)),
                    '5' => ceil(@((int)$value->traloi['5'] / $total * 100)),
                ];
            }

            if (8 == $value->loai) {
                $dapanRaw = $allMautraloi->get($value->id, collect());
                $value->label = [];

                foreach ($dapanRaw as $valueDapan) {
                    $value->label[$valueDapan->id] = $valueDapan->dapan;
                }
                $total = array_sum($value->traloi);
                $value->data = array_values($value->traloi);
                $sum = 0;

                foreach ($value->traloi as $key2 => $value2) {
                    $sum += (int)$key2 * $value2;
                }
                $traloi = array_sum($value->traloi);
                $avg = (0 == $traloi) ? '' : round(@($sum / $traloi), 2);
                $section2Sum += (float)$avg;
                $value->avg = $avg;
                $section2Count++;
                $cauhoiThongke[$remember2Key]->avg = round(@($section2Sum / $section2Count), 2);

                foreach ($value->traloi as $key3 => $value3) {
                    $value->traloi_percent[$key3] = (0 == $total) ? 0 : ceil(@((int)$value->traloi[$key3] / $total * 100));
                }
            }
        }

        $tbKhaosat = 0;
        $tongKhaosat = 0;
        $soluongHanmuc = 0;

        foreach ($cauhoiThongke as $value) {
            if (1 == $value->loai) {
                $tongKhaosat += (float)$value->avg;
                $soluongHanmuc++;
                $tbKhaosat = round(@($tongKhaosat / $soluongHanmuc), 2);
            }
        }

        return [
            'cauhoi' => $cauhoiThongke,
            'mau' => $mau,
            'thamgia' => count($phieutraloi),
            'tongso' => $sinhvien,
            'tile' => $sinhvien > 0 ? round(count($phieutraloi) / $sinhvien * 100, 2) : 0,
            'tb_khaosat' => $tbKhaosat,
        ];
    }
}
