<?php
use App\Core\Security;
$h = fn($s) => Security::h((string)$s);
?>
<!doctype html><meta charset="utf-8">
<h1>Đã nhận liên hệ</h1>
<p>Email: <strong><?= $h($email) ?></strong></p>
<p>Nội dung:</p>
<pre><?= $h($message) ?></pre>
<?php if ($uploadedUrl): ?>
  <p>File: <a href="<?= $h($uploadedUrl) ?>" target="_blank">Xem đính kèm</a></p>
<?php endif; ?>
<p><a href="/contact">Gửi thêm</a> · <a href="/">Home</a></p>
