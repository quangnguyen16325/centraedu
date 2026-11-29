# Hệ Thống Quản Lý Đào Tạo VKU

Hệ thống quản lý đào tạo tín chỉ toàn diện cho Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn (VKU).

## 📋 Mục Lục

- [Giới Thiệu](#giới-thiệu)
- [Cấu Trúc Dự Án](#cấu-trúc-dự-án)
- [Tính Năng Chính](#tính-năng-chính)
- [Yêu Cầu Hệ Thống](#yêu-cầu-hệ-thống)
- [Cài Đặt](#cài-đặt)
- [Cấu Hình Cache](#cấu-hình-cache)
- [Công Nghệ Sử Dụng](#công-nghệ-sử-dụng)

---

## 🎯 Giới Thiệu

Hệ thống quản lý đào tạo VKU là một nền tảng web toàn diện được xây dựng trên Laravel Framework, hỗ trợ quản lý toàn bộ quy trình đào tạo tín chỉ từ đăng ký học phần, quản lý điểm, đến tốt nghiệp.

## 📁 Cấu Trúc Dự Án

```
vku_dt/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/          # Quản trị hệ thống
│   │       ├── SV/             # Sinh viên
│   │       ├── GV/             # Giảng viên
│   │       ├── GVCN/           # Giảng viên chủ nhiệm
│   │       ├── CTSV/           # Công tác sinh viên
│   │       ├── KhaoThi/        # Khảo thí
│   │       ├── TaiVu/          # Tài vụ
│   │       ├── CSVC/           # Cơ sở vật chất
│   │       ├── Khoa/           # Khoa
│   │       ├── PhuHuynh/       # Phụ huynh
│   │       └── Auth/           # Xác thực
│   ├── Email/                  # Email templates
│   └── Models/                 # Database models
├── config/                     # Cấu hình ứng dụng
├── database/                   # Migrations & Seeds
├── public/                     # Assets công khai
├── resources/
│   └── views/                  # Blade templates
├── routes/
│   └── web.php                 # Định tuyến web
├── storage/                    # File lưu trữ
└── vendor/                     # Dependencies
```

## ✨ Tính Năng Chính

### 🎓 Dành cho Sinh Viên (SV)

#### Quản Lý Học Tập
- **Đăng ký tín chỉ**: Đăng ký học phần theo học kỳ, xem lịch sử đăng ký
- **Xem điểm**: Tra cứu điểm từng học phần, điểm tích lũy
- **Thời khóa biểu**: Xem lịch học, lịch thi cá nhân
- **Tiến độ học tập**: Theo dõi học phần đã học, còn lại, tiến độ hoàn thành
- **Đồ án**: Đăng ký, nộp đề cương, báo cáo đồ án

#### Quản Lý Hồ Sơ
- **Hồ sơ cá nhân**: Xem, chỉnh sửa thông tin, upload ảnh
- **Lý lịch**: Xuất PDF lý lịch sinh viên
- **Tạm trú**: Đăng ký, quản lý thông tin tạm trú
- **CV**: Tạo và quản lý CV cá nhân

#### Thủ Tục Hành Chính
- **Thủ tục một cửa**: Nộp đơn, theo dõi hồ sơ trực tuyến
- **Học phí**: Tra cứu công nợ, xác nhận học, xuất hóa đơn

#### Đánh Giá & Khảo Sát
- **Đánh giá rèn luyện**: Tự đánh giá, xem kết quả rèn luyện
- **Khảo sát**: Khảo sát môn học, khảo sát việc làm
- **Đăng ký chuyên ngành**: Đăng ký nguyện vọng chuyên ngành

#### Hoạt Động Lớp
- **Họp lớp**: Tham gia, xem biên bản họp lớp
- **Ban cán sự**: Quản lý hoạt động ban cán sự lớp

---

### 👨‍🏫 Dành cho Giảng Viên (GV)

#### Quản Lý Giảng Dạy
- **Lớp học phần**: Xem danh sách lớp phận công
- **Điểm danh**: Điểm danh sinh viên, xem tổng hợp điểm danh
- **Nhập điểm**: Nhập điểm giữa kỳ, cuối kỳ, hoãn thi
- **Nội dung giảng dạy**: Cập nhật lịch trình, nội dung giảng dạy
- **Thời khóa biểu**: Xem lịch giảng dạy cá nhân

#### Quản Lý Đồ Án
- **Hướng dẫn đồ án**: Quản lý sinh viên, duyệt đề cương
- **Chấm điểm**: Nhập điểm đồ án, hội đồng bảo vệ
- **Phản biện**: Nhập kết quả phản biện

#### Báo Nghỉ & Dạy Bù
- **Báo nghỉ**: Đăng ký nghỉ dạy, tìm phòng trống
- **Dạy bù**: Đăng ký lịch dạy bù, tăng cường
- **Theo dõi đơn**: Xem trạng thái đơn từ

#### Nghiên Cứu Khoa Học (NCKH)
- **Đề tài NCKH**: Đăng ký, quản lý đề tài nghiên cứu
- **Hoạt động NCKH**: Cập nhật hoạt động khoa học
- **Thống kê**: Xem thống kê NCKH cá nhân

#### Khảo Sát & Đánh Giá
- **Khảo sát học phần**: Xem kết quả khảo sát từ sinh viên
- **Thống kê giờ giảng**: Theo dõi giờ giảng thực tế

---

### 👔 Dành cho Giảng Viên Chủ Nhiệm (GVCN)

#### Quản Lý Lớp Sinh Hoạt
- **Danh sách lớp**: Xem thông tin sinh viên lớp chủ nhiệm
- **Điểm**: Xem điểm từng sinh viên
- **Học phí**: Theo dõi công nợ học phí lớp
- **Ban cán sự**: Quản lý, bổ nhiệm ban cán sự

#### Xét Học Vụ
- **Cảnh báo học vụ**: Xét cảnh báo theo kỳ, tích lũy
- **Tích lũy yếu**: Danh sách sinh viên tích lũy yếu

#### Cố Vấn Học Tập
- **Đăng ký khối lượng**: Xác nhận đăng ký học phần
- **Xuất danh sách**: Export danh sách lớp, lý lịch

#### Đánh Giá Rèn Luyện
- **Nhận xét**: Nhận xét sinh viên
- **Duyệt điểm**: Duyệt điểm rèn luyện

#### Họp Lớp
- **Lập biên bản**: Tạo, sửa biên bản họp lớp
- **Duyệt**: Duyệt biên bản, phản hồi

---

### 🏛️ Dành cho Công Tác Sinh Viên (CTSV)

#### Quản Lý Sinh Viên
- **Danh sách**: Xem, tìm kiếm sinh viên
- **Hồ sơ**: Chỉnh sửa thông tin cá nhân, tạm trú
- **Ảnh**: Duyệt ảnh sinh viên
- **Khen thưởng - Kỷ luật**: Quản lý khen thưởng, kỷ luật

#### Quản Lý Lớp
- **Danh sách lớp**: Xem thông tin các lớp
- **Ban cán sự**: Bổ nhiệm, quản lý ban cán sự
- **Điểm rèn luyện**: Xem, thống kê điểm rèn luyện

#### Đánh Giá Rèn Luyện
- **Mẫu tiêu chí**: Quản lý mẫu đánh giá
- **Đợt đánh giá**: Tạo, quản lý đợt đánh giá
- **Import Excel**: Nhập điểm rèn luyện hàng loạt
- **Thống kê**: Báo cáo, thống kê theo lớp, khoa

#### Thủ Tục Một Cửa
- **Mẫu đơn**: Tạo, quản lý mẫu đơn
- **Hồ sơ**: Tiếp nhận, xử lý, chuyển tiếp hồ sơ
- **Dashboard**: Theo dõi trạng thái hồ sơ

#### Họp Lớp
- **Danh sách biên bản**: Xem biên bản các lớp
- **Phản hồi**: Phản hồi biên bản họp lớp
- **Duyệt**: Duyệt biên bản các cấp
- **Nội dung dự kiến**: Quản lý nội dung họp

#### Sự Kiện
- **Quản lý sự kiện**: Tạo, quản lý sự kiện sinh viên

---

### 🔧 Dành cho Quản Trị Viên (Admin)

#### Quản Lý Học Vụ

**Lớp Học Phần**
- **Danh sách**: Xem, tìm kiếm lớp học phần
- **Thêm/Sửa/Xóa**: Quản lý lớp học phần
- **Sinh viên**: Thêm, xóa, chuyển sinh viên
- **Trọng số**: Cấu hình trọng số điểm
- **Thời khóa biểu**: Quản lý lịch học, phòng học

**Đăng Ký Tín Chỉ**
- **Đợt đăng ký**: Tạo, quản lý đợt đăng ký
- **Phân luồng**: Cân đối server đăng ký
- **Xác nhận học**: Xác nhận khối lượng đăng ký
- **Thống kê**: Báo cáo đăng ký, sinh viên chưa đăng ký
- **Kiểm tra**: Kiểm tra trùng lịch, roadmap

**Lớp Đồ Án**
- **Quản lý**: Thêm, sửa lớp đồ án
- **Hội đồng**: Tạo hội đồng bảo vệ, phân công
- **Đợt bảo vệ**: Quản lý đợt bảo vệ
- **Điểm**: Nhập, xem điểm hội đồng
- **Sổ khớp**: Khóa/mở sổ khớp điểm

**Điểm Danh**
- **Theo tuần**: Xem điểm danh theo tuần
- **Sinh viên vắng**: Danh sách sinh viên vắng
- **Tổng hợp**: Thống kê điểm danh

**In Danh Sách Thi**
- **Chọn bảng điểm**: Tạo danh sách thi
- **In**: Xuất danh sách thi
- **Rút/Xóa**: Quản lý danh sách

#### Quản Lý Chương Trình Đào Tạo

**Khung Chương Trình**
- **Danh sách**: Xem chương trình đào tạo
- **Thêm/Sửa**: Quản lý khung chương trình
- **Học phần**: Quản lý học phần trong khung
- **Khối lượng kiến thức**: Quản lý khối lượng

**Đề Cương Chi Tiết**
- **Thêm/Sửa**: Quản lý đề cương
- **CLO/PLO/PO/PI**: Quản lý chuẩn đầu ra
- **Ma trận liên kết**: Xem ma trận PLO-PI-CLO
- **Nhân bản**: Sao chép đề cương

**Học Phần**
- **Danh sách**: Quản lý học phần
- **Thêm/Sửa**: Cập nhật thông tin học phần
- **Nội dung giảng dạy**: Quản lý nội dung

#### Quản Lý Nhân Sự

**Giảng Viên**
- **Danh sách**: Xem danh sách giảng viên
- **Thêm/Sửa**: Quản lý thông tin giảng viên
- **Chức năng nhiệm vụ**: Phân công nhiệm vụ

**Lớp Sinh Hoạt**
- **Danh sách**: Quản lý lớp sinh hoạt
- **Thêm/Sửa**: Cập nhật thông tin lớp
- **GVCN**: Phân công giảng viên chủ nhiệm

**Đơn Vị**
- **Danh sách**: Quản lý đơn vị, khoa
- **Thêm/Sửa**: Cập nhật thông tin đơn vị

#### Quản Lý Tài Vụ

**Học Phí**
- **Thu học phí**: Nhập biên lai thu
- **Xuất hóa đơn**: Tạo hóa đơn điện tử
- **Thống kê**: Báo cáo thu, nợ học phí
- **Miễn giảm**: Quản lý miễn giảm học phí
- **Gia hạn**: Quản lý gia hạn nộp học phí
- **Đơn giá**: Cấu hình đơn giá tín chỉ

**Trực Trắc**
- **Kiểm tra**: Phát hiện sai sót dữ liệu
- **Khắc phục**: Xử lý trực trắc

#### Xét Học Vụ & Tốt Nghiệp

**Xét Học Vụ**
- **Cảnh báo**: Xét cảnh báo học vụ theo kỳ
- **Tích lũy**: Xét tích lũy yếu, kém

**Xét Tốt Nghiệp**
- **Danh sách**: Xem sinh viên đủ điều kiện
- **Kiểm tra**: Kiểm tra số tín chỉ
- **Chứng chỉ**: Quản lý chứng chỉ ngoại ngữ, tin học
- **Bảng điểm**: Xuất bảng điểm tốt nghiệp

**Hoãn Thi**
- **Danh sách**: Quản lý sinh viên hoãn thi
- **Cập nhật**: Cập nhật trạng thái hoãn thi

#### Báo Nghỉ Dạy Bù
- **Danh sách**: Xem đơn báo nghỉ, dạy bù
- **Ghi nhận**: Duyệt, ghi nhận đơn
- **Thống kê**: Báo cáo nghỉ dạy, dạy bù
- **Tìm lịch trống**: Hỗ trợ tìm phòng, lịch trống

#### E-learning
- **Danh sách**: Xem lớp e-learning
- **Mapping**: Đồng bộ với hệ thống Moodle
- **Cập nhật**: Cập nhật giảng viên, sinh viên

#### Khảo Sát
- **Mẫu khảo sát**: Tạo, quản lý mẫu khảo sát
- **Khảo sát học phần**: Khảo sát đánh giá giảng viên
- **Khảo sát mở lớp**: Khảo sát nhu cầu học
- **Khảo sát học ghép**: Khảo sát học ghép lớp
- **Báo cáo**: Thống kê kết quả khảo sát

#### Thống Kê & Báo Cáo
- **Quy mô**: Thống kê quy mô đào tạo
- **Kết quả**: Báo cáo kết quả học tập
- **Giờ giảng**: Thống kê giờ giảng giảng viên
- **Thời khóa biểu**: Xem TKB toàn trường

#### Quản Lý Nội Dung (CMS)
- **Tin tức**: Đăng, quản lý tin tức
- **Thông báo**: Quản lý thông báo

#### Cache & Tối Ưu
- **Cache**: Tạo cache dữ liệu
- **Backup**: Sao lưu điểm

---

### 🏢 Dành cho Khoa

#### Quản Lý Lớp Học Phần
- **Danh sách**: Xem lớp học phần của khoa
- **Điểm danh**: Theo dõi điểm danh

#### Sinh Viên
- **Sinh viên vắng**: Danh sách sinh viên vắng học

---

### 👨‍👩‍👧 Dành cho Phụ Huynh

#### Theo Dõi Con Em
- **Đăng nhập**: Đăng nhập bằng mã SV và CCCD
- **Xem điểm**: Xem điểm học tập con em
- **Học phí**: Theo dõi công nợ học phí

---

### 🏗️ Dành cho Cơ Sở Vật Chất (CSVC)

#### Quản Lý Phòng Học
- **Thống kê**: Thống kê phòng học
- **Danh sách**: Quản lý phòng theo tòa nhà
- **Thiết bị**: Danh mục thiết bị phòng học

---

### 🎓 Dành cho Khảo Thí

#### Quản Lý Đề Cương
- **Chương trình đào tạo**: Xem khung chương trình
- **Đề cương**: Quản lý đề cương chi tiết

#### Sổ Khớp
- **Khóa/Mở**: Khóa mở sổ khớp điểm

---

## 🔧 Yêu Cầu Hệ Thống

- **PHP**: >= 7.4
- **Laravel**: 5.x
- **Database**: MySQL/MariaDB
- **Web Server**: Apache/Nginx
- **Composer**: Latest version
- **Node.js & NPM**: Cho asset compilation

## 📦 Cài Đặt

### 1. Clone Repository

```bash
git clone <repository-url>
cd vku_dt
```

### 2. Cài Đặt Dependencies

```bash
composer install
npm install
```

### 3. Cấu Hình Environment

```bash
cp .env.example .env
```

Chỉnh sửa file `.env` với thông tin database và cấu hình khác:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vku_daotao
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Chạy Migration

```bash
php artisan migrate
```

### 6. Build Assets

```bash
npm run dev
# hoặc cho production
npm run production
```

### 7. Chạy Scheduler & Queue Worker

Email kết quả thi thử được gửi qua queue `exam-mail` (connection `exam_mail`, bảng `jobs`). Worker được scheduler gọi mỗi phút, nên local cần mở thêm một terminal:

```bash
php artisan schedule:work
# hoặc chỉ chạy worker gửi mail
php artisan queue:work exam_mail --queue=exam-mail
```

Task Scheduler / Cronjob linux chạy `php artisan schedule:run` mỗi phút. Muốn gửi mail đồng bộ ngay trong request thì đặt `EXAM_MAIL_QUEUE_CONNECTION=sync`.

## 🚀 Cấu Hình Cache

### Quy Trình Cache Khi Triển Khai Site Mới

Khi triển khai hệ thống lên một site mới, cần thực hiện cache theo thứ tự sau:

#### 1. Xóa Cache Cũ

```bash
php artisan cache:clear
```

#### 2. Tạo Cache Theo Thứ Tự

Truy cập các URL sau theo đúng thứ tự:

```
1. https://localhost/admincp/cache
2. https://localhost/admincp/cache-option
3. https://localhost/admincp/cache-home
4. https://localhost/admincp/cache-tkb
5. https://localhost/admincp/cache-siso
6. https://localhost/admincp/cache-all?dangkytinchi=true
7. https://localhost/admincp/cache-all
```

**Lưu ý**: 
- Phải thực hiện theo đúng thứ tự trên
- Đợi mỗi bước hoàn thành trước khi chuyển sang bước tiếp theo
- Bước 6 phải có tham số `dangkytinchi=true`
- Bước 7 (cache-all) phải thực hiện sau cùng

## 🛠️ Công Nghệ Sử Dụng

### Backend
- **Framework**: Laravel 5.x
- **Language**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel Auth + Social Login

### Frontend
- **Template Engine**: Blade
- **CSS Framework**: Bootstrap
- **JavaScript**: jQuery, Ajax
- **Build Tool**: Laravel Mix

### Third-party Services
- **Email**: SMTP/Mailgun
- **File Storage**: Local/Cloud Storage
- **E-learning Integration**: Moodle API
- **Payment**: Bank Integration

### 📹 Phòng Học Trực Tuyến (WebRTC Classroom)

#### Tính Năng
- **LiveKit Cloud** (WebRTC): Phòng học riêng cho mỗi lớp, không phụ thuộc Zoom/Google Meet
- **Dual Camera**: GV + HV video song song
- **Screen Share**: Chia sẻ màn hình bài giảng
- **PDF Slide Viewer**: Trình chiếu slide + live cursor đồng bộ realtime
- **Chat**: Tin nhắn realtime qua DataChannel
- **Recording**: Ghi hình buổi học, lưu Local hoặc Google Drive Education
- **Cấu hình per class**: Mỗi lớp có phòng học riêng với cấu hình riêng

#### Cấu Hình `.env`
```env
LIVEKIT_HOST=wss://your-project.livekit.cloud
LIVEKIT_API_KEY=
LIVEKIT_API_SECRET=
CLASSROOM_STORAGE=local
GOOGLE_SERVICE_ACCOUNT_JSON=storage/app/google-service-account.json
GOOGLE_DRIVE_FOLDER_ID=
```

---

## 📞 Liên Hệ & Hỗ Trợ

- **Website**: https://vku.udn.vn
- **Email**: daotao@vku.udn.vn

---

## 📄 License

Hệ thống được phát triển bởi Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn (VKU).

---

**Phiên bản**: 2.1 — WebRTC Classroom
**Cập nhật**: 2026-04-04
