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
    $identifier = value('account');
    $email = $_SESSION['phones'][$identifier] ?? strtolower($identifier);
    $account = $_SESSION['accounts'][$email] ?? null;
    $password = $_POST['pass'] ?? '';
    if (!$account || !hash_equals($account['recovery'], hash('sha256', value('code')))) {
        $error = 'معلومات حساب یا کد بازیابی اشتباه است.';
    } elseif (!is_string($password) || !preg_match('/^.{6,}$/uD', $password) || strlen($password) > 72) {
        $error = 'رمز عبور باید حداقل ۶ حرف و حداکثر ۷۲ بایت باشد.';
    } else {
        $_SESSION['accounts'][$email]['password'] = password_hash($password, PASSWORD_DEFAULT);
        unset($_SESSION['signed_in']);
        session_regenerate_id(true);
        header('Location: login.php', true, 303);
        exit;
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>بازیابی رمز عبور | سیران</title>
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
    <span class="particle" style="width:8px;height:8px;left:15%;animation-duration:12s"></span>
    <span class="particle" style="width:6px;height:6px;left:50%;animation-duration:15s;animation-delay:4s"></span>
    <span class="particle" style="width:10px;height:10px;left:80%;animation-duration:13s;animation-delay:7s"></span>

    <div class="card">
      <div class="card-head">
        <img class="logo-img" src="img/logo.jpg" alt="لوگوی سیران" />
        <h1>بازیابی رمز عبور</h1>
        <p>کد بازیابی هنگام ثبت‌نام را وارد کنید</p>
      </div>

      <form id="forgotForm" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <div class="field">
          <input type="text" id="account" name="account" value="<?= old('account') ?>" placeholder=" " required />
          <label for="account">شماره تلفن یا ایمیل</label>
        </div>
        <div class="field">
          <input id="code" name="code" placeholder=" " required />
          <label for="code">کد بازیابی</label>
        </div>
        <div class="field">
          <input id="pass" name="pass" type="password" placeholder=" " minlength="6" required />
          <label for="pass">رمز جدید</label>
        </div>
        <div class="err <?= $error ? 'show' : '' ?>" id="err"><?= $error ?></div>
        <button class="btn" type="submit" id="submit">
          تغییر رمز عبور <span class="spinner"></span>
        </button>
      </form>

      <p class="switch">
        رمز خود را به خاطر آوردید؟ <a href="login.php">بازگشت به ورود</a>
      </p>
      <a class="back" href="index.php">→ بازگشت به صفحه اصلی</a>
    </div>

  </body>
</html>
