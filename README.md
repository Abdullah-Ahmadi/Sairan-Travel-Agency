# Sairan — Travel Agency Website

University Web Development team project. This repository contains the initial front-end pages, converted from `.html` to `.php` so that server-side features can be added incrementally.

## Pages

- `index.php` — Homepage, offers and search UI
- `about.php` — About page
- `deal.php` — Deal details (currently rendered with JavaScript from the `d` URL parameter)
- `login.php` — Login interface (front-end demo only)
- `signup.php` — Registration interface (front-end demo only)
- `forgot.php` — Password recovery interface (front-end demo only)

## Run locally

1. Install XAMPP or another environment with PHP and a web server.
2. Copy this project's files into a folder such as `htdocs/Sairan/`.
3. Start Apache and open `http://localhost/Sairan/`.

Or, with PHP installed, run `php -S localhost:8000` in this directory and visit `http://localhost:8000/`.

## Current status

**This is an initial UI prototype, not a functional booking system.** Existing login, signup, password reset, newsletter and search actions are client-side demonstrations. There is no MySQL database connection or server-side authentication yet. Do not use the demo login/signup screens for real credentials.

Simply changing `.html` to `.php` does not add server-side behavior. HTML markup is still used inside PHP pages.

## Suggested team workflow

- Create separate branches for each feature (for example, `feature/authentication` or `feature/bookings`).
- Open pull requests and request reviews before merging into `main`.
- Never commit passwords, `.env` files or real database credentials.
- Add database connection settings using a local configuration file excluded by `.gitignore`.
