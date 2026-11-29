@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sinh viên: {!! $sv['masv'] !!} - {!! $sv['hodem'] !!} {!! $sv['ten'] !!}</h2>
            <div class="clearfix"></div>
        </div>         
    </div>
  </div>
</div>


  
        <!-- top tiles -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Chi tiết </h2>              
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Học phần</th>
                        <th>Số TC</th>
                        <th>Điểm T10</th>                     
                        <th>Điểm T4</th>
                        <th>Điểm chữ</th>
                    </tr>
                    </thead>
                    <tbody class="dsdiem">
                    <?php 
                        $stt=1; 
                        $loaihocphan=-1;
                        $tuchon=2;
                    ?>
                    @foreach($ds as $item)
                        @if($item->khoikienthuc != $loaihocphan)
                            <?php
                                $loaihocphan = $item->khoikienthuc;
                            ?>
                            @if($loaihocphan == 1)
                                <tr class="header">                  
                                    <td colspan="2" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                        <span>HỌC PHẦN BẮT BUỘC</span>
                                    </td>
                                    <td colspan="4" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                        Tổng TC Bắt buộc tích lũy: <span style="color:red">{!! $bb !!}</span>
                                    </td>
                                </tr>
                            @elseif($loaihocphan == 5)
                                <tr class="header">                  
                                    <td colspan="2" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                    <span>HỌC PHẦN CƠ SỞ NGÀNH</span>
                                    </td>
                                    <td colspan="4" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                        Tổng TC Cơ sở ngành tích lũy: <span style="color:red">{!! $cs+$bbcs !!}</span>
                                    </td>
                                </tr>
                            @elseif($loaihocphan == 6)
                                <tr class="header">                  
                                    <td colspan="2" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                    <span>HỌC PHẦN CHUYÊN NGÀNH</span>
                                    </td>
                                    <td colspan="4" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                        Tổng TC Chuyên ngành tích lũy: <span style="color:red">{!! $cn+$bbcn !!}</span>
                                    </td>
                                </tr>                          
                            @elseif($loaihocphan == 3)
                                <tr class="header">                  
                                    <td colspan="2" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                    <span>HỌC PHẦN TỐT NGHIỆP</span>
                                    </td>
                                    <td colspan="4" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                        Tổng TC Tốt nghiệp tích lũy: <span style="color:red">{!! $tn !!}</span>
                                    </td>
                                </tr>
                            @endif
                        @endif
                        @if($item->khoikienthuc == $loaihocphan)
                            @if($loaihocphan == 5)
                                @if($item->tuchon != $tuchon)
                                    <?php                                  
                                        $tuchon = $item->tuchon;
                                    ?>
                                    @if($tuchon == 0)
                                        <tr class="header">                  
                                            <td colspan="2" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                            <span>HỌC PHẦN BẮT BUỘC CƠ SỞ NGÀNH</span>
                                            </td>
                                            <td colspan="4" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                                Tổng TC Bắt buộc Cơ sở ngành tích lũy: <span style="color:red">{!! $bbcs !!}</span>
                                            </td>
                                        </tr>
                                    @elseif($tuchon == 1)
                                        <tr class="header">                  
                                            <td colspan="2" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                            <span>HỌC PHẦN TỰ CHỌN CƠ SỞ NGÀNH</span>
                                            </td>
                                            <td colspan="4" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                                Tổng TC Tự chọn Cơ sở ngành tích lũy: <span style="color:red">{!! $cs !!}</span>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                            @endif
                            @if($loaihocphan == 6)
                                @if($item->tuchon != $tuchon)
                                    <?php                                  
                                        $tuchon = $item->tuchon;
                                    ?>
                                    @if($tuchon == 0)
                                        <tr class="header">                  
                                            <td colspan="2" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                            <span>HỌC PHẦN BẮT BUỘC CHUYÊN NGÀNH</span>
                                            </td>
                                            <td colspan="4" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                                Tổng TC Bắt buộc Chuyên ngành tích lũy: <span style="color:red">{!! $bbcn !!}</span>
                                            </td>
                                        </tr>
                                    @elseif($tuchon == 1)
                                        <tr class="header">                  
                                            <td colspan="2" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                            <span>HỌC PHẦN TỰ CHỌN CHUYÊN NGÀNH</span>
                                            </td>
                                            <td colspan="4" style="text-align:center; background: #b3ceff; color: #000; font-weight:bold">
                                                Tổng TC Tự chọn Chuyên ngành tích lũy: <span style="color:red">{!! $cn !!}</span>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                            @endif
                        @endif                                        
                            
                        @if($item->chu == "F")
                            <tr style="background-color: red; color:white;">
                                <td scope="row">{!! $stt++ !!} - {{$item->tuchon}}</td>
                                <td>{!! $item->tenhocphan !!}</td>
                                <td>{!! $item->sotc !!}</td>
                                @if($item->masv == $sv['masv'] && $item->idlop != NULL && ($item->t10 != NULL || $item->t10==0))
                                        <td>{!! $item->t10 !!}</td>
                                        <td>{!! $item->t4 !!}</td>
                                        <?php 
                                            $dt10 = $item->t10;
                                            if($dt10>=8.5) $dchu = "A";
                                            elseif ($dt10>=7) $dchu = "B";
                                            elseif ($dt10>=5.5) $dchu = "C";
                                            elseif ($dt10>=4) $dchu = "D";
                                            else $dchu = "F";
                                        ?>
                                        <td>{!! $dchu !!}</td>                       
                                @elseif($item->masv != $sv['masv'] && ($loaihocphan == 5 || $loaihocphan == 6))
                                        <td colspan="3">Chưa Đăng ký học</td>
                                @elseif($item->masv != $sv['masv'] && ($loaihocphan == 1 || $loaihocphan == 3))
                                        <td colspan="3" style="color:red">Chưa Đăng ký học</td>
                                @elseif($item->masv == $sv['masv'] && $item->idlop != NULL && $item->t10 == NULL)
                                        <td colspan="3" style="color:green">Đang học Học phần này</td>
                                @endif
                            </tr>
                        @else
                            <tr>
                                <td scope="row">{!! $stt++ !!} - {{$item->tuchon}}</td>
                                <td>{!! $item->tenhocphan !!}</td>
                                <td>{!! $item->sotc !!}</td>
                                @if($item->masv == $sv['masv'] && $item->idlop != NULL && ($item->t10 != NULL || $item->t10==0))
                                        <td>{!! $item->t10 !!}</td>
                                        <td>{!! $item->t4 !!}</td>
                                        <?php 
                                            $dt10 = $item->t10;
                                            if($dt10>=8.5) $dchu = "A";
                                            elseif ($dt10>=7) $dchu = "B";
                                            elseif ($dt10>=5.5) $dchu = "C";
                                            elseif ($dt10>=4) $dchu = "D";
                                            else $dchu = "F";
                                        ?>
                                        <td>{!! $dchu !!}</td>                             
                                @elseif($item->masv != $sv['masv'] && ($loaihocphan == 5 || $loaihocphan == 6))
                                        <td colspan="3">Chưa Đăng ký học</td>
                                @elseif($item->masv != $sv['masv'] && ($loaihocphan == 1 || $loaihocphan == 3))
                                        <td colspan="3" style="color:red">Chưa Đăng ký học</td>
                                @elseif($item->masv == $sv['masv'] && $item->idlop != NULL && $item->t10 == NULL)
                                        <td colspan="3" style="color:green">Đang học Học phần này</td>
                                @endif
                            </tr>
                        @endif
                        
                        @if($item->khoikienthuc != $loaihocphan)
                        @endif
                       
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
        <!-- /top tiles -->
<script>
  
</script>
    <!-- /page content -->
@stop