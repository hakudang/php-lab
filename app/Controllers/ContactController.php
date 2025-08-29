<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;

final class ContactController
{
    public function show(): void
    {
        Security::ensureSession();
        $token = Security::csrfToken(); // Sinh CSRF token cho form.
        $old = $_SESSION['old'] ?? ['email' => '', 'message' => '']; // Lấy lại dữ liệu nhập cũ & lỗi (nếu có).
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['old'], $_SESSION['errors']); // Xóa dữ liệu đó khỏi session để tránh hiển thị lại lần sau.
        include dirname(__DIR__)  . '/Views/contact/form.php';
    }

    public function submit(): void
    {
        Security::ensureSession();

        $email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL) ?: '';
        $message = trim((string)($_POST['message'] ?? ''));
        $token   = $_POST['csrf'] ?? null;

        $errors = [];
        if (!Security::verifyCsrf($token))               $errors[] = 'CSRF token không hợp lệ hoặc hết hạn.';
        if ($email === '')                                $errors[] = 'Email không hợp lệ.';
        if ($message === '' || mb_strlen($message) < 10)  $errors[] = 'Nội dung tối thiểu 10 ký tự.';

        $uploadedUrl = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$ok, $msg, $url] = $this->handleUpload($_FILES['attachment']);
            if (!$ok) $errors[] = $msg;
            else $uploadedUrl = $url;
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['email' => $email, 'message' => $message];
            header('Location: /contact', true, 302);
            return;
        }

        // Lưu submission dạng JSON-lines
        $rec = ['ts' => date('c'), 'email' => $email, 'message' => $message, 'file' => $uploadedUrl];
        $log = dirname(__DIR__, 2) . '/storage/submissions.log';
        file_put_contents($log, json_encode($rec, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);

        include dirname(__DIR__) . '/Views/contact/success.php';
    }
    //  @return array{0:bool,1:string,2:?string} [ok,msg,publicUrl] 
    private function handleUpload(array $f): array
    {
        if ($f['error'] !== UPLOAD_ERR_OK)  return [false, 'Upload lỗi (mã ' . $f['error'] . ')', null];
        if ($f['size'] > 1_000_000)         return [false, 'File vượt 1MB.', null];

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($f['tmp_name']) ?: '';
        $allow = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($allow[$mime]))          return [false, 'Chỉ chấp nhận JPG/PNG.', null];

        $ext = $allow[$mime];
        $pub = dirname(__DIR__, 2) . '/public/uploads';
        if (!is_dir($pub)) mkdir($pub, 0775, true);

        $name = bin2hex(random_bytes(8)) . ".$ext";
        $dest = $pub . '/' . $name;
        if (!move_uploaded_file($f['tmp_name'], $dest)) return [false, 'Không lưu được file.', null];

        return [true, '', '/uploads/' . $name];
    }
}
