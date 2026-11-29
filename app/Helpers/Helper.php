<?php

// Code within app\Helpers\Helper.php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class Helper
{
    public static function convert_tuancon2($tuanhoc)
    {
        $tchange = '';
        $bb = explode('->', $tuanhoc);

        if (count($bb) > 1) {
            for ($ii = $bb[0]; $ii <= $bb[1]; $ii++) {
                $tchange .= $ii . ',';
            }
        }
        $tchange = substr($tchange, 0, -1);

        return $tchange;
    }

    public static function convert_tuancon($congatquangkhong, $tuanhoc)
    {
        if (count($congatquangkhong) <= 1) {
            for ($i = 0; $i < count($congatquangkhong); $i++) {
                $tchange = '';
                $bb = explode('->', trim($congatquangkhong[$i]));

                if (count($bb) > 1) {
                    for ($ii = $bb[0]; $ii <= $bb[1]; $ii++) {
                        $tchange .= $ii . ',';
                    }
                }
                $tchange = substr($tchange, 0, -1);

                if ('' != $tchange) {
                    $tuanhoc = str_replace($congatquangkhong[$i], $tchange, $tuanhoc);
                }
            }
        }

        return $tuanhoc;
    }

    public static function convert_tuan($tuanhoc)
    {
        $tuanhoc = str_replace('-', '->', $tuanhoc);
        $tuanhoc = str_replace('>>', '>', $tuanhoc);
        $tuanhoc = str_replace(';', ',', $tuanhoc);
        $tuanhoc = str_replace(', ', ',', $tuanhoc);
        $tuanhoc = str_replace(' ', '', $tuanhoc);

        $congatquangkhong = explode(',', $tuanhoc);

        if (is_numeric($tuanhoc)) {
        } elseif (false !== strpos($tuanhoc, ',') && false !== strpos($tuanhoc, '->')) {
            $tamtam = explode(',', $tuanhoc);
            $iz = 0;
            $tempt = '';

            foreach ($tamtam as $tam) {
                $iz++;

                if (false !== strpos($tam, '->')) {
                    if ('' != $tempt) {
                        $tempt .= ',';
                    }
                    $tempt .= Helper::convert_tuancon2($tam);
                } else {
                    $tempt .= ',' . $tam;
                }
                //echo $tempt."<br/>";
                //echo($tuanhoc)."<br/>";
            }
            $tuanhoc = $tempt;
        } else {
            $tuanhoc = Helper::convert_tuancon($congatquangkhong, $tuanhoc);
        }

        if (!empty($tuanhoc) && ',' == $tuanhoc[0]) {
            $tuanhoc = substr($tuanhoc, 1);
        }

        return $tuanhoc;
    }

    public static function check_trung_TKB($tkb, $item)
    {
        //KIEM TRA CAC MON SELECT

        //object tkb TKB cua minh
        //so sanh voi TKB dang co
        // kiemtratrung($tkb, $item)

        //$trung = false;
        //$trungchitiet = "";
        //$dadkroi = false;
        $objReturn = [];
        $objReturn[0] = false;
        $objReturn[1] = '';
        $objReturn[2] = false;

        foreach ($tkb as $t) {
            if ($t->id_hocphan == $item->id_hocphan) {
                $objReturn[2] = true;
                continue;
            }

            if ($t->id_hocphan . '_' . $t->tiet . '_' . $t->thu . '_' . $t->tuan == $item->id_hocphan . '_' . $item->tiet . '_' . $item->thu . '_' . $item->tuan) {
                $objReturn[2] = true;
                continue;
            }

            //NEU TRUNG THU
            if ($t->thu == $item->thu) {
                //NEU TRUNG TIET
                //@TIET 1-2
                if ('1->2' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';

                        break;
                    }
                }

                if ('1->3' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('1->4' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('2->3' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('2->4' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('2->5' == $t->tiet) {
                    if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('3->4' == $t->tiet) {
                    if ('1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('3->5' == $t->tiet) {
                    if ('1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('4->5' == $t->tiet) {
                    if ('1->4' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('6->7' == $t->tiet) {
                    if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('6->8' == $t->tiet) {
                    if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('6->9' == $t->tiet) {
                    if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('7->8' == $t->tiet) {
                    if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('7->9' == $t->tiet) {
                    if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('8->9' == $t->tiet) {
                    if ('6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('8->10' == $t->tiet) {
                    if ('6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }

                if ('9->10' == $t->tiet) {
                    if ('6->9' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                        $objReturn[0] = true;
                        $objReturn[1] = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        break;
                    }
                }
            }
        }

        return $objReturn;
    }

    public static function check_tiet_phong($trung, $tiet, $phong)
    {
        if ('1->2' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }
        }

        if ('1->3' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }
        }

        if ('1->4' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('2->3' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }
        }

        if ('2->4' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('2->5' == $tiet) {
            if (in_array('1->2-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->3-' . $phong, $trung)) {
                return true;
            }

            if (in_array('1->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('2->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('3->4' == $tiet) {
            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('3->5' == $tiet) {
            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('4->5' == $tiet) {
            if (in_array('3->4-' . $phong, $trung)) {
                return true;
            }

            if (in_array('3->5-' . $phong, $trung)) {
                return true;
            }

            if (in_array('4->5-' . $phong, $trung)) {
                return true;
            }
        }

        if ('6->7' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('6->8' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('6->9' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('7->8' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('7->9' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('9->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('7->10' == $tiet) {
            if (in_array('6->7-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('9->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('8->9' == $tiet) {
            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('8->10' == $tiet) {
            if (in_array('6->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->8-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('9->10-' . $phong, $trung)) {
                return true;
            }
        }

        if ('9->10' == $tiet) {
            if (in_array('6->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('7->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->9-' . $phong, $trung)) {
                return true;
            }

            if (in_array('8->10-' . $phong, $trung)) {
                return true;
            }

            if (in_array('9->10-' . $phong, $trung)) {
                return true;
            }
        }

        return false;
    }

    public static function check_tuan($t, $tuan)
    {
        $t = Helper::convert_tuan($t);
        $t = explode(',', $t);
        $tuan = Helper::convert_tuan($tuan);
        $tuan = explode(',', $tuan);

        foreach ($t as $tt) {
            foreach ($tuan as $tuantuan) {
                if ($tuantuan == $tt) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function check_thu_tiet($t, $item)
    {
        $trung = false;
        $trungchitiet = '';
        $break = false;
        //NEU TRUNG THU

        if ($t->thu == $item->thu) {
            //NEU TRUNG TIET
            //@TIET 1-2

            if ('1->2' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('1->3' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('1->4' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('2->3' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('2->4' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('2->5' == $t->tiet) {
                if ('1->2' == $item->tiet || '1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('3->4' == $t->tiet) {
                if ('1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('3->5' == $t->tiet) {
                if ('1->3' == $item->tiet || '1->4' == $item->tiet || '2->3' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('4->5' == $t->tiet) {
                if ('1->4' == $item->tiet || '2->4' == $item->tiet || '2->5' == $item->tiet || '3->4' == $item->tiet || '3->5' == $item->tiet || '4->5' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('6->7' == $t->tiet) {
                if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('6->8' == $t->tiet) {
                if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('6->9' == $t->tiet) {
                if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('7->8' == $t->tiet) {
                if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('7->9' == $t->tiet) {
                if ('6->7' == $item->tiet || '6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('8->9' == $t->tiet) {
                if ('6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('8->10' == $t->tiet) {
                if ('6->8' == $item->tiet || '6->9' == $item->tiet || '7->8' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }

            if ('9->10' == $t->tiet) {
                if ('6->9' == $item->tiet || '7->9' == $item->tiet || '7->10' == $item->tiet || '8->9' == $item->tiet || '8->10' == $item->tiet || '9->10' == $item->tiet) {
                    if (Helper::check_tuan($item->tuan, $t->tuan)) {
                        $trung = true;
                        $trungchitiet = '_' != $item->thu ? 'T.' . $item->thu . ' ' . ' ' . $item->tiet : '';
                        $break = true;
                    }
                }
            }
        }

        $objReturn = [];
        $objReturn[] = $trung;
        $objReturn[] = $trungchitiet;
        $objReturn[] = $break;

        return $objReturn;
    }

    public static function lockStudent($thoigiankhoa, $except, $trangthai, $masv)
    {
        if (time() > $thoigiankhoa) {
            $khoa = substr($masv, 0, 2);

            if ('1' == $trangthai || '2' == $trangthai) {
                $khoa = substr($masv, 0, 2);

                if ($khoa != $except) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function utf8convert($str)
    {
        if (!$str) {
            return false;
        }
        $utf8 = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ|Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'd' => 'đ|Đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ|É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'i' => 'í|ì|ỉ|ĩ|ị|Í|Ì|Ỉ|Ĩ|Ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ|Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự|Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ|Ý|Ỳ|Ỷ|Ỹ|Ỵ',
            '' => ' ',
        ];

        foreach ($utf8 as $ascii => $uni) {
            $str = preg_replace("/($uni)/i", $ascii, $str);
        }

        return $str;
    }

    public static function searchable($string)
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', Helper::utf8convert($string)));
    }

    public static function storable($string)
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9.]/', '_', Helper::utf8convert($string)));
    }

    public static function vnDate($date)
    {
        return \Carbon\Carbon::make($date)->format('d/m/Y');
    }

    public static function khaosat($option, $masv)
    {
        if (null != $option) {
            $khaosat = DB::select('SELECT id, traloi FROM khaosat_traloi WHERE mau_id = ? AND masv = ? AND namhoc = ?', [$option->value1, $masv, $option->value2]);

            if (0 == count($khaosat)) {
                $noidung = $option->value3;
                session()->put('flash_message', $noidung);
            //header("Location: ".$option[0]->value4);
                //die();
                //return redirect()->to("/".$option[0]->value4);
            } else {
                if ('' == $khaosat[0]->traloi) {
                    $noidung = $option->value5;
                    session()->put('flash_message', $noidung);
                    //header("Location: ".$option[0]->value4);
                    //return redirect()->to("/".$option[0]->value4);
                    //die();
                }
            }
        }
    }

    public static function getSinhVienData($email)
    {
        $sinhvien = DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->leftJoin('table_nganh as table_nganh_nested', 'table_nganh.id_chuyennganh', '=', 'table_nganh_nested.id')
            ->where('table_sinhvien.email', $email)
            ->first([
                //Sinhvien
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_sinhvien.gioitinh',
                'table_sinhvien.email',
                //Chi tiet sinh vien
                'table_sinhvien_chitiet.dantoc',
                'table_sinhvien_chitiet.noisinh',
                'table_sinhvien_chitiet.tongiao',
                'table_sinhvien_chitiet.tinh_thanh',
                'table_sinhvien_chitiet.quan_huyen',
                'table_sinhvien_chitiet.xa_phuong',
                'table_sinhvien_chitiet.thon_to',
                'table_sinhvien_chitiet.dia_chi_lien_lac',
                'table_sinhvien_chitiet.email_khac',
                'table_sinhvien_chitiet.cmnd',
                'table_sinhvien_chitiet.ngaycap',
                'table_sinhvien_chitiet.noicap',
                'table_sinhvien_chitiet.cccd',
                'table_sinhvien_chitiet.cccd_ngaycap',
                'table_sinhvien_chitiet.cccd_noicap',
                //Thong tin cha
                'table_sinhvien_chitiet.hotencha',
                'table_sinhvien_chitiet.namsinhcha',
                'table_sinhvien_chitiet.dantoc_cha',
                'table_sinhvien_chitiet.cmnd_cha',
                'table_sinhvien_chitiet.nghenghiep_cha',
                'table_sinhvien_chitiet.diachi_cha',
                'table_sinhvien_chitiet.email_cha',
                'table_sinhvien_chitiet.sdt_cha',
                //Thong tin me
                'table_sinhvien_chitiet.hotenme',
                'table_sinhvien_chitiet.namsinhme',
                'table_sinhvien_chitiet.dantoc_me',
                'table_sinhvien_chitiet.cmnd_me',
                'table_sinhvien_chitiet.nghenghiep_me',
                'table_sinhvien_chitiet.diachi_me',
                'table_sinhvien_chitiet.email_me',
                'table_sinhvien_chitiet.sdt_me',
                //Gia dinh
                'table_sinhvien_chitiet.thanhphangiadinh',
                //Lien he
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien_chitiet.avatar',
                'table_sinhvien_chitiet.facebook',
                'table_sinhvien_chitiet.zalo',
                'table_sinhvien_chitiet.ma_bhyt',
                'table_sinhvien_chitiet.sotaikhoan',
                'table_sinhvien_chitiet.nganhang',
                'table_sinhvien_chitiet.doanthe',
                'table_sinhvien_chitiet.ngayketnap',
                //Lop SH
                'table_lopsh.tenlop',
                'table_lopsh.khoaK',
                // Nganh
                'table_nganh.tennganh as tenchuyennganh',
                'table_nganh_nested.tennganh as tennganh',
            ]);

        return $sinhvien;
    }

    public static function getTruongTinh($key, $data)
    {
        $data = (object)$data;

        switch ($key) {
            case 'masv':
                return $data->masv;
            case 'hoten':
                return $data->hodem . ' ' . $data->ten;
            case 'hodem':
                return $data->hodem;
            case 'ten':
                return $data->ten;
            case 'ngaysinh':
                return $data->ngaysinh ? \Carbon\Carbon::parse($data->ngaysinh)->format('d/m/Y') : '';
            case 'gioitinh':
                return $data->gioitinh ? 'Nữ' : 'Nam';
            case 'email':
                return $data->email;
            case 'dantoc':
                return $data->dantoc;
            case 'noisinh':
                return $data->noisinh;
            case 'tongiao':
                if (0 == $data->tongiao) {
                    return 'Không';
                }

                return $data->tongiao;
            case 'tinh_thanh':
                return $data->tinh_thanh;
            case 'quan_huyen':
                return $data->quan_huyen;
            case 'xa_phuong':
                return $data->xa_phuong;
            case 'thon_to':
                return $data->thon_to;
            case 'dia_chi_lien_lac':
                return $data->dia_chi_lien_lac;
            case 'email_khac':
                return $data->email_khac;
            case 'cmnd':
                return $data->cmnd;
            case 'ngaycap':
                return $data->ngaycap;
            case 'noicap':
                return $data->noicap;
            case 'hotencha':
                return $data->hotencha;
            case 'namsinhcha':
                return $data->namsinhcha;
            case 'dantoc_cha':
                return $data->dantoc_cha;
            case 'cmnd_cha':
                return $data->cmnd_cha;
            case 'nghenghiep_cha':
                return $data->nghenghiep_cha;
            case 'diachi_cha':
                return $data->diachi_cha;
            case 'email_cha':
                return $data->email_cha;
            case 'sdt_cha':
                return $data->sdt_cha;
            case 'hotenme':
                return $data->hotenme;
            case 'namsinhme':
                return $data->namsinhme;
            case 'dantoc_me':
                return $data->dantoc_me;
            case 'cmnd_me':
                return $data->cmnd_me;
            case 'nghenghiep_me':
                return $data->nghenghiep_me;
            case 'diachi_me':
                return $data->diachi_me;
            case 'email_me':
                return $data->email_me;
            case 'sdt_me':
                return $data->sdt_me;
            case 'thanhphangiadinh':
                return $data->thanhphangiadinh;
            case 'dienthoai':
                return $data->dienthoai;
            case 'dienthoaigiadinh':
                return $data->dienthoaigiadinh;
            case 'facebook':
                return $data->facebook;
            case 'zalo':
                return $data->zalo;
            case 'ma_bhyt':
                return $data->ma_bhyt;
            case 'doanthe':
                switch ($data->doanthe) {
                    case 0:
                        return 'Không';
                    case 1:
                        return 'Đoàn viên';
                    case 2:
                        return 'Đảng viên';
                }
                // no break
            case 'ngayketnap':
                return $data->ngayketnap ? \Carbon\Carbon::parse($data->ngayketnap)->format('d/m/Y') : '';
            case 'tenlop':
                return $data->tenlop;
            case 'khoa':
                return 'Chưa có dữ liệu';
            case 'khoaK':
                return $data->khoaK;
            case 'tennganh':
                if ($data->tennganh && $data->tenchuyennganh) {
                    return $data->tennganh;
                } else {
                    return $data->tenchuyennganh;
                }
                // no break
            case 'tenchuyennganh':
                if (null != $data->tenchuyennganh && null != $data->tennganh) {
                    return $data->tenchuyennganh;
                } else {
                    return null;
                }
                // no break
            case 'hokhauthuongtru':
                return $data->xa_phuong . ', ' . $data->quan_huyen . ', ' . $data->tinh_thanh;
        }
    }

    public static function nohocphi($sinhvienSimple, $nhHienhanh, $masv)
    {
        $sinhvien = \App\Entity\Sinhvien::select('masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $masv)->first();
        $hoadonlist = \App\Entity\Hocphi::select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_hocphi.hocky', ($nhHienhanh->hocky ?? null))
            ->distinct('sobienlai')->get();

        $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id]);

        if (null == $hoadon) {
            return '0';
        }
        $hoadon = $hoadon[0];

        //2. CO HOC PHI MA CHUA THU
        if (0 == count($hoadonlist)) {
            $hocphi = \App\Entity\SVlophocphan::select('table_svlophocphan.id AS svlhpid', 'table_svlophocphan.lanhoc', 'table_hocphan.soTC')
                ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_svlophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_svlophocphan.hocky', ($nhHienhanh->hocky ?? null))
                ->whereNull('table_lophocphan.lhp_id')
                ->get();

            $tien = 0;

            foreach ($hocphi as $hp) {
                $tien += (1 == $hp->lanhoc) ? $hoadon->dongia_hocmoi * $hp->soTC : $hoadon->dongia_hoclai * $hp->soTC;
            }
            //TRUONG HOP CO GIAM HOC PHI
            $giam = DB::select('SELECT * FROM table_hocphi_giam WHERE hocky=' . ($nhHienhanh->hocky ?? null) . ' AND namhoc=' . ($nhHienhanh->id ?? null) . " AND masv LIKE '" . $masv . "'");

            if (count($giam) > 0) {
                $tien -= $giam[0]->tiengiam;
            }

            if ('0' != $tien) {
                return 'Còn nợ: ' . number_format($tien) . 'đ';
            } else {
                return '0';
            }
        } else {
            $hocphi = \App\Entity\SVlophocphan::select('table_svlophocphan.id AS svlhpid', 'table_svlophocphan.lanhoc', 'table_hocphan.soTC')
                ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                ->where('table_svlophocphan.masv', $masv)
                ->where('table_svlophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_svlophocphan.hocky', ($nhHienhanh->hocky ?? null))
                ->whereNull('table_lophocphan.lhp_id')
                ->get();

            $tien = 0;

            foreach ($hocphi as $hp) {
                $tien += (1 == $hp->lanhoc) ? $hoadon->dongia_hocmoi * $hp->soTC : $hoadon->dongia_hoclai * $hp->soTC;
            }

            //https://daotao.vku.udn.vn/ThongTinSV?MaSinhVien=17IT044&User_Webservice=vku&Pass_Webservice=vku
            //Trường hợp sinh viên đã đóng kinh phí học kỳ 3:
            //“0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận;0;Đã đóng”
            //$content = $ma.":".$ten.":0:Đã đóng";
            /*
            Trường hợp chưa đóng tiền mà hết hạn đóng học phí:
                “0:Nguyễn Văn An,CĐ TH 14A,25/12/1992,Bình Thuận; 0;Đã bị khóa”
            */

            return 'Đã đóng HP: ' . number_format($tien) . 'đ';
        }

        return '';

        //return response()->json($content, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'],JSON_UNESCAPED_UNICODE);
    }
}
