<?php
if (!defined('SAIRAN_DASHBOARD')) {
    http_response_code(404);
    exit;
}
function reject($status = 400) {
    http_response_code($status);
    exit('درخواست معتبر نیست. صفحه را تازه کنید و دوباره تلاش کنید.');
}
function cleanField($value) {
    if (!is_string($value) || strlen($value) > 1000 || !preg_match('//u', $value)) reject();
    return trim($value);
}
if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) reject(403);
$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? '';
if (!is_string($id)) reject();
$flash = 'تغییرات در این نشست ذخیره شد.';
if ($page === 'notifications' && $action === 'read') {
    foreach ($messages as $index => $message) {
        if ($id === 'all' || $id === (string)$index) $office['read'][$index] = true;
    }
    $flash = 'اعلان‌ها به‌روزرسانی شدند.';
} elseif ($page === 'settings' && $action === 'preferences') {
    foreach ($preferences as $settings) {
        foreach ($settings as $key => [$type, $default, $options]) {
            $value = $type === 'checkbox' ? isset($_POST['settings'][$key]) : cleanField($_POST['settings'][$key] ?? '');
            if ($options && !in_array($value, $options, true)) reject();
            if ($key === 'نام آژانس' && $value === '') reject();
            $office['settings'][$key] = $value;
        }
    }
} elseif ($page === 'roles' && $action === 'permissions') {
    foreach ($section['permissions'] as $i => $permissions) {
        foreach (array_slice($permissions, 1, null, true) as $j => $enabled) {
            $office['matrix'][$i][$j] = isset($_POST['matrix'][$i][$j]);
        }
    }
} elseif ($editable && in_array($action, ['save','delete'], true)) {
    $office['rows'][$page][$tab] ??= $table['rows'];
    $records = &$office['rows'][$page][$tab];
    if ($id !== '' && !isset($records[$id])) reject(409);
    if ($action === 'delete') {
        if ($id === '') reject();
        unset($records[$id]);
        $flash = 'مورد حذف شد.';
    } else {
        $record = [];
        foreach ($fields as $index => $label) {
            $value = cleanField($_POST['values'][$index] ?? '');
            if (($index === 0 || ($page === 'reservations' && $index === 1)) && $value === '') reject();
            $record[] = $value;
        }
        if ($id === '') {
            if (count($records) >= 150) reject(413);
            $records = [bin2hex(random_bytes(8)) => $record] + $records;
        } else {
            $records[$id] = $record;
        }
    }
    $history = $office['history'] ?? [];
    array_unshift($history, [date('Y/m/d H:i'), 'مدیر', $action === 'delete' ? 'حذف' : ($id === '' ? 'ثبت' : 'ویرایش'), $title, '—']);
    $office['history'] = array_slice($history, 0, 50);
} else {
    reject();
}
$_SESSION['office_flash'] = $flash;
header('Location: '.linkTo($page, $tab), true, 303);
exit;
