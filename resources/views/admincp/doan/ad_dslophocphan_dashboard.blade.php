@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- Data Calculation Block -->
<?php 
    $total_classes = 0;
    $total_sosvhd = 0;
    $total_sodexuat = 0;
    $total_soduocuyet = 0;
    $total_sobaocao = 0;
    $total_sobaove = 0;
    
    // Arrays for charts
    $chart_labels = [];
    $chart_data_sv = [];
    $chart_data_baove = [];

    // Pre-calculate loop to gather stats
    $processed_items = [];
    $email = array();

    foreach($dsLophp as $item) {
       $processed_item = clone $item; // Clone to avoid modifying original if needed
       
       if ($item->email == "") continue;
       if (!in_array($item->email, $email)){
            $email[] = $item->email;
       }

       $danhsachchitiet = DB::select("SELECT a.tendetai, a.dinhhuong, a.ketquadukien, a.filedecuong, a.filebaocao, a.xacnhandecuong, a.chophepbaove, a.doan_chitiet_id, a.nhom, b.masv FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND b.idlop =?", [$item->id]);
       
       $sosvhd = count($danhsachchitiet);
       $sodetai = 0;
       $soduocduyet = 0;
       $sodanopbaocao = 0;
       $chophepbaove = 0;

       foreach($danhsachchitiet as $s){
            if ($s->nhom != ""){
                $nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
                if (count($nhom) > 0) {
                    $s->tendetai = $nhom[0]->tendetai."_";
                    $s->dinhhuong = $nhom[0]->dinhhuong;
                    $s->xacnhandecuong = $nhom[0]->xacnhandecuong;
                    $s->filebaocao = $nhom[0]->filebaocao;
                    $s->chophepbaove = $nhom[0]->chophepbaove; // Fix: was using query directly?
                }
            }
            if ($s->tendetai != "") $sodetai++;
            if ($s->xacnhandecuong != "") $soduocduyet++;
            if ($s->filebaocao != "") $sodanopbaocao++;
            if ($s->chophepbaove != "1") $chophepbaove++;
       }
       $chophepbaove = $sodanopbaocao - $chophepbaove;
       
       // Add to totals
       $total_classes++;
       $total_sosvhd += $sosvhd;
       $total_sodexuat += $sodetai;
       $total_soduocuyet += $soduocduyet;
       $total_sobaocao += $sodanopbaocao;
       $total_sobaove += $chophepbaove;

       // Add to processed items for table rendering without re-querying? 
       // Actually, re-querying in view is existing pattern, let's just use the stats for charts for now.
       // For simplicity and avoiding huge refactor, we will just accumulate stats here for charts.
       
       $chart_labels[] = $item->tenlop;
       $chart_data_sv[] = $sosvhd;
       $chart_data_baove[] = $chophepbaove;
    }
?>

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
             <h2><i class="fa fa-dashboard"></i> Thống kê Chi tiết Đồ án
            <div style="float:right">
                <a href="{{ url()->current() }}?view_mode=list" class="btn btn-default" title="Chuyển sang chế độ Danh sách"><i class="fa fa-list"></i> Danh sách</a>
                <a href="{{ url()->current() }}?view_mode=dashboard" class="btn btn-primary" title="Chế độ Biểu đồ"><i class="fa fa-bar-chart"></i> Biểu đồ</a>
            </div>
            </h2>
            <div class="clearfix"></div>
        </div>
        
        <div class="x_content">
            <!-- Summary Widgets -->
            <div class="row tile_count">
                <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-user"></i> Tổng số lớp</span>
                    <div class="count">{{ $total_classes }}</div>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-users"></i> Tổng SV</span>
                    <div class="count">{{ $total_sosvhd }}</div>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-edit"></i> Đã đăng ký đề tài</span>
                    <div class="count green">{{ $total_sodexuat }}</div>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-check"></i> Được duyệt</span>
                    <div class="count blue">{{ $total_soduocuyet }}</div>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-upload"></i> Đã nộp báo cáo</span>
                    <div class="count purple">{{ $total_sobaocao }}</div>
                </div>
                 <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                    <span class="count_top"><i class="fa fa-shield"></i> Được bảo vệ</span>
                    <div class="count aero">{{ $total_sobaove }}</div>
                </div>
            </div>

            <!-- Charts -->
             <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Tiến độ Sinh viên theo Lớp</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <canvas id="progressChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

             <!-- Card Grid Section -->
             <div class="row">
                <div class="col-md-12">
                    <div class="x_panel">
                         <div class="x_title">
                            <h2>Danh sách lớp học phần</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="row">
                                @foreach($dsLophp as $item)
                                    <?php 
                                    if ($item->email == "") continue;
                                    
                                    // RE-CALCULATE for display
                                    $danhsachchitiet = DB::select("SELECT a.tendetai, a.dinhhuong, a.ketquadukien, a.filedecuong, a.filebaocao, a.xacnhandecuong, a.chophepbaove, a.doan_chitiet_id, a.nhom, b.masv FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND b.idlop =?", [$item->id]);
                                    
                                    $sodetai = 0;
                                    $soduocduyet = 0;
                                    $sodanopbaocao = 0;
                                    $chophepbaove = 0; // Reset for loop
                                    
                                    foreach($danhsachchitiet as $s){
                                        if ($s->nhom != ""){
                                            $nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
                                            if (count($nhom) > 0) {
                                                $s->tendetai = $nhom[0]->tendetai."_";
                                                $s->xacnhandecuong = $nhom[0]->xacnhandecuong;
                                                $s->filebaocao = $nhom[0]->filebaocao;
                                                 $s->chophepbaove = $nhom[0]->chophepbaove;
                                            }
                                        }
                                        if ($s->tendetai != "") $sodetai++;
                                        if ($s->xacnhandecuong != "") $soduocduyet++;
                                        if ($s->filebaocao != "") $sodanopbaocao++;
                                        if ($s->chophepbaove != "1") $chophepbaove++;
                                    }
                                    $chophepbaove_count = $sodanopbaocao - $chophepbaove;
                                    ?>
                                    
                                    <div class="col-md-4 col-sm-6 col-xs-12">
                                        <div class="x_panel tile fixed_height_320" style="height: auto;">
                                            <div class="x_title">
                                                <h2>{!! $item->tenlop !!}</h2>
                                                <div class="clearfix"></div>
                                                <small>{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</small>
                                            </div>
                                            <div class="x_content">
                                                <ul class="list-unstyled msg_list">
                                                    <li>
                                                        <a>
                                                            <span class="image"><i class="fa fa-users"></i></span>
                                                            <span>
                                                                <span>Tổng số SV</span>
                                                                <span class="time"><?php echo count($danhsachchitiet);?></span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a>
                                                            <span class="image"><i class="fa fa-edit"></i></span>
                                                            <span>
                                                                <span>Đăng ký đề tài</span>
                                                                <span class="time"><?php echo $sodetai;?></span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                     <li>
                                                        <a>
                                                            <span class="image"><i class="fa fa-check"></i></span>
                                                            <span>
                                                                <span>Được duyệt</span>
                                                                <span class="time"><?php echo $soduocduyet;?></span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a>
                                                            <span class="image"><i class="fa fa-upload"></i></span>
                                                            <span>
                                                                <span>Nộp báo cáo</span>
                                                                <span class="time"><?php echo $sodanopbaocao;?></span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                     <li>
                                                        <a>
                                                            <span class="image"><i class="fa fa-shield"></i></span>
                                                            <span>
                                                                <span>Được bảo vệ</span>
                                                                <span class="time"><?php echo $chophepbaove_count;?></span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                
                                                <div class="text-center" style="margin-top: 10px; border-top: 1px solid #E6E9ED; padding-top: 10px;">
                                                    <a href="/admincp/them-sinh-vien-lhp-doan/<?php echo $item->id; ?>" class="btn btn-secondary btn-xs" title="Quản lý SV"><i class="fa fa-users"></i> QL SV</a>
                                                    <a href="/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $item->id; ?>" class="btn btn-warning btn-xs" title="Quản lý Đồ án"><i class="fa fa-tasks"></i> QL ĐA</a>
                                                    <?php if (session()->get('emailphutrach') == ""){ ?>
                                                    <a href="/gv/nhap-diem-do-an/<?php echo $item->id; ?>" class="btn btn-primary btn-xs" title="Nhập điểm"><i class="fa fa-edit"></i> Điểm</a>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Chart Data
        const labels = @json($chart_labels);
        const dataSv = @json($chart_data_sv);
        const dataBaove = @json($chart_data_baove);

        const ctx = document.getElementById('progressChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Số sinh viên',
                        data: dataSv,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Được bảo vệ',
                        data: dataBaove,
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
    });
</script>
@endsection
