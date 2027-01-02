# Khabar Ghor: Food Management System
 
A restaurant website made for CSC 3215 Web Technologies with HTML, CSS, JavaScript, procedural PHP and MySQL. It has four user types: Admin, Customer, Waiter and Cashier. They share one login page, and each of them sees their own pages after logging in.
 
There is no framework and nothing to install besides XAMPP.
 
![The home page](docs/screenshots/01-home.png)
 
| Read this | To find |
|---|---|
| This file | Setup, demo accounts, features, structure, CO3 map, JSON files, security |
| `database.sql` | The database: 10 tables and 6 foreign keys |
| `docs/screenshots/` | Pictures of the home page, a validation example and each dashboard |
 
## 1. Run it on your computer
 
You need XAMPP with PHP 8.
 
1. Copy the folder `fall-26-27-food-management-system` into the `htdocs` folder of XAMPP (`C:\xampp\htdocs` on Windows).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, choose `database.sql` and press **Import**.
4. Open `http://localhost/fall-26-27-food-management-system/seed.php` once to add the sample data.
5. Open `http://localhost/fall-26-27-food-management-system/`.
 
The database settings are in `config/db.php`. They fit a new XAMPP: user `root` with an empty password.
 
## 2. Demo accounts
 
Choose the matching type under **I am a** on the login page.
 
| Role | Email | Password |
|---|---|---|
| Admin | `sadia@khabar.com` | `sadia@123` |
| Customer | `customer@khabar.com` | `123456` |
| Waiter | `waiter@khabar.com` | `123456` |
| Cashier | `cashier@khabar.com` | `123456` |
 
Customers, waiters and cashiers can also sign up. Nobody can sign up as Admin.
 
## 3. What each user can do
 
| User | Records they manage | Feature 1 | Feature 2 | Feature 3 |
|---|---|---|---|---|
| **Admin** | Staff: add, view, edit, suspend, delete, search | **Sales Overview** | **Reports:** top dishes and busy hours | |
| **Customer** | Reviews: add, view, edit, delete, search | **Food Search and Order** | **Order Tracking**, with cancel while pending | **Offers and Combos** |
| **Waiter** | Customer requests: add, view, edit, delete, search | **My Tables:** change table status | **Ready to Serve:** move orders through the kitchen | |
| **Cashier** | Cash reconciliation: add, view, edit, delete | **Bills to Collect**, with search | **Payment Verification** | |
 
Visitors can search the menu without an account.
 
## 4. How the code is organised
 
```
fall-26-27-food-management-system/
├── index.php       The entry point for pages: index.php?page=NAME&action=NAME
├── config/         MySQL connection
├── controllers/    Read the request, ask the models, choose the view
├── models/         Database queries and validation rules
├── views/          The HTML pages and reusable parts
├── helpers/        Session, cookie, CSRF, validation and JSON answers
├── includes/       Common functions
├── ajax/           Files that answer JavaScript with JSON
├── assets/css/     style.css, one style sheet for all pages
├── assets/js/      ajax.js: search, buttons and form validation
├── database.sql    Tables
└── seed.php        Sample data
```
 
It is an MVC layout written with functions instead of classes. The database code uses procedural MySQLi.
 
**Example: a customer adds a review**
 
1. `assets/js/ajax.js` checks the fields in the browser.
2. The form is sent to `index.php`, which checks the CSRF token.
3. `customer_reviews_controller()` in `controllers/CustomerController.php` reads the form.
4. `validate_review()` in `models/feedback_model.php` checks it again. If something is wrong, the form shows the messages and keeps what was typed.
5. `add_review()` saves it with a prepared statement.
6. The controller redirects, and `views/customer/reviews.php` shows the list.
 
## 5. Where to find each CO3 criterion
 
**CO3: Project Prototype Part 1 (Midterm)**
 
| Component | Where to look |
|---|---|
| Pages & Forms (HTML) | `views/`. The sign-up form is in `views/auth/signup.php`. |
| UI Design (CSS) | `assets/css/style.css`: colours, cards, sidebar, tables, badges and `@media` rules for small screens |
| Code Structure (HTML/CSS/JS separation) | One external style sheet and one external script |
| JS Form Validation | Forms marked `data-validate`, checked by `checkField()` in `assets/js/ajax.js` |
| DOM Manipulation | `assets/js/ajax.js`: replaces table rows, shows error messages and pop-up messages |
| VIVA (Code Explanation) | Section 4 of this file |
 
## 6. The JSON files
 
| Address | Method | Who may use it | What it does |
|---|---|---|---|
| `ajax/search_food.php` | GET | everyone | Sends the matching menu rows |
| `ajax/update_table_status.php` | POST | waiter | Changes a table's status |
| `ajax/update_order_status.php` | POST | waiter | Moves an order to its next step |
| `ajax/collect_payment.php` | POST | cashier | Marks a bill as paid |
 
Every POST needs the CSRF token. Errors use status codes: 400, 401, 403, 404, 405 and 409.
 
## 7. Security
 
| Attack or mistake | Defence in this project | File |
|---|---|---|
| SQL injection | Prepared statements | `models/` |
| XSS | `htmlspecialchars()` | `includes/functions.php`, `views/` |
| CSRF | A secret token in every POST | `index.php`, `helpers/session.php` |
| Stolen passwords | `password_hash()` and `password_verify()` | `models/user_model.php` |
| Session fixation | `session_regenerate_id(true)` after login | `controllers/AuthController.php` |
| Stealing the session cookie | `HttpOnly` and `SameSite` | `helpers/session.php` |
| Opening another role's page | `require_role()` checks every protected page | `index.php`, `helpers/session.php` |
| Switching off JavaScript | PHP checks the rules again | `models/` |
 
Before the site goes on a real server: use HTTPS, delete `seed.php` and the sample users, and use a MySQL account with a password and fewer rights.
 
## 8. Working as a group with GitHub
 
1. One member creates the repository, adds the others and pushes the first version.
2. Split the work by user type: Admin, Customer, Waiter and Cashier.
3. Every member commits from their own account, in small steps with clear messages.
 
## 9. When something does not work
 
| You see | Do this |
|---|---|
| A database connection error | Is MySQL running? Was `database.sql` imported? Check `config/db.php`. |
| You cannot log in | Run `seed.php` once, and choose the matching type under **I am a** |
| "Demo data already exists" | Nothing is wrong. The sample data is already there. |
| The browser shows PHP code | Open the site through `http://localhost/…`, not by double-clicking the file |
| CSS or JavaScript changes do not appear | Reload with Ctrl + F5 |
 
