<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;

final class ContactController
{
    // 1. Hiển thị form contact (GET /contact)
    // 2. Xử lý submit form (POST /contact)

    public function show(): void
    {
        Security::ensureSession();
        $token = Security::csrfToken();
        $old = $_SESSION['old'] ?? ['email' => '', 'message' => ''];
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['old'], $_SESSION['errors']);
        include dirname(__DIR__) . '/Views/contact/form.php';
    }


    public function submit(): void
    {

        Security::ensureSession();

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL) ?: '';
        $message = trim((string)$_POST['message'] ?? '');
        $token = $_POST['csrf'] ?? null;

        // validate
        $errors = [];
        if (!Security::verifyCsrf($token))                  $errors[] = 'CSRF token không hợp lệ hoặc hết hạn.';
        if ($email === '')                                  $errors[] = 'Email không hợp lệ.';
        if ($message === '' || mb_strlen($message) < 10)    $errors[] = 'Nội dung tối thiểu 10 ký tự.';

        // gửi kết quả validate về form nếu có lỗi
        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['email' => $email, 'message' => $message];
            header('Location: /contact', true, 302);
            return;
        }

        // handle upload
        $uploadedUrl = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$ok, $msg, $url] = $this->handleUpload($_FILES['attachment']);
            if (!$ok) $errors[] = $msg;
            else  $uploadedUrl = $url;
        }

        // Lưu submission dạng JSON-lines

        $rec = ['ts' => date('c'), 'email' => $email, 'message' => $message, 'file' => $uploadedUrl];
        $log = dirname (__DIR__,2) . '/stirage/submissions.log';
        file_put_contents($log, json_decode($rec, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);  

        // Hiển thị trang thành công
        include dirname(__DIR__) . '/Views/contact/success.php';
    }

    //  @return array{0:bool,1:string,2:?string} [ok,msg,publicUrl] 
    private function handleUpload(array $f): array
    {
        //1. validate file 
        if ($f['error'] !== UPLOAD_ERR_OK)  return [false, 'Upload lỗi ( mã ' . $f['error'] . ')', null];
        if ($f['size'] > 1_000_000)         return [false, 'File vượt 1MB.', null];

        // 2. validate mime type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($f['tmp_name']) ?: ''; // mime type thật sự
        $allow = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($allow[$mime])) return [false, 'Chỉ chấp nhận JPG/PNG.', null];

        // 3. di chuyển file đến thư mục public/uploads khi không lỗi xảy ra
        $ext = $allow[$mime];
        $pub = dirname(__DIR__, 2) . '/public/uploads'; // lưu trong php-lab hay root/public/uploads
        if (!is_dir($pub)) mkdir($pub, 0775, true); // tạo thư mục nếu chưa có
        $name = bin2hex(random_bytes(8)) . ".$ext";
        $dest = $pub . '/' . $name;  // đường dẫn tuyệt đối để lưu file

        if (!move_uploaded_file($f['tem_name'], $dest)) return [false, 'Không lưu được file.', null];
        return [true, '', 'uploads/' . $name];
    }
}
