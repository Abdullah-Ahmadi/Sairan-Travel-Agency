<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('صفحه را تازه کنید و دوباره تلاش کنید.');
}

$offers = require __DIR__.'/offers.php';
$deal = $_GET['d'] ?? 'italy';
if (!is_string($deal) || !isset($offers[$deal])) {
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
    <link rel="stylesheet" href="dashboard/font.css" />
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
        <?php if (!empty($_SESSION['manager']) && ($_SESSION['signed_in'] ?? '') === 'manager'): ?>
        <a class="back" href="dashboard.php?page=tours">مدیریت تورها</a>
        <?php endif ?>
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
        <?php if (!empty($_SESSION['manager']) && ($_SESSION['signed_in'] ?? '') === 'manager'): ?>
          <a class="book-offer" href="dashboard.php?page=reservations&amp;new=1&amp;offer=<?= $deal ?>">ثبت رزرو برای این سفر</a>
        <?php endif ?>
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
      const BASE_REVIEWS = [
        { name: 'احمد کریمی', stars: 5, text: 'سفر فوق‌العاده‌ای بود! برنامه‌ریزی دقیق و راهنمایان حرفه‌ای. حتماً دوباره با سیران سفر می‌کنم.' },
        { name: 'مریم احمدی', stars: 5, text: 'قیمت مناسب و خدمات عالی. اقامتگاه تمیز و کارکنان خیلی مهمان‌نواز بودند.' },
        { name: 'فاطمه نوری', stars: 4, text: 'تجربه خوبی بود، فقط ای کاش زمان بیشتری برای گشت آزاد داشتیم. در کل راضی هستم.' },
      ];

      const d = <?= json_encode($offers[$deal], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;

      document.title = d.title + ' | سیران';
      document.getElementById('badge').textContent = d.badge;
      document.getElementById('title').textContent = d.title;
      document.getElementById('meta').textContent = d.days + ' • با صبحانه و پرواز رفت و برگشت';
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
