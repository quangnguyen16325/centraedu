                    <div id="sidebar-menu-v1">

                        <div class="menu_section">
                            <h3>&#127968; Tổng quan</h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center"><i class="fa fa-home"></i> Dashboard</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128421;&#65039; Hạ tầng</h3>
                            <ul class="nav side-menu">
                                <li class="{{ request()->is('admincp/center/may-chu-bbb*') ? 'active' : '' }}"><a href="{{ route('ad.center.bbb_servers.index') }}"><i class="fa fa-server"></i> Máy chủ BBB</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128218; Nội dung đào tạo</h3>
                            <ul class="nav side-menu">
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-graduation-cap"></i> Chương trình <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/chuong-trinh">Danh sách CT</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/phien-ban">Phiên bản CT</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/them">Thêm CT mới</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/import">Import từ file</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/mon-hoc"><i class="fa fa-book"></i> Môn học</a></li>
                                <!-- <li hidden><a href="/admincp/center/de-thi"><i class="fa fa-file-text-o"></i> Đề thi</a></li> -->
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-file-text"></i> Đề thi <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/thi">Danh sách đề thi </a></li>
                                        <li><a href="/admincp/center/thi/them">Tạo bài đề thi </a></li>
                                    </ul>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-check-square-o"></i> Kiểm tra đầu vào <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/kiem-tra-dau-vao/quan-ly">Quản lý bài thi</a></li>
                                        <li><a href="/admincp/center/kiem-tra-dau-vao">Kết quả kiểm tra đầu vào</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/danh-muc"><i class="fa fa-tags"></i>Danh mục</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128230; Tài nguyên đào tạo</h3>
                            <ul class="nav side-menu">
                                <li class="{{ request()->is('admincp/center/video-library*') || request()->is('admincp/center/audio-library*') || request()->is('admincp/center/scorm-library*') || request()->is('admincp/center/xapi-library*') || request()->is('admincp/center/bai-giang*') ? 'active' : '' }}">
                                    <a href="/admincp/center/bai-giang"><i class="fa fa-play-circle"></i> Bài giảng<br>
                                        <span style="display:inline-block;margin-left:22px;">(Video • Audio •<br>SCORM • xAPI)</span>
                                    </a>
                                </li>
                                <li><a href="/admincp/center/tai-lieu"><i class="fa fa-file-pdf-o"></i> Giáo trình &amp;
                                        tài liệu</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-database"></i> Ngân hàng câu hỏi <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/ngan-hang-cau-hoi">Câu hỏi đơn</a></li>
                                        <li><a href="/admincp/center/nhom-cau-hoi">Câu hỏi nhóm</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/bai-tap"><i class="fa fa-pencil-square-o"></i> Bài tập về
                                        nhà</a></li>
                                <li><a href="/admincp/center/faq"><i class="fa fa-question-circle-o"></i> FAQ chương
                                        trình ĐT</a></li>
                                <li><a href="/admincp/center/khao-sat"><i class="fa fa-clipboard"></i> Mẫu khảo
                                        sát</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#9881;&#65039; Vận hành đào tạo</h3>
                            <ul class="nav side-menu">

                                <li style="pointer-events:none;padding:6px 15px 3px;">
                                    <span
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(var(--primary-rgb),.75);display:flex;align-items:center;gap:5px;">
                                        <i class="fa fa-play-circle"
                                            style="color:var(--primary-color);font-size:11px"></i> &#128249; Khóa VOD —
                                        Tự học
                                    </span>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-cubes"></i> Khóa học VOD <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/khoa-hoc">Danh sách khóa học</a></li>
                                        <li><a href="/admincp/center/khoa-hoc/them">Thêm khóa học mới</a></li>
                                    </ul>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-question-circle"></i> Quiz <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/quiz">Danh sách Quiz</a></li>
                                        <li><a href="/admincp/center/quiz/them">Tạo Quiz mới</a></li>
                                    </ul>
                                </li>

                                <li style="padding:4px 15px 2px;">
                                    <hr style="border-color:rgba(255,255,255,.07);margin:0;">
                                </li>

                                <li style="pointer-events:none;padding:6px 15px 3px;">
                                    <span
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(59,130,246,.75);display:flex;align-items:center;gap:5px;">
                                        <i class="fa fa-users" style="color:#3b82f6;font-size:11px"></i> &#127979; Lớp
                                        Blended — Có GV
                                    </span>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-users"></i> Lớp học <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/lop-hoc">Tất cả lớp học</a></li>
                                        <li><a href="/admincp/center/lop-hoc?loai=11">&rarr; Lớp 1:1</a></li>
                                        <li><a href="/admincp/center/lop-hoc?loai=group">&rarr; Lớp đông</a></li>
                                        <li><a href="/admincp/center/lop-hoc/them">Thêm lớp mới</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/tkb"><i class="fa fa-table"></i> TKB tổng hợp</a></li>
                                <li><a href="/admincp/center/online/calendar"><i class="fa fa-calendar"></i> Lịch dạy
                                        trực tuyến</a></li>
                                <li><a href="/admincp/center/online/lich"><i class="fa fa-video-camera"></i> Buổi học
                                        trực tuyến</a></li>
                                <li><a href="/admincp/center/recordings"
                                       class="{{ request()->is('admincp/center/recordings*') || request()->is('admincp/center/classroom/recordings*') ? 'active' : '' }}"><i class="fa fa-play-circle"></i> Bản ghi buổi học</a></li>
                                <li><a href="/admincp/center/zoom-accounts"><i class="fa fa-server"></i> Quản lý
                                        Zoom Pool</a></li>
                                <li><a href="/admincp/center/don-nghi"><i class="fa fa-envelope-o"></i> Phê duyệt xin
                                        nghỉ</a></li>
                                <li><a href="/admincp/center/vao-muon"><i class="fa fa-clock-o"></i> Lịch sử vào lớp của học viên và giáo viên</a></li>
                                <li><a href="/admincp/center/danh-gia"
                                       class="{{ request()->is('admincp/center/danh-gia*') ? 'active' : '' }}"><i class="fa fa-star-half-o"></i> Đánh giá của giáo viên và học viên</a></li>
                                <li><a href="/admincp/center/thiet-bi"><i class="fa fa-laptop"></i> Chất lượng thiết
                                        bị HV</a></li>

                                <li style="padding:4px 15px 2px;">
                                    <hr style="border-color:rgba(255,255,255,.07);margin:0;">
                                </li>

                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-trophy"></i> Kết quả học tập <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/kq-hoc-vien/jlpt">Kết quả học viên JLPT</a></li>
                                        <li><a href="/admincp/center/kq-hoc-vien/kaiwa">Kết quả học viên Kaiwa</a></li>
                                        <li><a href="/admincp/center/kq-thi-thu">Kết quả thi thử</a></li>
                                        <li><a href="/admincp/center/kq-khao-sat">KQ khảo sát CT</a></li>
                                        <li><a href="/admincp/center/leaderboard">&#127942; Bảng xếp hạng</a></li>
                                        <li><a href="/admincp/center/leaderboard/rewards">Cấu hình thưởng BXH</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/chung-chi"><i class="fa fa-certificate"></i> Quản lý
                                        chứng chỉ</a></li>
                                <li><a href="/admincp/center/phoi-chung-chi"><i class="fa fa-file-code-o"></i> Phôi
                                        chứng chỉ</a></li>
                                <li><a href="/admincp/center/bao-luu"><i class="fa fa-pause-circle"></i> Bảo lưu lớp
                                        học</a></li>
                                <li><a href="/admincp/center/ho-tro"><i class="fa fa-life-ring"></i> Yêu cầu hỗ trợ</a></li>
                                <li><a href="/admincp/center/thong-bao"><i class="fa fa-bell"></i> Gửi thông báo</a>
                                </li>
                                <li><a href="/admincp/center/mau-email"><i class="fa fa-envelope-o"></i> Mẫu
                                        Email</a></li>
                                <li><a href="{{ route('ad.center.notification_setting.index') }}"><i class="fa fa-bell-o"></i>
                                        Cài đặt gửi mail &amp; thông báo</a></li>
                                <li><a href="/admincp/center/dieu-khoan-chinh-sach"><i class="fa fa-file-text-o"></i>
                                        Điều khoản & Chính sách</a></li>
                                <li><a href="{{ route('ad.center.company_info.edit') }}"><i class="fa fa-building-o"></i>
                                        Thông tin công ty</a></li>
                                <li><a href="{{ route('ad.center.homepage_config.edit') }}"><i class="fa fa-home"></i>
                                        Cấu hình trang chủ</a></li>
                                <li><a href="{{ route('ad.center.website_meta.edit') }}"><i class="fa fa-tags"></i>
                                        Thông tin Meta</a></li>
                                <li><a href="/admincp/center/quy-dinh-gv"><i class="fa fa-gavel"></i> Quy định giáo
                                        viên</a></li>
                                <li><a href="/admincp/center/ngay-nghi"><i class="fa fa-calendar-times-o"></i> Cài đặt
                                        ngày nghỉ</a></li>
                                <li><a href="/admincp/center/dg-khoa-hoc"><i class="fa fa-book"></i> ĐG
                                        khóa học HV</a></li>
                                <li><a href="/admincp/center/dg-chuong-trinh"><i class="fa fa-commenting-o"></i> ĐG
                                        chương trình HV</a></li>
                                <li><a href="/admincp/center/lms-config"><i class="fa fa-plug"></i> Kết nối hệ thống
                                        LMS</a></li>
                                <li><a href="/admincp/center/ticket-van-hanh"><i class="fa fa-ticket"></i> Ticket vận
                                        hành</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128722; Kinh doanh</h3>
                            <ul class="nav side-menu">
                                <li><a href="{{ route('center.leads.index') }}"><i class="fa fa-user-plus"></i> Leads thi thử
                                        @if (($newLeads ?? 0) > 0)
                                            <span class="badge"
                                                style="background:#ef4444;color:#fff;float:right;margin-top:2px">{{ $newLeads }}</span>
                                        @endif
                                    </a></li>
                                <li><a href="{{ route('center.orders.index') }}"><i class="fa fa-shopping-cart"></i> Đơn hàng
                                         @if (($pendingOrdersCount ?? 0) > 0)
                                             <span class="badge"
                                                 style="background:#f59e0b;color:#fff;float:right;margin-top:2px">{{ $pendingOrdersCount }}</span>
                                         @endif
                                     </a></li>
                                <li><a href="{{ route('ad.center.referral.index') }}"><i class="fa fa-link"></i> Nguồn học viên</a></li>
                                <li><a href="/admincp/center/coupons"><i class="fa fa-tags"></i> Quản lý Khuyến mãi</a></li>
                                <li><a href="{{ route('ad.center.class_assignment_requests.index') }}"><i class="fa fa-calendar-check-o"></i> Chờ
                                        xếp lớp
                                        @if (($pendingClassRequestsCount ?? 0) > 0)
                                            <span class="badge"
                                                style="background:#f59e0b;color:#fff;float:right;margin-top:2px">{{ $pendingClassRequestsCount }}</span>
                                        @endif
                                    </a></li>
                                <li><a href="/admincp/center/cau-hinh-thanh-toan"><i class="fa fa-credit-card"></i>
                                        Cấu hình thanh toán</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128101; Quản lý người dùng</h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/hoc-vien"><i class="fa fa-user"></i> Học viên</a></li>
                                <li><a href="/admincp/center/giang-vien"><i class="fa fa-user-secret"></i> Giảng
                                        viên</a></li>
                                <li><a href="/admincp/center/phong-dt"><i class="fa fa-building"></i> Phòng đào
                                        tạo</a></li>
                                <li><a href="/admincp/center/doanh-nghiep"><i class="fa fa-briefcase"></i> Doanh
                                        nghiệp</a></li>
                                <li><a href="/admincp/center/phan-quyen"><i class="fa fa-key"></i> Phân quyền trung
                                        tâm</a></li>
                                <li><a href="/admincp/center/import"><i class="fa fa-cloud-upload"></i> Import dữ
                                        liệu</a></li>
                            </ul>
                        </div>

                        <div class="menu_section">
                            <h3>&#128202; Báo cáo thống kê</h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/bao-cao"><i class="fa fa-dashboard"></i> Dashboard tổng
                                        quan</a></li>
                                <li><a href="/admincp/center/export"><i class="fa fa-download"></i> Xuất báo cáo
                                        CSV</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-line-chart"></i> Báo cáo chi tiết <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/bao-cao/ls-hoc-truc-tuyen">LS học lớp TT</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-buoi-hoc">TT buổi học TT</a></li>
                                        <li><a href="/admincp/center/bao-cao/ls-day-gv">LS dạy GV</a></li>
                                        <li><a href="/admincp/center/bao-cao/tg-giang-day">TG giảng dạy GV</a></li>
                                        <li><a href="/admincp/center/bao-cao/tl-theo-lop">TL theo lớp</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-hoc-vien">Tình trạng HV</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-hoc-tap">KQ học tập HV</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-danh-gia">BC kết quả học tập</a></li>
                                        <li><a href="/admincp/center/bao-cao/tien-do-hv">Tiến độ HV</a></li>
                                        <li><a href="/admincp/center/bao-cao/ls-hoc-tap">LS học tập HV</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-khao-sat">KQ khảo sát CT</a></li>
                                        <li><a href="/admincp/center/bao-cao/tai-khoan">Tài khoản ND</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-bai-tap">BC bài tập Kaiwa</a></li>
                                        <li><a href="/admincp/center/bao-cao/cham-cong-gv">Chấm công GV</a></li>
                                        <li><a href="/admincp/center/bao-cao/dang-ky">BC đăng ký</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-xep-lop">TT xếp lớp</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/bao-cao/ai-insights"><i class="fa fa-magic"></i> AI
                                        Insights</a></li>
                            </ul>
                        </div>

                    </div>
