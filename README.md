# Sairan Travel Agency · سیران

PHP 8.1+ with PDO MySQL, Fileinfo and sessions. Target database MySQL 8.0.16+ with InnoDB. The interface defaults to Persian. Choose English in the header.

## Local setup on XAMPP

1. Extract Sairan into htdocs. Start Apache and MySQL. Use a fresh database server or check that the name sairan is free.
2. Import schema.sql through phpMyAdmin's Import screen or run `mysql -u root -p < schema.sql`. This creates the database, tables, balance view, six departments and five editable sample services. Run once.
3. Local defaults are 127.0.0.1 port 3306, root and an empty password. For other settings create config.local.php alongside index.php, using the following format. Use a dedicated database account and private credentials before deployment.

```php
<?php
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'user' => 'sairan_app',
    'password' => 'replace locally',
];
```

4. From the project folder run `C:\xampp\php\php.exe setup.php` or `php setup.php`. The terminal prints a generated manager password once. Sign in at http://localhost/Sairan/login.php with username manager and change the password in Profile. Alternatively, run `php -S localhost:8000` in this folder and visit http://localhost:8000.
5. As manager open People and create employees for Sales, Services and Facilities, then an accountant. Choose the role explicitly. Staff accounts require a department. Customers register with a JPG, PNG or PDF identity document up to 2 MiB. Use synthetic documents for classroom demonstrations. Verify that PHP upload limits and MySQL max_allowed_packet allow the upload. Only the owner and managers can download the document.

## Operating rules

- Each role has a dedicated dashboard. Staff see their assigned cases and unassigned work in their department. New online requests go to the least busy active employee there. Staff-created requests stay with the creator. Managers handle all queues. Archiving disables accounts and keeps historical references. Role changes require a new password. Managers verify identity offline before password resets.
- Each request reserves one unit from the service's total capacity across all dates. Create separate services for different departures. Completed ticket requests count as sold. Cancellation releases capacity. Prices are whole AFN and captured at booking. Use Requests for receipts, messages, phone links and shared call summaries. Payments are entered manually. Accountants or managers record refunds after cancellation.
- Accounts shows cash movements by Kabul date. Payments and other income are inflows. Expenses, payroll, debt settlements and refunds are outflows. Enter only additional income manually to avoid counting receipts twice. Salary coverage must advance. Debt settlement is in full.
- Activity groups events by the actor's department. The audit table stores login events and changes. PHP errors go to the configured server error log. Use HTTPS, a writable private session directory and protected database storage for real users.

## Backup and restore

Run `php backup.php D:\private\sairan-2026-12-13.sql` with a fresh filename outside the web root. The command uses mysqldump on PATH. Set the optional dump key in config.local.php to its executable path if needed. Protect backups as sensitive records. Restore on an isolated empty server with `mysql -u root -p < backup.sql`. Keep local credentials separately.

Integration checks used PHP 8.4 and MariaDB 11.8. The original public entry filenames are supported. The service catalog replaces the static deal demo.
