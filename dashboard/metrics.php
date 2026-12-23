<?php
if (!defined('SAIRAN_DASHBOARD')) {
    http_response_code(404);
    exit;
}
function amountTotal($rows, $index) {
    $total = 0;
    $digits = preg_split('//u', '۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY);
    foreach ($rows as $row) {
        $amount = str_replace($digits, range(0, 9), $row[$index]);
        $total += (float)str_replace([',','٬','٫'], ['','','.'], $amount);
    }
    return digits(number_format($total));
}
function statusTotals($rows, $label, $symbol, $states, $column) {
    $totals = [[$label, digits(count($rows)), $symbol]];
    $counts = array_count_values(array_map(fn($row) => $row[$column], $rows));
    foreach ($states as $status => $icon) {
        $totals[] = [$status, digits($counts[$status] ?? 0), $icon];
    }
    return $totals;
}

$stats = $section['stats'] ?? [];
$bookings = $office['rows']['reservations'][0] ?? $sections['reservations']['tables'][0]['rows'];
if ($page === 'notifications') $stats[1][1] = digits($unread);
if ($overview || $page === 'reservations') {
    $byService = array_count_values(array_column($bookings, 2));
    $mix = $sections['reservations']['charts'][1];
    $mix[1]['series'][0]['values'] = array_map(fn($label) => $byService[$label] ?? 0, $mix[1]['labels']);
    if ($overview) {
        $tickets = $office['rows']['tickets'][0] ?? $sections['tickets']['tables'][0]['rows'];
        $sales = $office['rows']['sales'][0] ?? $sections['sales']['tables'][0]['rows'];
        $pending = count(array_filter($bookings, fn($row) => $row[6] === 'در انتظار'));
        $stats = [
            ['مجموع فروش (افغانی)', amountTotal($sales, 5), 'payments', 'sales'],
            ['بلیت‌ها', digits(count($tickets)), 'flight_takeoff', 'tickets'],
            ['مشتریان', digits(count($customers)), 'people', 'customers'],
            ['رزروهای در انتظار', digits($pending), 'schedule', 'reservations'],
        ];
        $section['charts'] = [$sections['analytics']['charts'][0], $mix];
    } else {
        $section['charts'][1] = $mix;
    }
}
if ($editable) {
    $column = count($table['labels']) - 1;
    $stats = match ($page) {
        'tickets', 'reservations' => statusTotals($rows, $title, $menu[$page][1],
            ['تایید شده'=>'check_circle','در انتظار'=>'pending','لغو شده'=>'cancel'], $column),
        'invoices', 'sales' => statusTotals($rows, $title, $menu[$page][1],
            ['پرداخت شده'=>'check_circle','پرداخت جزئی'=>'pending','معوق'=>'schedule'], $column),
        'customers', 'customers-new' => statusTotals($rows, 'کل مشتریان', 'people',
            ['فعال'=>'check_circle','جدید'=>'person_add'], $column),
        'tours' => statusTotals($rows, 'کل تورها', 'luggage',
            ['فعال'=>'check_circle','تکمیل ظرفیت'=>'groups','در انتظار'=>'schedule'], $column),
        'visa' => statusTotals($rows, 'درخواست‌ها', 'public',
            ['صادر شده'=>'check_circle','در حال بررسی'=>'pending','رد شده'=>'cancel'], $column),
        'transfer' => statusTotals($rows, 'کل ترانسفرها', 'local_taxi',
            ['در مسیر'=>'directions_car','در انتظار'=>'schedule','تکمیل شده'=>'check_circle'], $column),
        'support' => statusTotals($rows, 'کل تیکت‌ها', 'support_agent',
            ['جدید'=>'add_comment','در حال بررسی'=>'pending','حل شده'=>'check_circle'], $column),
        'receipts' => statusTotals($rows, 'تعداد رسیدها', 'receipt',
            ['دریافت شده'=>'check_circle','در انتظار'=>'schedule','ناموفق'=>'cancel'], $column),
        'payments' => statusTotals($rows, 'تعداد پرداخت‌ها', 'payments',
            ['پرداخت شده'=>'check_circle','در انتظار'=>'schedule','لغو شده'=>'cancel'], $column),
        default => $stats
    };
    if ($page === 'sales') $stats[0] = ['مجموع فروش (افغانی)', amountTotal($rows, 5), 'payments'];
    if (!$tab && in_array($page, ['hotels','companies','partner-agencies','employees','roles','branches','bank-accounts','flights'], true)) {
        $stats[0][1] = digits(count($rows));
    }
}
