<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>ورود | سیران</title>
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

      <form id="loginForm" novalidate>
        <div class="field">
          <input type="text" id="user" placeholder=" " required />
          <label for="user">شماره تلفن یا ایمیل</label>
        </div>
        <div class="field">
          <input type="password" id="pass" placeholder=" " required />
          <label for="pass">رمز عبور</label>
          <button type="button" class="toggle" id="eye" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="err" id="err"></div>
        <div class="row-between">
          <label style="display:flex;gap:6px;align-items:center;cursor:pointer">
            <input type="checkbox" /> مرا به خاطر بسپار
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
      <a class="back" href="index.php">→ بازگشت به صفحه اصلی</a>
    </div>

    <script>
      document.getElementById('eye').onclick = function () {
        const p = document.getElementById('pass');
        p.type = p.type === 'password' ? 'text' : 'password';
        this.textContent = p.type === 'password' ? '👁' : '🙈';
      };

      document.getElementById('loginForm').onsubmit = function (e) {
        e.preventDefault();
        const err = document.getElementById('err');
        const u = document.getElementById('user').value.trim();
        const p = document.getElementById('pass').value;
        if (!u || !p) {
          err.textContent = 'لطفاً شماره/ایمیل و رمز عبور را وارد کنید.';
          err.classList.add('show');
          return;
        }
        err.classList.remove('show');
        const btn = document.getElementById('submit');
        btn.classList.add('loading');
        btn.firstChild.textContent = 'در حال ورود… ';
        setTimeout(() => {
          document.getElementById('loginForm').style.display = 'none';
          document.getElementById('success').classList.add('show');
          setTimeout(() => location.href = 'index.php', 1800);
        }, 1400);
      };
    </script>
  </body>
</html>
