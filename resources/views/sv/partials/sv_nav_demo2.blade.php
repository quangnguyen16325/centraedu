{{-- PA2: LMS-style sidebar + Học phí + Kết quả --}}
<h3>TUẦN HỌC THỨ <?php echo $tuanhientai;?></h3>
<ul class="nav side-menu">

  {{-- Dashboard --}}
  <li><a href="{{ route('sv.getDashboard') }}"><i class="fa fa-tachometer"></i>Dashboard</a></li>

  {{-- Thời khóa biểu --}}
  <li><a href="#"><i class="fa fa-calendar"></i>Thời khóa biểu</a>
    <ul class="nav child_menu">
      <li><a href="{{ route('sv.getFullTKB') }}"><i class="fa fa-clock-o"></i>Lịch học theo tuần</a></li>
      <li><a href="{{ route('sv.getTKB') }}"><i class="fa fa-calendar-o"></i>Lịch học chi tiết</a></li>
      <li><a href="{{ route('sv.getTKBLichThi') }}"><i class="fa fa-calendar-o"></i>Lịch thi</a></li>
    </ul>
  </li>

  {{-- Lớp học phần --}}
  <li><a href="#"><i class="fa fa-inbox"></i>Lớp học phần</a>
    <ul class="nav child_menu">
      <li><a href="{{ route('sv.getLHP') }}"><i class="fa fa-table"></i>Danh sách lớp HP</a></li>
      <li><a href="http://elearning.vku.udn.vn/my/"><i class="fa fa-university"></i>Truy cập Elearning</a></li>
    </ul>
  </li>

  {{-- Bài kiểm tra --}}
  <li><a href="{{ route('sv.exam.index') }}"><i class="fa fa-file-text"></i>Bài kiểm tra</a></li>

  {{-- Thi kết thúc --}}
  <li><a href="{{ route('sv.examfinal.index') }}"><i class="fa fa-graduation-cap"></i>Thi kết thúc</a></li>

  {{-- Tiến độ học tập --}}
  <li><a href="{{ route('sv.progress.index') }}"><i class="fa fa-line-chart"></i>Tiến độ học tập</a></li>

  {{-- Kết quả học tập --}}
  <li><a href="#"><i class="fa fa-print"></i>Kết quả học tập</a>
    <ul class="nav child_menu">
      <li><a href="{{ route('sv.getIndex') }}"><i class="fa fa-bookmark"></i>Điểm học phần</a></li>
      <li><a href="{{ route('sv.getKyhoc', '') }}"><i class="fa fa-user"></i>Kết quả xét học vụ</a></li>
      <li><a href="{{ route('sv.getChungChi', '') }}"><i class="fa fa-user"></i>Chứng chỉ tốt nghiệp</a></li>
    </ul>
  </li>

  {{-- Học phí --}}
  <li><a href="#"><i class="fa fa-money"></i>Học phí</a>
    <ul class="nav child_menu">
      <li><a href="{{ route('sv.hocphidanop') }}"><i class="fa fa-credit-card"></i>Học phí đã nộp</a></li>
      <li><a href="{{ route('sv.hpsapnop') }}"><i class="fa fa-book"></i>Học phí sắp tới</a></li>
    </ul>
  </li>

  {{-- Hồ sơ cá nhân --}}
  <li><a href="#"><i class="fa fa-street-view"></i>Hồ sơ cá nhân</a>
    <ul class="nav child_menu">
      <li><a href="/sv/hoso"><i class="fa fa-bar-chart"></i>Quản lý lý lịch</a></li>
      <li><a href="/sv/tam-tru"><i class="fa fa-user"></i>Khai báo tạm trú</a></li>
    </ul>
  </li>

</ul>
