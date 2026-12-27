# EMS: E-Merchant System

A student project from 2023: one PHP and MySQL installation that serves many small shops. Each merchant registers and gets their own shop page, products, banners, coupons, orders, invoices as PDF, employee roles and sales charts. Customers sign in with Firebase; payment goes through toyyibPay.

This is a cleaned copy with made-up data and placeholder pictures. No credentials or customer data are included.

## Run it

You need PHP 8, Composer, and MySQL or MariaDB (XAMPP works).

1. Create a database called `ems` and import `database.sql`.
2. `composer install`
3. Copy `config.example.php` to `config.local.php` and fill it in. This file is never committed. `APP_KEY` is required.
4. Add yourself as an administrator of the demo shop: `php create_employee.php DemoShop yourname`
5. Shop: `index.php?merchant_name=DemoShop`. Admin: `admin/login.php?merchant_name=DemoShop`. New shops: `register_merchant.php`.

## Do not use it for real sales

It is a learning project with known weaknesses:

- The server trusts the Firebase user id sent by the browser and keeps it in a plain cookie, so one customer could act as another. Checking the Firebase ID token on the server and using a session would fix this.
- Most forms have no protection against cross-site requests, and stored text is not always escaped when shown.
- The result of an online payment is read from the address the customer returns with. It must be checked with the payment provider instead.
- It bundles PHPMailer 5.2, which is no longer maintained.

## Third-party parts

PHPMailer (LGPL 2.1), jQuery, Bootstrap, Owl Carousel, DataTables, Simple Line Icons, Material Design Iconic Font and the admin page template in `admin/assets/` belong to their authors and keep their own licences.
