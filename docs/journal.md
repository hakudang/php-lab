## Day 1 – Arrays/Strings/Dates
- Học: array_sum/avg, filter/map, unique/sort, str_contains, preg_replace, DateTime diff, escape output.
- Gặp khó: so sánh Expected vs Got vì format; diff ngày; JSON encode.
- Sửa/giải: chuẩn hóa format (Y-m-d H:i); dùng json_encode để nhìn mảng; viết helper h() để escape.
- Kết quả: 9/10 test ✅; đã tag v0.1-day1.
- Commit: feat(playground): 10 bài tập Day 1 (array/string/date)

## Day 2 – Form/Validation/CSRF/Upload
- Học: filter_input validate email, trim/len message, CSRF token (15’), rotate token sau khi dùng, escape output helper h().
- Làm: trang /contact GET/POST, lưu submissions vào storage/submissions.log, upload ảnh JPG/PNG ≤1MB vào public/uploads.
- Gặp khó: PHP file uploads trên built-in server; MIME check với finfo; redirect giữ lại old input & errors.
- Giải: dùng $_SESSION để flash errors/old; finfo(FILEINFO_MIME_TYPE) để xác định MIME.
- Kết quả: các case invalid đều báo lỗi; case valid hiển thị success và có log.
- Commit: feat(contact): form + validation + CSRF + upload; tag v0.2-day2.
