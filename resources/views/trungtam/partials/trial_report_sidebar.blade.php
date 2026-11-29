<div class="menu_section">
    <h3>Quản lý thi thử</h3>
    <ul class="nav side-menu">
        <li class="{{ request()->is('admincp/center/kq-thi-thu*') ? 'current-page' : '' }}">
            <a href="{{ route('ad.center.kqthithu.index') }}"><i class="fa fa-check-square-o" aria-hidden="true"></i> Kết quả thi thử</a>
        </li>
        <li class="{{ request()->is('admincp/center/nguon-hoc-vien*') ? 'current-page' : '' }}">
            <a href="{{ route('ad.center.referral.index') }}"><i class="fa fa-bar-chart" aria-hidden="true"></i> Nguồn học viên</a>
        </li>
    </ul>
</div>
