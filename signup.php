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

      <form id="signupForm" novalidate>
        <div class="field">
          <input type="text" id="name" placeholder=" " required />
          <label for="name">نام و نام خانوادگی</label>
        </div>
        <div class="field">
          <input type="tel" id="phone" placeholder=" " required />
          <label for="phone">شماره تلفن</label>
        </div>
        <div class="field">
          <input type="email" id="email" placeholder=" " required />
          <label for="email">آدرس ایمیل</label>
        </div>
        <div class="field">
          <input type="password" id="pass" placeholder=" " required />
          <label for="pass">رمز عبور</label>
          <button type="button" class="toggle" data-target="pass" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="strength" id="strength">
          <span></span><span></span><span></span>
        </div>
        <div class="field">
          <input type="password" id="pass2" placeholder=" " required />
          <label for="pass2">تکرار رمز عبور</label>
          <button type="button" class="toggle" data-target="pass2" aria-label="نمایش رمز">👁</button>
        </div>
        <div class="err" id="err"></div>
        <button class="btn" type="submit" id="submit">
          ثبت‌نام <span class="spinner"></span>
        </button>
      </form>

      <div class="success" id="success">
        <div class="tick">✓</div>
        <b>ثبت‌نام موفق!</b>
        <small>حساب شما ساخته شد. خوش آمدید!</small>
      </div>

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
      pass.oninput = () => {
        const v = pass.value, s =
          (/[a-zA-Z]/.test(v) ? 1 : 0) + (/\d/.test(v) ? 1 : 0) +
          (v.length >= 8 ? 1 : 0) + (/[^a-zA-Z0-9]/.test(v) ? 1 : 0);
        bars.forEach((b, i) => {
          b.className = i < Math.min(s, 3) ? 'on' + (i + 1) : '';
        });
      };

      document.getElementById('signupForm').onsubmit = function (e) {
        e.preventDefault();
        const err = document.getElementById('err');
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const email = document.getElementById('email').value.trim();
        const p1 = pass.value, p2 = document.getElementById('pass2').value;
        if (!name || !phone || !email || !p1 || !p2) {
          err.textContent = 'لطفاً همه فیلدها را پر کنید.';
        } else if (p1.length < 6) {
          err.textContent = 'رمز عبور باید حداقل ۶ کاراکتر باشد.';
        } else if (p1 !== p2) {
          err.textContent = 'رمز عبور و تکرار آن یکسان نیستند.';
        } else {
          err.classList.remove('show');
          const btn = document.getElementById('submit');
          btn.classList.add('loading');
          btn.firstChild.textContent = 'در حال ساخت حساب… ';
          setTimeout(() => {
            document.getElementById('signupForm').style.display = 'none';
            document.getElementById('success').classList.add('show');
            setTimeout(() => location.href = 'index.php', 2200);
          }, 1500);
          return;
        }
        err.classList.add('show');
      };
    </script>
  </body>
</html>
