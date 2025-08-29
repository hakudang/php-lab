<?php
use App\Core\Security;
$h = fn($s) => Security::h((string)$s);
?>
<!doctype html><meta charset="utf-8">
<h1>Contact</h1>

<?php if (!empty($errors)): ?>
  <div style="color:#b00020">
    <strong>Lỗi:</strong>
    <ul><?php foreach ($errors as $e) echo '<li>'.$h($e).'</li>'; ?></ul>
  </div>
<?php endif; ?>

<form method="post" action="/contact" enctype="multipart/form-data" novalidate>
  <input type="hidden" name="csrf" value="<?= $h($token) ?>">
  <p>
    <label>Email:<br>
      <input name="email" type="email" required value="<?= $h($old['email'] ?? '') ?>">
    </label>
  </p>
  <p>
    <label>Nội dung (≥10 ký tự):<br>
      <textarea name="message" rows="5" required><?= $h($old['message'] ?? '') ?></textarea>
    </label>
  </p>
  <p>
    <label>Đính kèm (JPG/PNG, ≤1MB):<br>
      <input type="file" name="attachment" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
    </label>
  </p>
  <button>Gửi</button>
</form>
<p><a href="/">← Home</a></p>
