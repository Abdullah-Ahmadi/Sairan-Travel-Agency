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
        <p>شماره تلفن یا ایمیل خود را وارد کنید تا لینک بازیابی برایتان ارسال شود</p>
      </div>

      <form id="forgotForm" novalidate>
        <div class="field">
          <input type="text" id="account" placeholder=" " required />
          <label for="account">شماره تلفن یا ایمیل</label>
        </div>
        <div class="err" id="err"></div>
        <button class="btn" type="submit" id="submit">
          ارسال لینک بازیابی <span class="spinner"></span>
        </button>
      </form>

      <div class="success" id="success">
        <div class="tick">✉</div>
        <b>درخواست ثبت شد!</b>
        <small>لینک بازیابی رمز عبور برای شما ارسال شد. پوشه اسپم را نیز بررسی کنید.</small>
      </div>

      <p class="switch">
        رمز خود را به خاطر آوردید؟ <a href="login.php">بازگشت به ورود</a>
      </p>
      <a class="back" href="index.php">→ بازگشت به صفحه اصلی</a>
    </div>

    <script>
      document.getElementById('forgotForm').onsubmit = function (e) {
        e.preventDefault();
        const err = document.getElementById('err');
        const v = document.getElementById('account').value.trim();
        if (!v) {
          err.textContent = 'لطفاً شماره تلفن یا ایمیل را وارد کنید.';
          err.classList.add('show');
          return;
        }
        err.classList.remove('show');
        const btn = document.getElementById('submit');
        btn.classList.add('loading');
        btn.firstChild.textContent = 'در حال ارسال… ';
        setTimeout(() => {
          document.getElementById('forgotForm').style.display = 'none';
          document.getElementById('success').classList.add('show');
        }, 1500);
      };
    </script>
  </body>
</html>
