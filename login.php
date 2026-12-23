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

$identifier = $post ? value('user') : ($_SESSION['remember'] ?? '');
if ($post && isset($_POST['logout'])) {
    unset($_SESSION['signed_in'], $_SESSION['manager'], $_SESSION['office']);
    session_regenerate_id(true);
    header('Location: index.php', true, 303);
    exit;
}
if ($post) {
    $managerHash = getenv('SAIRAN_MANAGER_HASH');
    if (!$managerHash && is_file(__DIR__ . '/config.local.php')) {
        $managerHash = require __DIR__ . '/config.local.php';
    }
    if ($identifier === 'manager' && $managerHash && is_string($_POST['pass'] ?? null)
        && password_verify($_POST['pass'], $managerHash)) {
        session_regenerate_id(true);
        $_SESSION['signed_in'] = 'manager';
        $_SESSION['manager'] = true;
        $_SESSION['remember'] = isset($_POST['remember']) ? $identifier : '';
        header('Location: dashboard.php', true, 303);
        exit;
    }
    $email = $_SESSION['phones'][$identifier] ?? strtolower($identifier);
    $account = $_SESSION['accounts'][$email] ?? null;
    if ($account && is_string($_POST['pass'] ?? null) &&
        password_verify($_POST['pass'], $account['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['manager'], $_SESSION['office']);
        $_SESSION['signed_in'] = $email;
        $_SESSION['remember'] = isset($_POST['remember']) ? $identifier : '';
        header('Location: index.php', true, 303);
        exit;
    }
    $error = 'مشخصات ورود یا رمز عبور اشتباه است.';
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>ورود | سیران</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="dashboard/font.css" />
    <link rel="stylesheet" href="auth.css" />
  </head>
  <body>
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div class="blob b3"></div>
    <span class="particle" style="width:8px;height:8px;left:12%;animation-duration:11s;animation-delay:0s"></span>
    <span class="particle" style="width:5px;height:5px;left:28%;animation-duration:14s;animation-delay:3s"></span>
    <span class="particle" style="width:10px;height:10px;left:55%;animation-duration:12s;animation-delay:6s"></span>
    <span class="particle" style="width:6px;height:6px;left:72%;animation-duration:15s;animation-delay:1.5s"></span>
    <span class="particle" style="width:7px;height:7px;left:88%;animation-duration:13s;animation-delay:8s"></span>

    <div class="card">
      <div class="card-head">
        <img class="logo-img" src="img/logo.jpg" alt="لوگوی آژآنس مسافرتی سیران" />
        <h1>خوش آمدید</h1>
        <p>برای ادامه، وارد حساب کاربری خود شوید</p>
      </div>

      <?php if (isset($_SESSION['signed_in'])): ?>
      <?php if (!empty($_SESSION['manager'])): ?>
      <p class="switch"><a href="dashboard.php">ورود به داشبورد مدیریت</a></p>
      <?php endif ?>
      <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <button class="btn" name="logout" value="1">خروج از حساب</button>
      </form>
      <?php else: ?>
      <form id="loginForm" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <div class="field">
          <input type="text" id="user" name="user" value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>" placeholder=" " required />
          <label for="user">ایمیل، شماره تلفن یا نام کاربری</label>
        </div>
        <div class="field">
          <input type="password" id="pass" name="pass" placeholder=" " required />
          <label for="pass">رمز عبور</label>
          <button type="button" class="toggle" id="eye" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="err <?= $error ? 'show' : '' ?>" id="err"><?= $error ?></div>
        <div class="row-between">
          <label style="display:flex;gap:6px;align-items:center;cursor:pointer">
            <input type="checkbox" name="remember" /> مرا به خاطر بسپار
          </label>
          <a href="forgot.php">رمز عبور را فراموش کرده‌اید؟</a>
        </div>
        <button class="btn" type="submit" id="submit">
          ورود به حساب <span class="spinner"></span>
        </button>
      </form>

      <div class="success" id="success">
        <div class="tick">✓</div>
        <b>ورود موفق!</b>
        <small>در حال انتقال به صفحه اصلی…</small>
      </div>

      <p class="switch">
        حساب کاربری ندارید؟ <a href="signup.php">ثبت‌نام کنید</a>
      </p>
      <?php endif ?>
      <a class="back" href="index.php">→ بازگشت به صفحه اصلی</a>
    </div>

    <script>
      if (document.getElementById('eye')) document.getElementById('eye').onclick = function () {
        const p = document.getElementById('pass');
        p.type = p.type === 'password' ? 'text' : 'password';
        this.textContent = p.type === 'password' ? '👁' : '🙈';
      };

    </script>
  </body>
</html>
