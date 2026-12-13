<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('صفحه را تازه کنید و دوباره تلاش کنید.');
}

$deal = $_GET['d'] ?? 'italy';
if (!in_array($deal, ['italy', 'egypt', 'tajmahal', 'istanbul'], true)) {
    $deal = 'italy';
}
$reviews = $_SESSION['reviews'][$deal] ?? [];
if ($post) {
    $name = trim((string)($_POST['cname'] ?? ''));
    $text = trim((string)($_POST['ctext'] ?? ''));
    $stars = filter_input(INPUT_POST, 'crate', FILTER_VALIDATE_INT);
    if ($name === '' || $text === '' || strlen($name) > 320 || strlen($text) > 2000 ||
        $stars < 1 || $stars > 5) {
        http_response_code(422);
        exit('لطفاً نام، امتیاز و نظر معتبر وارد کنید.');
    }
    array_unshift($reviews, compact('name', 'text', 'stars'));
    $_SESSION['reviews'][$deal] = array_slice($reviews, 0, 30);
    header('Location: deal.php?d=' . $deal . '#reviewList', true, 303);
    exit;
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>جزئیات سفر | سیران</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="deal.css" />
  </head>
  <body>
    <header class="top">
      <div class="wrap">
        <a class="logo" href="index.php"
          ><img class="logo-img" src="img/logo.jpg" alt="لوگوی سیران" /><span
            ><b>سیران</b><small>سفر شما، شور ما</small></span
          ></a
        >
        <a class="back" href="index.php#deals">→ بازگشت به پیشنهادها</a>
      </div>
    </header>

    <section class="hero">
      <img src="img/band.jpg" alt="تصویر مقصد" />
      <div class="hero-ov"></div>
      <div class="wrap hero-in">
        <span class="badge" id="badge">٪۳۰-</span>
        <h1 id="title">در حال بارگذاری…</h1>
        <p id="meta"></p>
        <div class="pr">از <b id="price"></b> <s id="old"></s></div>
      </div>
    </section>

    <main class="wrap">
      <section class="info">
        <h2>📋 اطلاعات سفر</h2>
        <div class="info-g" id="infoGrid"></div>
      </section>

      <section class="reviews">
        <div class="rev-head">
          <h2>⭐ نظرات مسافران</h2>
          <div class="rating">
            <span class="stars">★★★★★</span>
            <b id="avg">۴.۸</b>
            <small id="count"></small>
          </div>
        </div>
        <div id="reviewList"></div>

        <form class="comment-form" id="commentForm" method="post">
          <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
          <h3>💬 نظر خود را بنویسید</h3>
          <div class="cf-row">
            <input type="text" id="cname" name="cname" maxlength="80" placeholder="نام شما" required />
            <select id="crate" name="crate">
              <option value="5">★★★★★ (۵ ستاره)</option>
              <option value="4">★★★★☆ (۴ ستاره)</option>
              <option value="3">★★★☆☆ (۳ ستاره)</option>
              <option value="2">★★☆☆☆ (۲ ستاره)</option>
              <option value="1">★☆☆☆☆ (۱ ستاره)</option>
            </select>
          </div>
          <textarea
            id="ctext" name="ctext" maxlength="500"
            rows="3"
            placeholder="تجربه خود از این سفر را بنویسید…"
            required
          ></textarea>
          <button type="submit">ثبت نظر</button>
        </form>
      </section>
    </main>

    <footer class="ft">
      <div class="wrap">
        <span>© ۲۰۲۴ آژآنس مسافرتی سیران. تمامی حقوق محفوظ است.</span>
      </div>
    </footer>

    <script>
      const DEALS = {
        italy: {
          title: 'کولوسیوم ایتالیا',
          days: '۵ روز / ۴ شب', badge: '٪۳۰-', price: '؋۵۵٬۰۰۰', old: '؋۷۷٬۰۰۰', alt: 'کولوسیوم ایتالیا',
          info: [
            ['📅 مدت سفر', '۵ روز / ۴ شب'],
            ['🏨 اقامت', 'هتل ۴ ستاره + صبحانه'],
            ['✈️ پرواز', 'رفت و برگشت + ترانسفر فرودگاهی'],
            ['🗺 گشت‌ها', 'کولوسیوم، واتیکان، برج پیزا'],
            ['🍽 غذا', '۳ وعده در روز'],
            ['🛡 بیمه', 'بیمه مسافرتی کامل'],
          ],
        },
        egypt: {
          title: 'اهرام‌های مصر',
          days: '۴ روز / ۳ شب', badge: '٪۲۵-', price: '؋۴۴٬۰۰۰', old: '؋۶۶٬۰۰۰', alt: 'اهرام‌های مصر',
          info: [
            ['📅 مدت سفر', '۴ روز / ۳ شب'],
            ['🏨 اقامت', 'هتل ۵ ستاره overlooking نیل'],
            ['✈️ پرواز', 'رفت و برگشت + ترانسفر'],
            ['🗺 گشت‌ها', 'اهرام گیزه، ابوالهول، موزه مصری'],
            ['🍽 غذا', '۲ وعده در روز + یک شام محلی'],
            ['🛡 بیمه', 'بیمه مسافرتی کامل'],
          ],
        },
        tajmahal: {
          title: 'تاج محل',
          days: '۳ روز / ۲ شب', badge: '٪۲۰-', price: '؋۳۳٬۰۰۰', old: '؋۶۶٬۰۰۰', alt: 'تاج محل',
          info: [
            ['📅 مدت سفر', '۳ روز / ۲ شب'],
            ['🏨 اقامت', 'هتل لوکس با ویو باغ مغل'],
            ['✈️ پرواز', 'رفت و برگشت'],
            ['🗺 گشت‌ها', 'تاج محل، قلعه آگرا، فاتح‌پور سیکری'],
            ['🍽 غذا', '۲ وعده در روز'],
            ['🛡 بیمه', 'بیمه مسافرتی کامل'],
          ],
        },
        istanbul: {
          title: 'مسجد استانبول',
          days: '۵ روز / ۴ شب', badge: '٪۳۵-', price: '؋۵۵٬۰۰۰', old: '؋۷۷٬۰۰۰', alt: 'مسجد استانبول',
          info: [
            ['📅 مدت سفر', '۵ روز / ۴ شب'],
            ['🏨 اقامت', 'هتل ۴ ستاره در منطقه سلطان احمد'],
            ['✈️ پرواز', 'رفت و برگشت + ترانسفر'],
            ['🗺 گشت‌ها', 'مسجد آبی، ایا صوفیا، بازار بزرگ'],
            ['🍽 غذا', '۳ وعده در روز شامل صبحانه ترکی'],
            ['🛡 بیمه', 'بیمه مسافرتی کامل'],
          ],
        },
      };

      const BASE_REVIEWS = [
        { name: 'احمد کریمی', stars: 5, text: 'سفر فوق‌العاده‌ای بود! برنامه‌ریزی دقیق و راهنمایان حرفه‌ای. حتماً دوباره با سیران سفر می‌کنم.' },
        { name: 'مریم احمدی', stars: 5, text: 'قیمت مناسب و خدمات عالی. اقامتگاه تمیز و کارکنان خیلی مهمان‌نواز بودند.' },
        { name: 'فاطمه نوری', stars: 4, text: 'تجربه خوبی بود، فقط ای کاش زمان بیشتری برای گشت آزاد داشتیم. در کل راضی هستم.' },
      ];

      const key = <?= json_encode($deal) ?>;
      const d = DEALS[key];

      document.title = d.title + ' | سیران';
      document.getElementById('badge').textContent = d.badge;
      document.getElementById('title').textContent = d.title;
      document.getElementById('meta').textContent = d.days + ' • با breakfast و پرواز رفت و برگشت';
      document.getElementById('price').textContent = d.price;
      document.getElementById('old').textContent = d.old;
      document.querySelector('.hero img').alt = d.alt;

      const stars = n => '★'.repeat(n) + '☆'.repeat(5 - n);
      const grid = document.getElementById('infoGrid');
      d.info.forEach(([k, v]) => {
        const c = document.createElement('div');
        c.className = 'info-c';
        c.innerHTML = `<b>${k}</b><span>${v}</span>`;
        grid.appendChild(c);
      });

      const list = document.getElementById('reviewList');
      const reviews = [...<?= json_encode($reviews, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>, ...BASE_REVIEWS];

      function render() {
        list.innerHTML = '';
        reviews.forEach(r => {
          const el = document.createElement('div');
          el.className = 'review';
          el.innerHTML = `
            <div class="rev-top"><b></b><span class="rv-stars">${stars(r.stars)}</span></div>
            <p></p>`;
          el.querySelector('b').textContent = r.name;
          el.querySelector('p').textContent = r.text;
          list.appendChild(el);
        });
        const avg = (reviews.reduce((s, r) => s + r.stars, 0) / reviews.length).toFixed(1);
        document.getElementById('avg').textContent = avg;
        document.getElementById('count').textContent = '(' + reviews.length + ' نظر)';
      }
      render();

    </script>
  </body>
</html>
