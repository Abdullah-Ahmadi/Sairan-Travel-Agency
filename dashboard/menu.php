<?php
if (!defined('SAIRAN_DASHBOARD')) {
    http_response_code(404);
    exit;
}

return [
    'tickets' => ['مدیریت بلیت‌ها', 'flight'],
    'flights' => ['پروازها', 'airplane_ticket'],
    'hotels' => ['مدیریت هتل‌ها', 'hotel'],
    'reservations' => ['رزروها', 'confirmation_number'],
    'tours' => ['تورهای مسافرتی', 'luggage'],
    'visa' => ['ویزا و خدمات مهاجرتی', 'public'],
    'transfer' => ['ترانسفر و حمل‌ونقل', 'local_taxi'],
    'customers' => ['مدیریت مشتریان', 'people'],
    'customers-new' => ['مشتریان جدید', 'person_add'],
    'sales' => ['مدیریت فروش', 'payments'],
    'companies' => ['شرکت‌ها و همکاران', 'business'],
    'partner-agencies' => ['آژانس‌های همکار', 'corporate_fare'],
    'accounting' => ['حسابداری و امور مالی', 'account_balance'],
    'receipts' => ['دریافتی‌ها', 'arrow_downward'],
    'payments' => ['پرداختی‌ها', 'arrow_upward'],
    'invoices' => ['فاکتورها و رسیدها', 'receipt'],
    'bank-accounts' => ['مدیریت حساب‌های بانکی', 'account_balance_wallet'],
    'debts' => ['بدهکاری و بستانکاری', 'compare_arrows'],
    'employees' => ['مدیریت کارمندان', 'badge'],
    'roles' => ['نقش‌ها و دسترسی‌ها', 'admin_panel_settings'],
    'branches' => ['شعبات آژانس', 'location_city'],
    'support' => ['پشتیبانی و شکایات', 'support_agent'],
    'reports' => ['گزارش‌های مدیریتی', 'assessment'],
    'analytics' => ['تحلیل فروش و سود', 'trending_up'],
    'notifications' => ['اعلان‌ها', 'notifications'],
    'settings' => ['تنظیمات سیستم', 'settings'],
    'history' => ['تاریخچه فعالیت‌ها', 'history'],
];
