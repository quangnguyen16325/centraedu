                    <div id="sidebar-menu-v2">
                        <div class="csb-search" data-sidebar-search>
                            <i class="fa fa-search csb-search-icon" aria-hidden="true"></i>
                            <input type="search" class="csb-search-input" placeholder="Tìm chức năng..." autocomplete="off" spellcheck="false"
                                aria-label="Tìm chức năng trong menu" aria-controls="csbSearchResults" aria-expanded="false" role="combobox">
                            <kbd class="csb-search-kbd" aria-hidden="true">Ctrl K</kbd>
                        </div>
                        <ul class="csb-search-results" id="csbSearchResults" role="listbox" aria-label="Kết quả tìm kiếm" hidden></ul>

                        <div class="menu_section center-menu-group" data-menu-group="tong-quan">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-home csb-group-icon" aria-hidden="true"></i>Tổng quan &amp; hỗ trợ</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center"><i class="fa fa-home"></i> Tổng quan</a></li>
                                <li><a href="/admincp/center/ticket-van-hanh"><i class="fa fa-ticket"></i> Ticket vận hành</a></li>
                                <li><a href="/admincp/center/ho-tro"><i class="fa fa-life-ring"></i> Yêu cầu hỗ trợ</a></li>
                                <li><a href="/admincp/center/thong-bao"><i class="fa fa-bell"></i> Gửi thông báo</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="chuong-trinh">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-book csb-group-icon" aria-hidden="true"></i>Chương trình &amp; khóa học</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-graduation-cap"></i> Chương trình <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/chuong-trinh">Danh sách chương trình</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/phien-ban">Phiên bản chương trình</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/them">Thêm chương trình</a></li>
                                        <li><a href="/admincp/center/chuong-trinh/import">Nhập chương trình từ tệp</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/mon-hoc"><i class="fa fa-book"></i> Môn học</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-cubes"></i> Khóa học <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/khoa-hoc">Danh sách khóa học</a></li>
                                        <li><a href="/admincp/center/khoa-hoc/them">Thêm khóa học mới</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/danh-muc"><i class="fa fa-tags"></i>Danh mục</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="lop-hoc">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-university csb-group-icon" aria-hidden="true"></i>Lớp học &amp; lịch học</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-users"></i> Lớp học <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/lop-hoc">Tất cả lớp học</a></li>
                                        <li><a href="/admincp/center/lop-hoc?loai=11" title="Lớp một giáo viên - một học viên">Lớp 1 giáo viên - 1 học viên</a></li>
                                        <li><a href="/admincp/center/lop-hoc?loai=group">Lớp nhiều học viên</a></li>
                                        <li><a href="/admincp/center/lop-hoc/them">Thêm lớp mới</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/tkb"><i class="fa fa-table"></i> Thời khóa biểu tổng hợp</a></li>
                                <li><a href="/admincp/center/online/calendar"><i class="fa fa-calendar"></i> Lịch dạy trực tuyến</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-video-camera"></i> Học trực tuyến <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/online/lich">Buổi học trực tuyến</a></li>
                                        <li><a href="/admincp/center/recordings"
                                               class="{{ request()->is('admincp/center/recordings*') || request()->is('admincp/center/classroom/recordings*') ? 'active' : '' }}">Bản ghi buổi học</a></li>
                                        <li><a href="/admincp/center/zoom-accounts">Tài khoản Zoom</a></li>
                                        <li><a href="/admincp/center/thiet-bi">Chất lượng thiết bị học viên</a></li>
                                    </ul>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-clipboard"></i> Theo dõi lớp học <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/don-nghi">Phê duyệt xin nghỉ</a></li>
                                        <li><a href="/admincp/center/day-bu">Quản lý dạy bù</a></li>
                                        <li><a href="/admincp/center/vao-muon" title="Lịch sử vào lớp của học viên và giáo viên">Lịch sử vào lớp</a></li>
                                        <li><a href="/admincp/center/danh-gia"
                                               class="{{ request()->is('admincp/center/danh-gia*') ? 'active' : '' }}" title="Đánh giá của giáo viên và học viên">Đánh giá của GV &amp; HV</a></li>
                                        <li><a href="/admincp/center/bao-luu">Bảo lưu lớp học</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="hoc-lieu">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-folder-open-o csb-group-icon" aria-hidden="true"></i>Học liệu &amp; tài nguyên</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li class="{{ request()->is('admincp/center/video-library*') || request()->is('admincp/center/audio-library*') || request()->is('admincp/center/scorm-library*') || request()->is('admincp/center/xapi-library*') || request()->is('admincp/center/bai-giang*') ? 'active' : '' }}">
                                    <a href="/admincp/center/bai-giang"><i class="fa fa-play-circle"></i> Bài giảng đa phương tiện</a>
                                </li>
                                <li><a href="/admincp/center/tai-lieu"><i class="fa fa-file-pdf-o"></i> Giáo trình &amp; tài liệu</a></li>
                                <li class="{{ request()->is('admincp/center/ai-assistant*') ? 'active' : '' }}">
                                    <a href="/admincp/center/ai-assistant"><i class="fa fa-magic"></i> Trợ lý AI &amp; Kho RAG</a>
                                </li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="kiem-tra">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-pencil-square-o csb-group-icon" aria-hidden="true"></i>Kiểm tra</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-database"></i> Ngân hàng câu hỏi <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/ngan-hang-cau-hoi">Câu hỏi đơn</a></li>
                                        <li><a href="/admincp/center/nhom-cau-hoi">Câu hỏi nhóm</a></li>
                                    </ul>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-file-text"></i> Đề Thi <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/thi">Danh sách đề thi</a></li>
                                        <li><a href="/admincp/center/thi/them">Tạo bài đề thi</a></li>
                                        <li><a href="/admincp/center/quiz">Bài kiểm tra trong khóa học</a></li>
                                        <li><a href="/admincp/center/quiz/them">Tạo bài kiểm tra nhanh</a></li>
                                    </ul>
                                </li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-check-square-o"></i> Kiểm tra đầu vào <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/kiem-tra-dau-vao/quan-ly">Quản lý bài thi</a></li>
                                        <li><a href="/admincp/center/kiem-tra-dau-vao">Kết quả kiểm tra đầu vào</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/bai-tap"><i class="fa fa-pencil-square-o"></i> Bài tập về nhà</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-trophy"></i> Kết quả học tập <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/kq-hoc-vien/jlpt">Kết quả học viên JLPT</a></li>
                                        <li><a href="/admincp/center/kq-hoc-vien/kaiwa">Kết quả học viên Kaiwa</a></li>
                                        <li><a href="/admincp/center/kq-thi-thu">Kết quả thi thử</a></li>
                                        <li><a href="/admincp/center/kq-khao-sat">Kết quả khảo sát chương trình</a></li>
                                        <li><a href="/admincp/center/leaderboard">&#127942; Bảng xếp hạng</a></li>
                                        <li><a href="/admincp/center/leaderboard/rewards">Cấu hình thưởng xếp hạng</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="khao-sat">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-list-alt csb-group-icon" aria-hidden="true"></i>Khảo sát</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/khao-sat"><i class="fa fa-clipboard"></i> Mẫu khảo sát</a></li>
                                <li><a href="/admincp/center/faq" title="Câu hỏi thường gặp về chương trình"><i class="fa fa-question-circle-o"></i> Câu hỏi thường gặp</a></li>
                                <li><a href="/admincp/center/dg-khoa-hoc" title="Đánh giá khóa học của học viên"><i class="fa fa-book"></i> Đánh giá khóa học</a></li>
                                <li><a href="/admincp/center/dg-chuong-trinh" title="Đánh giá chương trình của học viên"><i class="fa fa-commenting-o"></i> Đánh giá chương trình</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="chung-chi">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-certificate csb-group-icon" aria-hidden="true"></i>Chứng chỉ</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/chung-chi"><i class="fa fa-certificate"></i> Quản lý chứng chỉ</a></li>
                                <li><a href="/admincp/center/phoi-chung-chi"><i class="fa fa-file-code-o"></i> Phôi chứng chỉ</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="tuyen-sinh">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-user-plus csb-group-icon" aria-hidden="true"></i>Tuyển sinh</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="{{ route('center.leads.index') }}"><i class="fa fa-user-plus"></i> Đăng ký thi thử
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
                                <li><a href="{{ route('ad.center.class_assignment_requests.index') }}"><i class="fa fa-calendar-check-o"></i> Chờ xếp lớp
                                        @if (($pendingClassRequestsCount ?? 0) > 0)
                                            <span class="badge"
                                                style="background:#f59e0b;color:#fff;float:right;margin-top:2px">{{ $pendingClassRequestsCount }}</span>
                                        @endif
                                    </a></li>
                                <li><a href="{{ route('ad.center.referral.index') }}"><i class="fa fa-link"></i> Nguồn học viên</a></li>
                                <li><a href="/admincp/center/coupons"><i class="fa fa-tags"></i> Khuyến mãi</a></li>
                                <li><a href="/admincp/center/cau-hinh-thanh-toan"><i class="fa fa-credit-card"></i> Cấu hình thanh toán</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="nguoi-dung">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-users csb-group-icon" aria-hidden="true"></i>Quản lý người dùng</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/hoc-vien"><i class="fa fa-user"></i> Học viên</a></li>
                                <li><a href="/admincp/center/giang-vien"><i class="fa fa-user-secret"></i> Giảng viên</a></li>
                                <li><a href="/admincp/center/phong-dt"><i class="fa fa-building"></i> Phòng đào tạo</a></li>
                                <li><a href="/admincp/center/doanh-nghiep"><i class="fa fa-briefcase"></i> Doanh nghiệp</a></li>
                                <li><a href="/admincp/center/phan-quyen"><i class="fa fa-key"></i> Phân quyền trung tâm</a></li>
                                <li><a href="/admincp/center/import"><i class="fa fa-cloud-upload"></i> Nhập dữ liệu</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="bao-cao">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-bar-chart csb-group-icon" aria-hidden="true"></i>Báo cáo thống kê</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="/admincp/center/bao-cao"><i class="fa fa-dashboard"></i> Tổng quan báo cáo</a></li>
                                <li><a href="/admincp/center/export"><i class="fa fa-download"></i> Xuất báo cáo</a></li>
                                <li><a class="sidebar-dropdown-toggle"><i class="fa fa-line-chart"></i> Báo cáo chi tiết <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="/admincp/center/bao-cao/ls-hoc-truc-tuyen">Lịch sử học trực tuyến</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-buoi-hoc">Tình trạng buổi học trực tuyến</a></li>
                                        <li><a href="/admincp/center/bao-cao/ls-day-gv">Lịch sử giảng dạy</a></li>
                                        <li><a href="/admincp/center/bao-cao/tg-giang-day">Thời gian giảng dạy</a></li>
                                        <li><a href="/admincp/center/bao-cao/tl-theo-lop">Tài liệu theo lớp</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-hoc-vien">Tình trạng học viên</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-hoc-tap">Kết quả học tập của học viên</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-danh-gia">Báo cáo kết quả học tập</a></li>
                                        <li><a href="/admincp/center/bao-cao/tien-do-hv">Tiến độ của học viên</a></li>
                                        <li><a href="/admincp/center/bao-cao/ls-hoc-tap">Lịch sử học tập</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-khao-sat">Kết quả khảo sát chương trình</a></li>
                                        <li><a href="/admincp/center/bao-cao/tai-khoan">Tài khoản người dùng</a></li>
                                        <li><a href="/admincp/center/bao-cao/kq-bai-tap">Báo cáo bài tập Kaiwa</a></li>
                                        <li><a href="/admincp/center/bao-cao/cham-cong-gv">Chấm công giảng viên</a></li>
                                        <li><a href="/admincp/center/bao-cao/dang-ky">Báo cáo đăng ký</a></li>
                                        <li><a href="/admincp/center/bao-cao/tt-xep-lop">Tình trạng xếp lớp</a></li>
                                    </ul>
                                </li>
                                <li><a href="/admincp/center/bao-cao/ai-insights"><i class="fa fa-magic"></i> Phân tích thông minh</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="ha-tang">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-server csb-group-icon" aria-hidden="true"></i>Hạ tầng</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li class="{{ request()->is('admincp/center/may-chu-bbb*') ? 'active' : '' }}"><a href="{{ route('ad.center.bbb_servers.index') }}"><i class="fa fa-server"></i> Máy chủ BBB</a></li>
                            </ul>
                        </div>

                        <div class="menu_section center-menu-group" data-menu-group="cai-dat">
                            <h3>
                                <button type="button" class="center-menu-group-toggle" aria-expanded="false">
                                    <span><i class="fa fa-cog csb-group-icon" aria-hidden="true"></i>Cài đặt &amp; cấu hình</span>
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <ul class="nav side-menu">
                                <li><a href="{{ route('ad.center.company_info.edit') }}"><i class="fa fa-building-o"></i> Thông tin công ty</a></li>
                                <li><a href="{{ route('ad.center.homepage_config.edit') }}"><i class="fa fa-home"></i> Cấu hình trang chủ</a></li>
                                <li><a href="{{ route('ad.center.website_meta.edit') }}"><i class="fa fa-tags"></i> Thông tin Meta</a></li>
                                <li><a href="/admincp/center/quy-dinh-gv"><i class="fa fa-gavel"></i> Quy định giáo viên</a></li>
                                <li><a href="/admincp/center/cau-hinh-bao-nghi"><i class="fa fa-sliders"></i> Cấu hình Báo nghỉ &amp; Dạy bù</a></li>
                                <li><a href="/admincp/center/ngay-nghi"><i class="fa fa-calendar-times-o"></i> Cài đặt ngày nghỉ</a></li>
                                <li><a href="/admincp/center/mau-email"><i class="fa fa-envelope-o"></i> Mẫu Email</a></li>
                                <li><a href="{{ route('ad.center.notification_setting.index') }}"><i class="fa fa-bell-o"></i> Cài đặt gửi mail &amp; thông báo</a></li>
                                <li><a href="/admincp/center/dieu-khoan-chinh-sach"><i class="fa fa-file-text-o"></i> Điều khoản &amp; Chính sách</a></li>
                                <li><a href="/admincp/center/lms-config" title="Kết nối hệ thống học tập (LMS)"><i class="fa fa-plug"></i> Kết nối hệ thống LMS</a></li>
                            </ul>
                        </div>

                    </div>
