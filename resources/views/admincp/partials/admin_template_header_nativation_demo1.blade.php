{{-- PA1: Simplified LMS-style Admin Navigation --}}
{{-- For hntung@ptit.ig-sol.com --}}

<div class="menu_section">
  <h3>Quản lý chung</h3>
  <ul class="nav side-menu">
    <li><a href="{{ route('admin.settings.index') }}"><i class="fa fa-cog"></i> Cấu hình hệ thống</a></li>
    <li><a href="<?php echo route('ad.notification.index'); ?>"><i class="fa fa-bell"></i> Thông báo</a></li>
    <li><a href="{{ route('ad.cms_page.index') }}"><i class="fa fa-newspaper-o"></i> Trang thông tin</a></li>
  </ul>
</div>

<div class="menu_section">
  <h3>Double Check</h3>
  <ul class="nav side-menu">
    <li><a href="/admincp/doublecheck"><i class="fa fa-database"></i> Tất cả Tables</a></li>
    <li><a><i class="fa fa-cogs"></i> Danh mục chính<span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="/admincp/doublecheck/table_namhoc">Năm học</a></li>
        <li><a href="/admincp/doublecheck/table_khoa">Khoa</a></li>
        <li><a href="/admincp/doublecheck/table_nganh">Ngành</a></li>
        <li><a href="/admincp/doublecheck/table_khoahoc">Khóa học</a></li>
        <li><a href="/admincp/doublecheck/table_donvi">Đơn vị</a></li>
        <li><a href="/admincp/doublecheck/table_options">Options</a></li>
      </ul>
    </li>
  </ul>
</div>

<div class="menu_section">
  <h3>Quản lý tài khoản</h3>
  <ul class="nav side-menu">
    <li><a href="/ctsv/quan-ly-sinh-vien/danhsach"><i class="fa fa-mortar-board"></i> Quản lý sinh viên</a></li>
    <li><a href="<?php echo route('ad.invite.index'); ?>"><i class="fa fa-envelope"></i> Lời mời kích hoạt</a></li>
    <li><a href="<?php echo route('ad.nguoidung.index'); ?>"><i class="fa fa-key"></i> Người dùng phân cấp</a></li>
  </ul>
</div>

<div class="menu_section">
  <h3>Chương trình / Lớp học</h3>
  <ul class="nav side-menu">
    <li><a><i class="fa fa-inbox"></i> Lớp học phần <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="<?php echo route('ad.getDSLopHP'); ?>">Danh sách lớp học phần</a></li>
        <li><a href="<?php echo route('ad.getThemLopHP'); ?>">Thêm lớp học phần</a></li>
      </ul>
    </li>
    <li><a><i class="fa fa-graduation-cap"></i> Học phần <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="<?php echo route('ad.getDSHocPhan'); ?>">Danh sách Học phần</a></li>
      </ul>
    </li>
  </ul>
</div>

<div class="menu_section">
  <h3>Bài học & Kiểm tra</h3>
  <ul class="nav side-menu">
    <li><a href="#"><i class="fa fa-book"></i> Quản lý bài học</a></li>
    <li><a><i class="fa fa-file-text"></i> Quản lý đề kiểm tra <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="<?php echo route('ad.examcourse.index'); ?>">Kiểm tra bài tập</a></li>
        <li><a href="<?php echo route('ad.exam.index'); ?>">Quản lý bài thi</a></li>
        <li><a href="<?php echo route('ad.examfinal.index'); ?>">Thi kết thúc HP</a></li>
      </ul>
    </li>
  </ul>
</div>

<div class="menu_section">
  <h3>Tiến độ & Hồ sơ</h3>
  <ul class="nav side-menu">
    <li><a href="<?php echo route('ad.progress.index'); ?>"><i class="fa fa-line-chart"></i> Tiến độ học viên</a></li>
    <li><a href="#"><i class="fa fa-street-view"></i> Hồ sơ học viên</a></li>
  </ul>
</div>
