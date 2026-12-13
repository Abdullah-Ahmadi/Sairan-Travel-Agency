<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('صفحه را تازه کنید و دوباره تلاش کنید.');
}

$error = '';
function value($key) {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
function old($key) {
    return htmlspecialchars(value($key), ENT_QUOTES, 'UTF-8');
}

if ($post) {
    $email = strtolower(value('email'));
    $phone = value('phone');
    $password = $_POST['pass'] ?? '';
    if (!value('name') || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[+]?[0-9]{7,15}$/D', $phone)) {
        $error = 'نام، ایمیل و شماره تماس معتبر وارد کنید.';
    } elseif (!is_string($password) || !preg_match('/^.{6,}$/uD', $password) || strlen($password) > 72) {
        $error = 'رمز عبور باید حداقل ۶ حرف و حداکثر ۷۲ بایت باشد.';
    } elseif ($password !== ($_POST['pass2'] ?? '')) {
        $error = 'رمز عبور و تکرار آن یکسان نیستند.';
    } elseif (isset($_SESSION['accounts'][$email]) || isset($_SESSION['phones'][$phone])) {
        $error = 'این ایمیل یا شماره قبلاً ثبت شده است.';
    } elseif (count($_SESSION['accounts'] ?? []) >= 10) {
        $error = 'ظرفیت حساب‌های این نشست تکمیل است.';
    } else {
        $code = bin2hex(random_bytes(8));
        $_SESSION['accounts'][$email] = [
            'name' => value('name'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'recovery' => hash('sha256', $code),
        ];
        $_SESSION['phones'][$phone] = $email;
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>ثبت‌نام | سیران</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="auth.css" />
  </head>
  <body>
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div class="blob b3"></div>
    <span class="particle" style="width:8px;height:8px;left:15%;animation-duration:12s;animation-delay:2s"></span>
    <span class="particle" style="width:5px;height:5px;left:40%;animation-duration:15s;animation-delay:5s"></span>
    <span class="particle" style="width:10px;height:10px;left:65%;animation-duration:11s;animation-delay:0s"></span>
    <span class="particle" style="width:6px;height:6px;left:85%;animation-duration:14s;animation-delay:7s"></span>

    <div class="card">
      <div class="card-head">
        <img class="logo-img" src="img/logo.jpg" alt="لوگوی آژآنس مسافرتی سیران" />
        <h1>ساخت حساب کاربری</h1>
        <p>همین حالا به آژآنس مسافرتی سیران بپیوندید</p>
      </div>

      <?php if (!isset($code)): ?>
      <form id="signupForm" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <div class="field">
          <input type="text" id="name" name="name" value="<?= old('name') ?>" placeholder=" " required />
          <label for="name">نام و نام خانوادگی</label>
        </div>
        <div class="field">
          <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>" placeholder=" " required />
          <label for="phone">شماره تلفن</label>
        </div>
        <div class="field">
          <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder=" " required />
          <label for="email">آدرس ایمیل</label>
        </div>
        <div class="field">
          <input type="password" id="pass" name="pass" placeholder=" " required />
          <label for="pass">رمز عبور</label>
          <button type="button" class="toggle" data-target="pass" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="strength" id="strength">
          <span></span><span></span><span></span>
        </div>
        <div class="field">
          <input type="password" id="pass2" name="pass2" placeholder=" " required />
          <label for="pass2">تکرار رمز عبور</label>
          <button type="button" class="toggle" data-target="pass2" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="err <?= $error ? 'show' : '' ?>" id="err"><?= $error ?></div>
        <button class="btn" type="submit" id="submit">
          ثبت‌نام <span class="spinner"></span>
        </button>
      </form>

      <?php else: ?>
      <div class="success show" id="success">
        <div class="tick">✓</div>
        <b>ثبت‌نام موفق!</b>
        <small>حساب فقط در همین نشست مرورگر فعال است. کد بازیابی را یادداشت کنید:
        <strong dir="ltr"><?= $code ?></strong></small>
      </div>

      <?php endif ?>
      <p class="switch">
        قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php">وارد شوید</a>
      </p>
      <a class="back" href="index.php">→ بازگشت به صفحه اصلی</a>
    </div>

    <script>
      document.querySelectorAll('.toggle').forEach(btn => {
        btn.onclick = function () {
          const p = document.getElementById(this.dataset.target);
          p.type = p.type === 'password' ? 'text' : 'password';
          this.textContent = p.type === 'password' ? '👁' : '🙈';
        };
      });

      const pass = document.getElementById('pass');
      const bars = document.querySelectorAll('#strength span');
      if (pass) pass.oninput = () => {
        const v = pass.value, s =
          (/[a-zA-Z]/.test(v) ? 1 : 0) + (/\d/.test(v) ? 1 : 0) +
          (v.length >= 8 ? 1 : 0) + (/[^a-zA-Z0-9]/.test(v) ? 1 : 0);
        bars.forEach((b, i) => {
          b.className = i < Math.min(s, 3) ? 'on' + (i + 1) : '';
        });
      };

    </script>
  </body>
</html>
