# 🗄️ DATABASE DOCUMENTATION

> **Stack:** Laravel 12 + MySQL | **Tổng:** 12 bảng nghiệp vụ

---

## ERD Tổng quan

```
users ─────────────────────────────────────────────────┐
  │                                                     │
  ├─< bookmarks >─────────────────────── stories <─────┤
  │                                          │          │
  ├─< reading_histories >─── chapters <──── │          │
  │                              │           │          │
  ├─< chapter_bookmarks >────────┘           │          │
  │                                          │          │
  ├─< story_ratings >────────────────────── ─┤          │
  │                                          │          │
  ├─< story_comments (self-ref) >─────────── ┤          │
  │                                          │          │
  ├─< notifications >                        │          │
  │                                          │          │
  └─< user_reading_settings >          genres >─< story_genre
```

---

## Chi tiết từng bảng

### 1. `users` — Tài khoản người dùng

> Avatar hiển thị qua **Gravatar** (tự sinh từ email, không lưu DB).

| Cột                   | Kiểu                | Ghi chú                    |
| --------------------- | ------------------- | -------------------------- |
| `id`                  | bigint PK           |                            |
| `name`                | varchar(255)        | Tên hiển thị               |
| `email`               | varchar(255) UNIQUE | Đăng nhập + Gravatar       |
| `password`            | varchar(255)        | Bcrypt                     |
| `total_chapters_read` | bigint              | Thống kê Profile           |
| `total_reading_time`  | bigint              | Giây, thống kê Profile     |
| `email_verified_at`   | timestamp NULL      |                            |
| `timestamps`          |                     | `created_at`, `updated_at` |

---

### 2. `genres` — Thể loại truyện

| Cột           | Kiểu                | Ghi chú             |
| ------------- | ------------------- | ------------------- |
| `id`          | bigint PK           |                     |
| `name`        | varchar(100)        | Tên (vd: Tiên Hiệp) |
| `slug`        | varchar(100) UNIQUE | URL friendly        |
| `description` | text NULL           | Mô tả thể loại      |
| `story_count` | int                 | Cache số truyện     |
| `timestamps`  |                     |                     |

---

### 3. `stories` — Bộ truyện ⭐

| Cột               | Kiểu                | Ghi chú                                  |
| ----------------- | ------------------- | ---------------------------------------- |
| `id`              | bigint PK           |                                          |
| `title`           | varchar(255)        | Tên truyện                               |
| `slug`            | varchar(255) UNIQUE | URL (idx)                                |
| `author`          | varchar(150) NULL   | Tác giả                                  |
| `description`     | text NULL           | Mô tả / giới thiệu                       |
| `cover_image`     | varchar(255) NULL   | Đường dẫn ảnh bìa                        |
| `status`          | enum                | `ongoing` / `completed` / `hiatus` (idx) |
| `view_count`      | bigint              | Lượt xem (idx)                           |
| `follow_count`    | bigint              | Số người theo dõi                        |
| `chapter_count`   | int                 | Cache tổng chương                        |
| `comment_count`   | int                 | Cache tổng bình luận                     |
| `rating`          | decimal(3,1)        | Điểm TB (idx)                            |
| `rating_count`    | int                 | Số lượt đánh giá                         |
| `is_featured`     | boolean             | Truyện đề cử (idx)                       |
| `is_hot`          | boolean             | Truyện HOT (idx)                         |
| `last_chapter_at` | timestamp NULL      | Cập nhật chương cuối (idx)               |
| `deleted_at`      | timestamp NULL      | Soft delete                              |
| `timestamps`      |                     |                                          |

---

### 4. `story_genre` — Pivot thể loại ↔ truyện

| Cột        | Kiểu         | Ghi chú      |
| ---------- | ------------ | ------------ |
| `story_id` | FK → stories | PK composite |
| `genre_id` | FK → genres  | PK composite |

---

### 5. `chapters` — Chương truyện ⭐

| Cột              | Kiểu                 | Ghi chú                        |
| ---------------- | -------------------- | ------------------------------ |
| `id`             | bigint PK            |                                |
| `story_id`       | FK → stories (idx)   | Cascade delete                 |
| `chapter_number` | int UNSIGNED         | Số thứ tự (unique per story)   |
| `title`          | varchar(255) NULL    | Tiêu đề chương                 |
| `content`        | longtext             | Nội dung đầy đủ                |
| `word_count`     | int                  | Số từ → ước tính thời gian đọc |
| `view_count`     | bigint               | Lượt xem chương                |
| `is_vip`         | boolean              | Chương VIP/trả phí             |
| `published_at`   | timestamp NULL (idx) | Lên lịch đăng                  |
| `deleted_at`     | timestamp NULL       | Soft delete                    |
| `timestamps`     |                      |                                |

---

### 6. `reading_histories` — Tiến độ đọc ⭐

| Cột                    | Kiểu               | Ghi chú                       |
| ---------------------- | ------------------ | ----------------------------- |
| `id`                   | bigint PK          |                               |
| `user_id`              | FK → users         | Unique(user+story)            |
| `story_id`             | FK → stories       | Unique(user+story)            |
| `chapter_id`           | FK → chapters NULL | Chương đang đọc               |
| `chapter_number`       | int                | Cache số chương (tránh join)  |
| `scroll_position`      | tinyint            | 0–100% vị trí scroll          |
| `reading_time_seconds` | bigint             | Tổng thời gian đọc truyện này |
| `last_read_at`         | timestamp          | Thời điểm đọc gần nhất (idx)  |
| `timestamps`           |                    |                               |

---

### 7. `bookmarks` — Tủ sách / Theo dõi

| Cột          | Kiểu         | Ghi chú            |
| ------------ | ------------ | ------------------ |
| `id`         | bigint PK    |                    |
| `user_id`    | FK → users   | Unique(user+story) |
| `story_id`   | FK → stories | Unique(user+story) |
| `timestamps` |              |                    |

---

### 8. `story_ratings` — Đánh giá sao

| Cột          | Kiểu         | Ghi chú            |
| ------------ | ------------ | ------------------ |
| `id`         | bigint PK    |                    |
| `user_id`    | FK → users   | Unique(user+story) |
| `story_id`   | FK → stories |                    |
| `rating`     | tinyint      | 1–5 sao            |
| `review`     | text NULL    | Nhận xét ngắn      |
| `timestamps` |              |                    |

> Sau khi thêm/sửa/xóa → trigger `stories.recalculateRating()` cập nhật `rating` và `rating_count`.

---

### 9. `story_comments` — Bình luận truyện

| Cột          | Kiểu                     | Ghi chú                                  |
| ------------ | ------------------------ | ---------------------------------------- |
| `id`         | bigint PK                |                                          |
| `user_id`    | FK → users               |                                          |
| `story_id`   | FK → stories             |                                          |
| `parent_id`  | FK → story_comments NULL | NULL = bình luận gốc; có giá trị = reply |
| `content`    | text                     | Nội dung                                 |
| `like_count` | int                      | Cache lượt thích                         |
| `is_hidden`  | boolean                  | Ẩn bởi admin                             |
| `timestamps` |                          |                                          |

---

### 10. `notifications` — Thông báo

| Cột          | Kiểu               | Ghi chú                  |
| ------------ | ------------------ | ------------------------ |
| `id`         | bigint PK          |                          |
| `user_id`    | FK → users         | Người nhận               |
| `type`       | enum               | `new_chapter` / `system` |
| `story_id`   | FK → stories NULL  |                          |
| `chapter_id` | FK → chapters NULL |                          |
| `title`      | varchar(255)       | Tiêu đề thông báo        |
| `body`       | text NULL          | Nội dung chi tiết        |
| `is_read`    | boolean            | Đã đọc chưa              |
| `read_at`    | timestamp NULL     | Thời điểm đọc            |
| `timestamps` |                    |                          |

---

### 11. `user_reading_settings` — Cài đặt đọc truyện

| Cột           | Kiểu              | Ghi chú                      |
| ------------- | ----------------- | ---------------------------- |
| `id`          | bigint PK         |                              |
| `user_id`     | FK → users UNIQUE | 1 user = 1 bộ cài đặt        |
| `font_size`   | tinyint           | Cỡ chữ px (mặc định: 17)     |
| `line_height` | decimal(3,2)      | Khoảng dòng (mặc định: 1.85) |
| `theme`       | enum              | `dark` / `light` / `sepia`   |
| `font_family` | enum              | `default` / `serif` / `mono` |
| `timestamps`  |                   |                              |

---

### 12. `chapter_bookmarks` — Bookmark đoạn trong chương

| Cột          | Kiểu              | Ghi chú                      |
| ------------ | ----------------- | ---------------------------- |
| `id`         | bigint PK         |                              |
| `user_id`    | FK → users        |                              |
| `chapter_id` | FK → chapters     |                              |
| `position`   | tinyint           | Vị trí trong chương (0–100%) |
| `note`       | varchar(500) NULL | Ghi chú của user             |
| `timestamps` |                   |                              |

---

## Quy ước chung

| Quy tắc            | Chi tiết                                                                                                                                 |
| ------------------ | ---------------------------------------------------------------------------------------------------------------------------------------- |
| **Naming**         | `snake_case` cho cột, `PascalCase` cho Model                                                                                             |
| **Xóa mềm**        | `stories`, `chapters` dùng `SoftDeletes`                                                                                                 |
| **Cascade**        | Xóa user → xóa toàn bộ dữ liệu liên quan                                                                                                 |
| **Cache counters** | `view_count`, `follow_count`, `chapter_count`, `comment_count`, `rating` cập nhật qua Event/Observer, **không** tính bằng query realtime |
| **Gravatar**       | Avatar sinh từ `md5(email)` qua Gravatar API                                                                                             |
| **Indexes**        | Đặt trên tất cả cột dùng trong `WHERE`, `ORDER BY` thường xuyên                                                                          |
