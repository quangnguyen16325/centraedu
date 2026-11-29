# Refactoring Roadmap: VKU DT Controller Cleanup

This document outlines the remaining work to achieve a "Thin Controller" architecture across the `vku_dt` codebase. Use this as a guide for the next conversation.

## 🎯 Goal
Move all business logic, direct DB queries, and complex data processing from Controllers to their respective Handlers. Controllers should only handle request parsing, validation (via FormRequests or simple checks), and returning responses (JSON/View).

## 📊 Progress Summary
- **Completed or Mostly Refactored:**
  - `RestController` (API) - *[Completed]*
  - `LophocphanController` - *[Completed]*
  - `DangKyTinChiController` - *[Significant progress]*
  - `AdQuanLySvController` - *[Significant progress]*
  - `HocPhiController` - *[Completed]*
  - `SinhvienController` - *[Completed]*

## 📝 Remaining High-Priority Tasks (By File Size & Complexity)

### 1. `LophocphanDoAnController.php` (Admin)
- **Size:** ~46 KB
- **Status:** Critical. Contains complex logic for Project/Thesis management.
- **Action Items:**
  - Create `LophocphanDoAnHandler`.
  - Move project registration, approval, and grading logic.
  - Move Excel export logic to Blade views (similar to `LophocphanController`).

### 2. `DeCuongChiTietController.php` (Admin)
- **Size:** ~32 KB
- **Status:** High. Likely contains heavy string manipulation and document handling.
- **Action Items:**
  - Create `DeCuongChiTietHandler`.
  - Move syllabus parsing, saving, and versioning logic.
  - Check for duplication with `DeCuongChiTiet.php` (model/logic mix?).

### 3. `CacheController.php` (Admin)
- **Size:** ~28 KB
- **Status:** High. Handles system caching.
- **Action Items:**
  - Move cache invalidation and regeneration logic to `CacheHandler`.
  - Ensure it uses the new `CacheHandler` instead of inline logic.

### 4. `KhaoSatController.php` (Admin)
- **Size:** ~22 KB
- **Status:** Medium-High. Survey data processing.
- **Action Items:**
  - Create `KhaoSatHandler`.
  - Move statistics calculation and report generation.

### 5. `KhungChuongTrinhController.php` (Admin)
- **Size:** ~17 KB
- **Status:** Medium. Curriculum management.
- **Action Items:**
  - Create `KhungChuongTrinhHandler`.
  - Move curriculum import/export and validation logic.

### 6. `AutoController.php` (Admin)
- **Size:** ~11 KB
- **Status:** Medium. Automated tasks/Cron jobs.
- **Action Items:**
  - Review if it contains business logic or just dispatching. Move logic to suitable Handlers (e.g., `CronHandler`).

## 🛠️ General Refactoring Checklist (For Each Controller)
1.  **Analyze**: Read the Controller to identify business logic blocks.
2.  **Create Handler**: Create/Update `[Name]Handler.php` in `app/Http/Handlers/[Namespace]`.
3.  **Migrate Logic**: Move code to Handler methods.
    -   *Tip:* Pass necessary IDs/Data, return arrays/objects.
    -   *Tip:* Keep `request()` dependency low in Handlers if possible (pass explicit params).
4.  **View Cleanup**: If the controller generates HTML strings (e.g., for Excel/Print), move this to Blade views.
5.  **Validation**: Ensure input validation happens before calling the Handler (or use FormRequests).
6.  **Verify**: Run `php -l` and manual checks.

## 🚀 Recommended Next Step
Start the new conversation with:
> "Refactor `LophocphanDoAnController` following the thin controller pattern."
