# Sairan Travel Agency

PHP travel site and manager dashboard for a university project. The original public URLs and the existing right-to-left layout remain in place.

## Run locally

Use PHP 8.4 with sessions enabled. Run `php -S localhost:8000` inside this folder and open [Sairan](http://localhost:8000/). With XAMPP, put the folder in `htdocs`, start Apache and open [the local site](http://localhost/Sairan/).

## Sign in

- Customers register in `signup.php` and sign in at `login.php` by email or phone. Save the recovery code shown at signup. Accounts and reviews exist only in the current PHP session.
- A manager uses the same sign-in page with username `manager`. PHP redirects this account to `dashboard.php`. Only the manager account can open dashboard pages or save dashboard changes.
- For a GitHub checkout, configure the environment variable `SAIRAN_MANAGER_HASH` with a hash produced by PHP's `password_hash($password, PASSWORD_DEFAULT)`. For local use you can instead create a private `config.local.php` in this folder that returns the hash as a PHP string. Without either setting, manager sign-in is disabled. Keep passwords and local configuration out of Git.
- On Render, use `Dockerfile.preview` with the environment variable above. The private download has a local configuration. Keep the separate access file outside the web directory.

## Dashboard

Use the sidebar search to find any of the 27 sections. Open the public site from the header and choose an offer to start a manager reservation with the tour and price filled in. The shared offer data is in `offers.php`. Manager records do not publish new offers.

The dashboard supports viewing, adding, editing and deleting demonstration records, filtering, CSV export, printing, recent activity and marking notifications as read. Logout clears manager changes. Other browsers and users cannot see them. The overview totals and reservation breakdown reflect session records. Historical charts and some section metrics use sample figures.

This version uses PHP sessions without a database. Use fictional data only. Role tables and settings illustrate the interface. They do not provision staff accounts, apply new access policies, send email, issue travel documents or process payments.

## Assets

Vazirmatn and Material Icons are packaged in `dashboard/` with their respective license files. The chart drawing code is adapted from the supplied dashboard.
