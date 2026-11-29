# Changelog — Center Training Portal

Tất cả thay đổi đáng chú ý của hệ thống Trung tâm Đào tạo (center.ig-sol.com) được ghi nhận tại đây.

---

## [v2.5.0] — 2026-04-12 (Thứ 7)

### 🎥 Live Sessions & Recording Modernization
- **Unified ZoomService** — Gộp 2 service trùng lặp thành 1 duy nhất (multi-account pool + .env fallback)
- **Zoom Cloud Recording** — `auto_recording` giờ configurable thay vì hardcode `none`, hỗ trợ `cloud` recording
- **LiveKit Webhook** — Implement `egress_ended` (auto-save server recording) + `room_finished` (auto-mark session completed)
- **Student Recording Access** — Học viên xem lại bản ghi buổi học (enrollment-verified, local + Zoom cloud)
- **Fix GV upload** — Sửa schema mismatch khi GV upload recording (column names đúng với DB)
- **Portal-aware room** — Room UI tự detect context (admin/GV/SV) cho upload path, leave link, copy link

### 👥 Mentor/TA System (MỚI)
- **Schema** — 3 bảng: `mentor_assignment`, `mentor_notes`, `mentor_messages`
- **Admin** — CRUD phân công Mentor/Trợ giảng, ghi chú tiến độ (4 loại), xem tin nhắn
- **Student** — Xem Mentor được phân công, nhận feedback/mục tiêu, gửi tin nhắn trực tiếp

### 🔗 Unified Login & Lead Conversion
- **Single Sign-In** — Hệ thống đăng nhập thống nhất cho lead và sinh viên, auto-detect chuyển portal
- **Auto-Convert** — Lead tự động chuyển thành sinh viên khi thanh toán (VNPay/MoMo callback + admin xác nhận)
- **LeadConversionService** — Service trung tâm hóa logic chuyển đổi Lead→Student, auto-enroll vào lớp
- **Session Deep-linking** — Auto-upgrade session sang student mode khi lead đã converted
- **Profile Banner** — 4-state banner system (Converted, Pending Payment, Confirmed, New)

### 🗄️ Database Schema
- `table_center_online_session` — Thêm 7 cột: `zoom_meeting_id`, `zoom_account_id`, `meeting_platform`, `trang_thai`, `recording_url`, `actual_start_at`, `actual_end_at`
- `table_center_zoom_accounts` — Bảng quản lý pool tài khoản Zoom
- `table_center_mentor_assignment` — Phân công Mentor/Trợ giảng
- `table_center_mentor_notes` — Ghi chú tiến độ mentor
- `table_center_mentor_messages` — Tin nhắn Mentor ↔ Học viên

### 🐛 Bug Fixes
- Fix redirect loop trên `ptit.ig-sol.com/admincp` cho admin không thuộc center
- Fix CSRF 419 error trên center domain (session domain wildcard)

---

## [v2.4.0] — 2026-04-12 (Thứ 7)

### 🎨 Frontend Modernization (Student Portal)
- **Student Dashboard** — Redesign hoàn toàn: continue learning banner, course cards with progress, learning streak, upcoming schedule
- **Video Player** — Upgrade: speed control, keyboard shortcuts, fullscreen, auto-next countdown, resume position, playlist search
- **Footer** — Thiết kế lại theo chuẩn HOCMAI: newsletter, app download, 5-column grid, social icons, Bo Cong Thuong badge

### 🛒 E-Commerce & Payment
- **Payment Methods** — VNPay, MoMo, ZaloPay QR, Bank Transfer (accordion UI với accepted logos)
- **DB-backed Cart** — Chuyển từ session sang DB (`table_center_cart`), sync khi login
- **Coupon System** — Admin CRUD coupon, AJAX validation trong checkout, apply coupon giảm giá
- **Standalone Orders Page** — Lịch sử đơn hàng đầy đủ

### 📚 E-Learning Features
- **Wishlist** — Toggle yêu thích, trang yêu thích riêng, animated remove, data migration khi convert Lead
- **Reviews & Ratings** — Star rating, review form, edit, rating breakdown chart, admin moderation
- **Course Search/Filter/Sort** — Server-side search, sort (newest/popular/price/rating), status filter
- **E-Learning Sidebar** — New navigation: E-Learning, Bài học, Yêu thích
- **Free Course Enrollment** — Đăng ký miễn phí không qua checkout

### 👤 User Experience
- **Profile Page** — Udemy-style 3-tab (Learning/Orders/Profile)
- **Avatar Upload** — Cloudflare R2 storage với preview
- **/hoc-vien/* URL** — URL alias riêng cho center domain (thay vì /sv/center/*)

---

## [v2.3.0] — 2026-04-11 (Thứ 6)

### 🌐 Multi-Domain Foundation
- **DetectCenterDomain Middleware** — DB-backed domain detection, cached, isolate center portal
- **BlockOnCenter Middleware** — Block university routes khi truy cập từ center.ig-sol.com
- **Adaptive URLs** — Center views dùng `centerBase` variable để tạo URL đúng per domain
- **Login Domain Filter** — Lọc credentials theo domain (center vs university)

### 🏗️ Center Portal Core (Udemy-style)
- **DB Migrations** — `table_center_leads`, `table_center_orders`, `table_center_course_access`, `table_center_cart`
- **Admin Settings** — Center Portal branding tab (color pickers, logo upload)
- **Frontend Layout** — Udemy-style: hero banner, course cards, category sidebar
- **Auth System** — Lead registration, login, profile management
- **E-Commerce Foundation** — Cart, checkout with VietQR, order management
- **Admin Lead Management** — Danh sách leads, chuyển đổi sang sinh viên
- **Admin Order Management** — Xác nhận thanh toán, trạng thái đơn hàng
- **Course Preview** — Locked/unlocked content based on access type

---

## [v2.2.0] — 2026-04-09 ~ 2026-04-10

### 📝 Đề Cương & Khóa Học
- **DSCT Search** — Giao diện tìm kiếm chương trình đào tạo
- **Session Components** — Fix loading session/lesson components
- **Join Lesson** — Nút "Vào học" và "Bài tập sau buổi học"
- **Multiple Programs per Course** — Hỗ trợ nhiều chương trình cho 1 khóa học

### 🐛 Bug Fixes (TNDT / MH)
- Fix popup display & center alignment (nhiều lần)
- Fix video form program assignment
- Fix matching question logic & modal alignment
- Fix subject materials display
- Update Subject display UI & missing fields
