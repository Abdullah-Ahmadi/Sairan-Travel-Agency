<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('صفحه را تازه کنید و دوباره تلاش کنید.');
}

$name = $_SESSION['accounts'][$_SESSION['signed_in'] ?? '']['name'] ?? 'ورود';
$destinations = [
    1 => 'ایتالیا کولوسیوم رم italy rome',
    2 => 'مصر اهرام‌های مصر قاهره egypt cairo',
    3 => 'هند تاج محل آگرا india tajmahal',
    4 => 'ترکیه استانبول istanbul turkey',
];
$filters = [];
foreach (['where', 'cin', 'cout'] as $key) {
    $filters[$key] = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}
$message = '';
if (isset($_GET['where']) && $filters['where'] === '') {
    $message = 'لطفاً یک مقصد وارد کنید.';
} elseif ($filters['cin'] && $filters['cout'] && $filters['cout'] < $filters['cin']) {
    $message = 'تاریخ خروج باید بعد از تاریخ ورود باشد.';
}
foreach ($destinations as $id => $destination) {
    $visible[$id] = $message !== '' || stripos($destination, $filters['where']) !== false;
}
if (!in_array(true, $visible, true)) {
    $message = 'برای این مقصد پیشنهادی پیدا نشد.';
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>سیران – دنیای زیب را با ما کشف کنید</title>
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="hero">
      <div class="wrap">
        <nav>
          <a class="logo" href="index.php"
            ><img class="logo-img" src="img/logo.jpg" alt="لوگو آژآنس مسافرتی سیران" /><span
              ><b>سیران</b><small>سفر شما، شور ما</small></span
            ></a
          >
          <div class="menu" id="menu">
            <a class="on" href="index.php">خانه</a><a href="index.php#deals">پکیج‌های تور</a
            ><a href="index.php#deals">آخرین لحظه</a><a href="index.php#top-dest">تعطیلات خانوادگی</a
            ><a href="#">صفحات</a>
          </div>
          <div class="nav-r">
            <a class="pill" href="tel:+18001234567">📞 ۸۰۰ ۱۲۳ ۴۵۶۷+</a
            ><a class="pill solid" href="login.php">👤 <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a
            ><button class="burger" id="burger" aria-label="منو">☰</button>
          </div>
        </nav>
        <div class="hero-in">
          <div class="hero-txt">
            <h1>دنیای زیبا<br />را با ما<em>کشف کنید</em></h1>
            <p>
              بگذارید بهترین سفر زندگی‌تان را برایتان رقم بزنیم. مکان‌های
              خیره‌کننده جهان را با پکیج‌های انحصاری سفر ما کشف کنید.
            </p>
            <a class="btn" href="#deals">همین حالا کشف کنید <i>←</i></a>
          </div>
          <div class="cards">
            <img class="ph s" src="img/band.jpg" alt="مقصد سفر" />
            <img class="ph m mid" src="img/band.jpg" alt="مقصد سفر" />
            <img class="ph s" src="img/band.jpg" alt="مقصد سفر" />
          </div>
        </div>
      </div>
    </header>

    <main class="sheet">
      <div class="wrap">
        <form class="search" id="searchForm" method="get" action="index.php#searchForm">
          <div>
            <label>📍 مقصد کجاست؟</label
            ><input id="where" name="where" value="<?= htmlspecialchars($filters['where'], ENT_QUOTES, 'UTF-8') ?>" placeholder="جستجوی مقصد" />
          </div>
          <div><label>📅 تاریخ ورود</label><input type="date" id="cin" name="cin" value="<?= htmlspecialchars($filters['cin'], ENT_QUOTES, 'UTF-8') ?>" /></div>
          <div><label>📅 تاریخ خروج</label><input type="date" id="cout" name="cout" value="<?= htmlspecialchars($filters['cout'], ENT_QUOTES, 'UTF-8') ?>" /></div>
          <div>
            <label>👥 مسافران</label
            ><select>
              <option>۲ بزرگسال، ۱ کودک</option>
              <option>۱ بزرگسال</option>
              <option>۲ بزرگسال</option>
              <option>خانواده (۴+)</option>
            </select>
          </div>
          <button class="btn" type="submit">🔍 جستجو</button>
        </form>
        <div class="ok" id="searchMsg" style="text-align: center"><?= $message ?></div>

        <section id="deals" style="margin-top: 34px">
          <div class="deals-head">
            <h2 class="t">🔥 پیشنهادهای داغ</h2>
            <p class="sub">با پیشنهادهای داغ ما در هزینه‌هایتان صرفه‌جویی کنید</p>
            <div class="arrows">
              <button id="prev" aria-label="قبلی">▶</button
              ><button id="next" aria-label="بعدی">◀</button>
            </div>
          </div>
          <div class="deals" id="deals-row">
            <article class="deal d1" <?= $visible[1] ? '' : 'style="display:none"' ?>>
              <img class="img" src="img/band.jpg" alt="کولوسیوم ایتالیا" />
              <span class="badge">٪۳۰-</span
              ><button class="heart" aria-label="ذخیره">♥</button>
              <h4>کولوسیوم ایتالیا</h4>
              <p>۵ روز / ۴ شب</p>
              <p>اقامت لوکس | صبحانه</p>
              <div class="pr">از <b>؋۵۵٬۰۰۰</b> <s>؋۷۷٬۰۰۰</s></div>
              <a class="btn2" href="deal.php?d=italy">کشف کنید</a>
            </article>
            <article class="deal d2" <?= $visible[2] ? '' : 'style="display:none"' ?>>
              <img class="img" src="img/band.jpg" alt="اهرام‌های مصر" />
              <span class="badge">٪۲۵-</span
              ><button class="heart" aria-label="ذخیره">♥</button>
              <h4>اهرام‌های مصر</h4>
              <p>۴ روز / ۳ شب</p>
              <p>هتل ۵ ستاره | صبحانه</p>
              <div class="pr">از <b>؋۴۴٬۰۰۰</b> <s>؋۶۶٬۰۰۰</s></div>
              <a class="btn2" href="deal.php?d=egypt">کشف کنید</a>
            </article>
            <article class="deal d3" <?= $visible[3] ? '' : 'style="display:none"' ?>>
              <img class="img" src="img/band.jpg" alt="تاج محل" />
              <span class="badge">٪۲۰-</span
              ><button class="heart" aria-label="ذخیره">♥</button>
              <h4>تاج محل</h4>
              <p>۳ روز / ۲ شب</p>
              <p>اقامت لوکس | صبحانه</p>
              <div class="pr">از <b>؋۳۳٬۰۰۰</b> <s>؋۶۶٬۰۰۰</s></div>
              <a class="btn2" href="deal.php?d=tajmahal">کشف کنید</a>
            </article>
            <article class="deal d4" <?= $visible[4] ? '' : 'style="display:none"' ?>>
              <img class="img" src="img/band.jpg" alt="مسجد استانبول" />
              <span class="badge">٪۳۵-</span
              ><button class="heart" aria-label="ذخیره">♥</button>
              <h4>مسجد استانبول</h4>
              <p>۵ روز / ۴ شب</p>
              <p>هتل ۴ ستاره | صبحانه</p>
              <div class="pr">از <b>؋۵۵٬۰۰۰</b> <s>؋۷۷٬۰۰۰</s></div>
              <a class="btn2" href="deal.php?d=istanbul">کشف کنید</a>
            </article>
          </div>
        </section>

        <section id="top-dest" style="margin-top: 44px">
          <h2 class="t">✈ مقاصد برتر</h2>
          <p class="sub">
            مقاصد برتر جهان را مانند هرگز تجربه کنید
          </p>
          <div class="dest">
            <div class="big">
              <img class="bg" src="img/band.jpg" alt="هران مینار، پاکستان" />
              <h5>پاکستان</h5>
              <h6>هران مینار</h6>
              <p>
                از مناظر طبیعی خیره‌کننده تا فرهنگ‌های غنی، جذاب‌ترین مکان‌های
                جهان را کشف کنید. ماجراجویی بعدی شما در انتظار است!
              </p>
              <a href="deal.php?d=tajmahal">اکنون کشف کنید</a>
            </div>
            <a class="tile" href="deal.php?d=tajmahal"
              ><img src="img/band.jpg" alt="تاج محل" style="object-position: center" /><b>هند</b
              ><span>تاج محل</span></a
            >
            <a class="tile" href="index.php#deals"
              ><img src="img/band.jpg" alt="برج ایفل" style="object-position: 30% center" /><b>فرانسه</b
              ><span>برج ایفل</span></a
            >
            <a class="tile" href="deal.php?d=istanbul"
              ><img src="img/band.jpg" alt="آیا صوفیا" style="object-position: 60% center" /><b>ترکیه</b
              ><span>آیا صوفیا</span></a
            >
            <a class="tile" href="deal.php?d=italy"
              ><img src="img/band.jpg" alt="کولوسیوم" style="object-position: 40% 60%" /><b>ایتالیا</b
              ><span>کولوسیوم</span></a
            >
            <a class="tile" href="index.php#deals"
              ><img src="img/band.jpg" alt="برج سی‌ان" style="object-position: 70% 40%" /><b>کانادا</b
              ><span>برج سی‌ان</span></a
            >
            <a class="tile" href="index.php#deals"
              ><img src="img/band.jpg" alt="معبد وات آرون" style="object-position: 20% 50%" /><b>تایلند</b
              ><span>معبد وات آرون</span></a
            >
          </div>
          <div class="center">
            <a class="btn sm" href="#top-dest">مشاهده همه مقاصد <i>←</i></a>
          </div>
        </section>

        <section class="why">
          <h3>🧳 چرا با ما سفر کنید؟</h3>
          <div class="why-g">
            <div class="why-c">
              <span class="ic">🛡</span>
              <div>
                <h5>تضمین بهترین قیمت</h5>
                <p>بهترین قیمت‌ها را بدون هزینه‌های پنهان دریافت کنید.</p>
              </div>
            </div>
            <div class="why-c">
              <span class="ic">🎧</span>
              <div>
                <h5>پشتیبانی ۲۴/۷ مشتریان</h5>
                <p>ما هر زمان در کنار شما هستیم.</p>
              </div>
            </div>
            <div class="why-c">
              <span class="ic">🎫</span>
              <div>
                <h5>رزرو آسان و سریع</h5>
                <p>سفر رویایی‌تان را در چند کلیک رزرو کنید.</p>
              </div>
            </div>
            <div class="why-c">
              <span class="ic">🏅</span>
              <div>
                <h5>مورد اعتماد هزاران نفر</h5>
                <p>به هزاران مسافر راضی در سراسر جهان بپیوندید.</p>
              </div>
            </div>
          </div>
        </section>

        <footer>
          <div class="fg">
            <div>
              <a class="logo" href="index.php"
                ><img class="logo-img" src="img/logo.jpg" alt="لوگو آژآنس مسافرتی سیران" /><span
                  ><b>سیران</b
                  ><small>سفر شما، شور ما</small></span
                ></a
              >
              <p style="line-height: 1.5; max-width: 200px">
                با تجربه‌های سفر فراموش‌نشدنی که فقط برای شما ساخته شده‌اند، از
                زندگی روزمره فاصله بگیرید.
              </p>
              <div class="soc">
                <span>f</span><span>◎</span><span>t</span><span>▶</span
                ><span>p</span>
              </div>
            </div>
            <div>
              <h6>لینک‌های سریع</h6>
              <ul>
                <li><a href="index.php#deals">پکیج‌های تور</a></li>
                <li><a href="index.php#deals">آخرین لحظه</a></li>
                <li><a href="index.php#deals">تعطیلات خانوادگی</a></li>
                <li><a href="about.php">درباره ما</a></li>
                <li><a href="mailto:info@seiran.com">تماس با ما</a></li>
              </ul>
            </div>
            <div>
              <h6>مقاصد برتر</h6>
              <ul>
                <li><a href="index.php#top-dest">هند</a></li>
                <li><a href="index.php#top-dest">ایتالیا</a></li>
                <li><a href="index.php#top-dest">ترکیه</a></li>
                <li><a href="index.php#top-dest">تایلند</a></li>
                <li><a href="index.php#top-dest">کانادا</a></li>
                <li><a href="index.php#top-dest">فرانسه</a></li>
              </ul>
            </div>
            <div>
              <h6>تماس با ما</h6>
              <ul>
                <li>📞 ۸۰۰ ۱۲۳ ۴۵۶۷+</li>
                <li>✉ info@seiran.com</li>
                <li>📍 کابل افغانستان<br /></li>
              </ul>
            </div>
          </div>
          <div class="copy">
            <span>© ۲۰۲۴ آژآنس مسافرتی سیران. تمامی حقوق محفوظ است.</span>
            <div>
              <a href="#">سیاست حریم خصوصی</a
              ><a href="#">شرایط و مقررات</a>
            </div>
          </div>
        </footer>
      </div>
    </main>
    <script src="./script.js"></script>
  </body>
</html>
