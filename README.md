# Khabar Ghor - Food Management System

A PHP + MySQL restaurant system with four user types: Admin, Customer, Waiter and Cashier.
It is built in a lightweight MVC-style pattern using **procedural PHP and procedural MySQLi** (no PDO, no classes),
the same way as the KhabarLagbe demo.

## Features
| User | CRUD + Search | Other features |
|---|---|---|
| Admin | Staff (add, edit, suspend, delete, search) | Sales overview, reports (top dishes, busy hours) |
| Customer | Reviews (add, edit, delete, search) | Food search and order, order tracking, offers and combos, cancel a pending order |
| Waiter | Customer requests (add, edit, delete, search) | Table status, ready to serve, move orders through the kitchen steps |
| Cashier | Cash reconciliation records (add, edit, delete) | Bills to collect (search), payment verification |

## Setup
1. Put the project in your web root, for example `C:\xampp\htdocs\fall-26-27-food-management-system`.
2. Start Apache and MySQL in XAMPP.
3. Import `database.sql` (phpMyAdmin > Import).
4. Open `http://localhost/fall-26-27-food-management-system/seed.php` once to create the demo data.
5. Open `http://localhost/fall-26-27-food-management-system/` and log in.

## Demo accounts
- Admin: `sadia@khabar.com` / `sadia@123` (admin has no sign up)
- Waiter: `waiter@khabar.com` / `123456`
- Cashier: `cashier@khabar.com` / `123456`
- Customer: `customer@khabar.com` / `123456`

## Database config
Edit `config/db.php` if your MySQL username or password is different.

## Project structure
```text
fall-26-27-food-management-system/
├── ajax/            live search and quick actions
├── assets/css/      style.css (the Khabar Ghor design)
├── assets/js/       ajax.js (search, actions, form validation)
├── config/          db.php
├── controllers/     one controller per user + Auth + Base
├── helpers/         session and guards, CSRF, validation, JSON answers
├── includes/        functions.php (small helpers, database)
├── models/          all SQL queries (MySQLi procedural)
├── views/           admin, auth, customer, waiter, cashier, includes
├── database.sql     tables
├── seed.php         demo data
└── index.php        router (index.php?page=...&action=...)
```
