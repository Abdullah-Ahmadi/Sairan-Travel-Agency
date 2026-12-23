<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
header('Cache-Control: private, no-store');
if (empty($_SESSION['manager']) || ($_SESSION['signed_in'] ?? '') !== 'manager') {
    header('Location: login.php', true, 303);
    exit;
}
define('SAIRAN_DASHBOARD', true);
date_default_timezone_set('Asia/Kabul');

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function digits($value) {
    return strtr((string)$value, array_combine(range(0, 9), preg_split('//u', '۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY)));
}
function icon($name) {
    $name = $name === 'passport' ? 'public' : $name;
    return '<span class="mi" aria-hidden="true">'.escape($name).'</span>';
}
function csrf() {
    echo '<input type="hidden" name="token" value="'.escape($_SESSION['token']).'">';
}
function linkTo($page, $tab = 0) {
    return 'dashboard.php?page='.rawurlencode($page).($tab ? '&tab='.$tab : '');
}

$offers = require __DIR__.'/offers.php';
$menu = require __DIR__.'/dashboard/menu.php';
$groups = [
    'سفر و رزرو' => require __DIR__.'/dashboard/travel.php',
    'مشتریان و فروش' => require __DIR__.'/dashboard/partners.php',
    'مالی' => require __DIR__.'/dashboard/finance.php',
    'آژانس' => require __DIR__.'/dashboard/agency.php',
    'گزارش‌ها و سیستم' => require __DIR__.'/dashboard/system.php',
];
$sections = array_merge(...array_values($groups));
$page = $_GET['page'] ?? 'overview';
if (!is_string($page) || ($page !== 'overview' && !isset($sections[$page]))) {
    http_response_code(404);
    exit('صفحه پیدا نشد.');
}
$overview = $page === 'overview';
$title = $menu[$page][0] ?? 'داشبورد مدیریت';
$section = $sections[$page] ?? [];
$tab = (int)($_GET['tab'] ?? 0);
if (!isset($section['tables'][$tab])) $tab = 0;
$table = $section['tables'][$tab] ?? null;
$editable = isset($section['add']);
$fields = $table['labels'] ?? [];
$extras = $section['fields'] ?? [];
if ($tab && $page !== 'debts') $extras = [];
foreach (array_keys($extras) as $field) {
    if (!in_array($field, $fields, true)) $fields[] = $field;
}
$_SESSION['office'] ??= [];
$office = &$_SESSION['office'];
$customers = $office['rows']['customers'][0] ?? $sections['customers']['tables'][0]['rows'];
if (in_array('مشتری', $fields, true)) $extras['مشتری'] = array_column($customers, 0);
$defaults = [];
if ($page === 'reservations') {
    $defaults = ['کد رزرو' => 'RS-'.strtoupper(bin2hex(random_bytes(4))), 'وضعیت' => 'در انتظار', 'تعداد مسافر' => '۱'];
    $offer = $_GET['offer'] ?? '';
    if (is_string($offer) && isset($offers[$offer])) {
        $defaults['نوع خدمت'] = 'تور';
        $defaults['توضیحات'] = $offers[$offer]['title'];
        $defaults['مبلغ (افغانی)'] = str_replace('؋', '', $offers[$offer]['price']);
    }
}
$messages = $sections['notifications']['messages'];
$preferences = $sections['settings']['groups'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/dashboard/save.php';
}
$unread = 0;
foreach ($messages as $id => $message) {
    if ($message[4] && empty($office['read'][$id])) $unread++;
}
$rows = $office['rows'][$page][$tab] ?? $table['rows'] ?? [];
require __DIR__.'/dashboard/metrics.php';
$agency = $office['settings']['نام آژانس'] ?? 'سیران';
$flash = $_SESSION['office_flash'] ?? '';
unset($_SESSION['office_flash']);
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= escape($title) ?> | سیران</title>
  <link rel="stylesheet" href="dashboard/font.css">
  <link rel="stylesheet" href="dashboard/style.css">
  <script defer src="dashboard/charts.js"></script>
  <script defer src="dashboard/office.js"></script>
</head>
<body>
<header class="top">
  <div class="brand">
    <button class="plain drawer" aria-label="فهرست" aria-expanded="false" aria-controls="sidebar"><?= icon('menu') ?></button>
    <a href="index.php"><img src="img/logo.jpg" alt=""><span><b>سیران</b><small>سفر شما، شور ما</small></span></a>
  </div>
  <a class="site" href="index.php"><?= icon('home') ?> وب‌سایت سیران</a>
  <div class="tools">
    <button class="plain" id="theme" aria-label="حالت شب" aria-pressed="false"><?= icon('dark_mode') ?></button>
    <a class="plain bell" href="?page=notifications" aria-label="اعلان‌ها"><?= icon('notifications') ?><?php if ($unread): ?><b><?= digits($unread) ?></b><?php endif ?></a>
    <a class="profile" href="?page=settings"><?= icon('account_circle') ?><span>مدیر آژانس<small><?= escape($agency) ?></small></span></a>
    <form action="login.php" method="post">
      <?php csrf(); ?>
      <button class="plain" name="logout" value="1" aria-label="خروج از حساب" title="خروج از حساب"><?= icon('logout') ?></button>
    </form>
  </div>
</header>
<div class="layout">
  <div id="shade" hidden></div>
  <aside id="sidebar">
    <label class="finder"><?= icon('search') ?><input id="find" type="search" placeholder="جستجوی بخش‌ها" aria-label="جستجوی بخش‌ها"></label>
    <nav>
      <a href="dashboard.php" <?= $overview ? 'aria-current="page"' : '' ?>><?= icon('dashboard') ?>داشبورد اصلی</a>
      <?php foreach ($groups as $group => $items): ?>
        <section>
          <h3><?= $group ?></h3>
          <?php foreach ($items as $key => $item): ?>
            <a href="<?= linkTo($key) ?>" <?= $page === $key ? 'aria-current="page"' : '' ?>>
              <?= icon($menu[$key][1]).escape($menu[$key][0]) ?>
            </a>
          <?php endforeach ?>
        </section>
      <?php endforeach ?>
    </nav>
    <p id="no-section" hidden>بخشی پیدا نشد.</p>
  </aside>
  <main>
    <?php if ($flash): ?><div role="status"><?= escape($flash) ?></div><?php endif ?>
    <?php if ($overview): ?>
      <section class="welcome">
        <div><h1>داشبورد مدیریت <?= escape($agency) ?></h1>
        <p>رزروها، فروش و فعالیت‌های آژانس</p></div>
        <a class="btn gold" href="?page=reservations&new=1"><?= icon('add') ?>ثبت رزرو</a>
      </section>
    <?php else: ?>
      <a href="dashboard.php" class="crumb">داشبورد اصلی <?= icon('chevron_left') ?></a>
      <div class="heading">
        <h1><?= escape($title) ?></h1>
        <div class="actions">
          <?php if ($table): ?>
            <button type="button" class="btn outline" id="export"><?= icon('download') ?>خروجی CSV</button>
            <button type="button" class="btn outline" id="print"><?= icon('print') ?>چاپ</button>
          <?php endif ?>
          <?php if ($editable): ?>
            <button class="btn" id="add"><?= icon('add') ?><?= escape($tab && $page !== 'debts' ? 'ثبت مورد جدید' : $section['add']) ?></button>
          <?php endif ?>
        </div>
      </div>
    <?php endif ?>
    <p class="notice"><?= icon('info') ?>داده‌های نمایشی · تغییرات فقط در این نشست تا زمان خروج ذخیره می‌شوند.</p>
    <?php if ($stats): ?>
      <div class="stats">
        <?php foreach ($stats as $i => $stat): ?>
          <a class="metric panel" href="<?= isset($stat[3]) ? linkTo($stat[3]) : '#content' ?>">
            <?= icon($stat[2]) ?><span><?= escape($stat[0]) ?><strong><?= escape($stat[1]) ?></strong></span>
          </a>
        <?php endforeach ?>
      </div>
    <?php endif ?>
    <div id="content"></div>
    <?php if ($overview): ?>
      <div class="split">
        <section class="panel">
          <div class="heading"><h2>رزروهای اخیر</h2><a href="?page=reservations">همه رزروها ←</a></div>
          <div class="scroll"><table>
            <thead><tr><th>مشتری</th><th>خدمت</th><th>مبلغ (افغانی)</th><th>وضعیت</th></tr></thead>
            <tbody>
            <?php if (!$bookings): ?><tr><td colspan="4">هنوز رزروی ثبت نشده است.</td></tr><?php endif ?>
            <?php foreach (array_slice($bookings, 0, 6, true) as $id => $booking): ?>
              <tr><td><a href="?page=reservations&view=<?= $id ?>"><?= escape($booking[1] ?: $booking[0]) ?></a></td>
              <td><?= escape($booking[2]) ?></td><td><?= escape($booking[5]) ?></td><td><span class="badge"><?= escape($booking[6]) ?></span></td></tr>
            <?php endforeach ?>
            </tbody>
          </table></div>
        </section>
        <section class="panel">
          <div class="heading"><h2>اعلان‌های اخیر</h2><a href="?page=notifications">مشاهده همه</a></div>
          <?php foreach (array_slice($messages, 0, 4) as $id => $msg): ?>
            <a class="event" href="?page=notifications#msg-<?= $id ?>"><?= icon($msg[3]) ?><span><?= escape($msg[0]) ?><small><?= escape($msg[2]) ?></small></span></a>
          <?php endforeach ?>
        </section>
      </div>
    <?php endif ?>
    <?php if (!empty($section['charts'])): ?>
      <div class="charts">
      <?php foreach ($section['charts'] as [$heading, $chart]): ?>
        <section class="panel chart-card"><h2><?= escape($heading) ?></h2>
          <div data-chart="<?= escape(json_encode($chart, JSON_UNESCAPED_UNICODE)) ?>"></div>
        </section>
      <?php endforeach ?>
      </div>
    <?php endif ?>
    <?php if ($page === 'tours'): ?>
      <section class="panel">
        <h2>پیشنهادهای وب‌سایت</h2>
        <div class="actions">
        <?php foreach ($offers as $slug => $tour): ?>
          <a class="btn outline" href="deal.php?d=<?= $slug ?>"><?= escape($tour['title']) ?><?= icon('open_in_new') ?></a>
        <?php endforeach ?>
        </div>
      </section>
    <?php endif ?>
    <?php
    require __DIR__.'/dashboard/details.php';
    if ($table) require __DIR__.'/dashboard/records.php';
    ?>
  </main>
</div>
</body>
</html>
