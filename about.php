<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$manager = !empty($_SESSION['manager']) && ($_SESSION['signed_in'] ?? '') === 'manager';
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>درباره ما | سیران</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="dashboard/font.css" />
    <link rel="stylesheet" href="about.css" />
  </head>
  <body>
    <header class="top">
      <div class="wrap">
        <a class="logo" href="index.php"
          ><img class="logo-img" src="img/logo.jpg" alt="لوگوی سیران" /><span
            ><b>سیران</b><small>سفر شما، شور ما</small></span
          ></a
        >
        <nav>
          <a href="index.php">خانه</a><a href="index.php#deals">پیشنهادها</a
          ><a href="<?= $manager ? 'dashboard.php' : 'login.php' ?>"><?= $manager ? 'داشبورد مدیریت' : (isset($_SESSION['signed_in']) ? 'حساب من' : 'ورود') ?></a>
        </nav>
      </div>
    </header>

    <section class="hero">
      <div class="wrap">
        <h1>درباره <em>آژآنس مسافرتی سیران</em></h1>
        <p>
          ما در سیران باور داریم که هر سفر یک داستان است؛ داستانی از کشف،
          آشنایی و خاطراتی که یک عمر ماندگار می‌ماند.
        </p>
      </div>
    </section>

    <main class="wrap">
      <section class="story">
        <div class="story-txt">
          <h2>داستان ما</h2>
          <p>
            آژآنس مسافرتی سیران از سال ۱۳۹۸ با هدف ساده‌ای آغاز به کار کرد:
            اینکه سفر کردن برای همه Afghanها آسان، امن و لذت‌بخش باشد.
          </p>
          <p>
            امروز تیم ما متشکل از ده‌ها کارشناس سفر، راهنمای محلی و پشتیبانان
            ۲۴ ساعته است که هر روز هزاران مسافر را به مقاصد رویایی‌شان می‌رسانند.
          </p>
          <ul class="vals">
            <li>🎯 تعهد به کیفیت و شفافیت قیمت‌ها</li>
            <li>🤝 پشتیبانی واقعی، قبل، حین و بعد از سفر</li>
            <li>🌍 احترام به فرهنگ‌ها و طبیعت مقاصد</li>
          </ul>
        </div>
        <div class="story-img">
          <img src="img/band.jpg" alt="تیم سیران" />
          <div class="exp-card">
            <b>+۵</b><span>سال تجربه</span>
          </div>
        </div>
      </section>

      <section class="stats">
        <div class="stat"><b data-n="12500">۰</b><span>مسافر راضی</span></div>
        <div class="stat"><b data-n="80">۰</b><span>مقصد در جهان</span></div>
        <div class="stat"><b data-n="98">۰</b><span>٪ رضایت مشتریان</span></div>
        <div class="stat"><b data-n="24">۰</b><span>ساعت پشتیبانی</span></div>
      </section>

      <section class="steps">
        <h2>چگونه با ما سفر کنید؟</h2>
        <div class="steps-g">
          <div class="step">
            <span class="num">۱</span>
            <h4>مقصد را انتخاب کنید</h4>
            <p>از میان صدها مقصد رویایی، سفر رویایی‌تان را پیدا کنید.</p>
          </div>
          <div class="step">
            <span class="num">۲</span>
            <h4>پکیج را رزرو کنید</h4>
            <p>در چند کلیک ساده، بلیط و اقامت خود را رزرو نمایید.</p>
          </div>
          <div class="step">
            <span class="num">۳</span>
            <h4>سفر را لذت ببرید</h4>
            <p>با خیال راحت، خاطراتی ماندگار برای خود بسازید.</p>
          </div>
        </div>
      </section>

      <section class="cta">
        <h2>آماده‌اید سفر رویایی‌تان را شروع کنید؟</h2>
        <a class="btn" href="index.php#deals">مشاهده پکیج‌ها ←</a>
      </section>
    </main>

    <footer class="ft">
      <div class="wrap">
        <span>© ۲۰۲۴ آژآنس مسافرتی سیران. تمامی حقوق محفوظ است.</span>
      </div>
    </footer>

    <script>
      // animate stats counters on scroll
      const stats = document.querySelectorAll('.stat b');
      const fa = n => n.toLocaleString('fa-IR');
      const io = new IntersectionObserver(es => {
        es.forEach(e => {
          if (!e.isIntersecting) return;
          const el = e.target, target = +el.dataset.n, t0 = performance.now();
          (function tick(t) {
            const p = Math.min((t - t0) / 1600, 1);
            el.textContent = fa(Math.round(target * (1 - Math.pow(1 - p, 3))));
            if (p < 1) requestAnimationFrame(tick);
          })(t0);
          io.unobserve(el);
        });
      }, { threshold: .5 });
      stats.forEach(s => io.observe(s));

      // reveal on scroll
      const rev = new IntersectionObserver(es => {
        es.forEach(e => e.isIntersecting && e.target.classList.add('in'));
      }, { threshold: .15 });
      document.querySelectorAll('.story, .step, .cta').forEach(el => {
        el.classList.add('rv'); rev.observe(el);
      });
    </script>
  </body>
</html>
