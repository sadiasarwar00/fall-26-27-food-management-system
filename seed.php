<?php
// Open this file ONCE in the browser to create the demo data.

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/models/user_model.php';
require_once __DIR__ . '/models/food_model.php';
require_once __DIR__ . '/models/order_model.php';

if (get_user_by_email($conn, 'sadia@khabar.com')) {
    die('Demo data already exists. Nothing was changed.');
}

// ----- users: [name, email, password, role, phone, shift] -----
$users = [
    ['Owner',  'sadia@khabar.com',   'sadia@123', 'admin',    '01700000000', ''],
    ['Karim',  'waiter@khabar.com',  '123456',    'waiter',   '01711111111', '10am to 6pm'],
    ['Rina',   'rina@khabar.com',    '123456',    'waiter',   '01722222222', '2pm to 10pm'],
    ['Nadia',  'cashier@khabar.com', '123456',    'cashier',  '01733333333', '10am to 6pm'],
    ['Rahim',  'customer@khabar.com','123456',    'customer', '01744444444', ''],
    ['Sumaiya','sumaiya@khabar.com', '123456',    'customer', '01755555555', ''],
];
foreach ($users as $u) {
    create_user($conn, $u[0], $u[1], $u[2], $u[3], $u[4], $u[5]);
}

// ----- foods: [name, category, price, prep time, status] -----
$foods = [
    ['Chicken Burger', 'Burger', 250, 20, 'available'], ['Cheese Pizza', 'Pizza', 550, 30, 'available'],
    ['Fried Chicken', 'Chicken', 300, 25, 'available'], ['Cold Coffee', 'Drinks', 120, 5, 'limited'],
    ['Chicken Biryani', 'Rice & Curry', 280, 25, 'available'], ['Kacchi Biryani', 'Rice & Curry', 350, 40, 'available'],
    ['Beef Bhuna with Rice', 'Rice & Curry', 320, 30, 'available'], ['Hilsa Curry Plate', 'Rice & Curry', 420, 35, 'unavailable'],
    ['Samosa (2 pcs)', 'Starters', 40, 5, 'available'], ['Chicken Fry', 'Starters', 150, 15, 'available'],
    ['Beguni (4 pcs)', 'Starters', 30, 8, 'available'], ['Mango Lassi', 'Drinks', 90, 5, 'available'],
    ['Borhani', 'Drinks', 60, 5, 'available'], ['Masala Tea', 'Drinks', 30, 5, 'available'],
    ['Firni', 'Desserts', 80, 5, 'available'], ['Rasmalai', 'Desserts', 120, 5, 'unavailable'],
];
foreach ($foods as $f) {
    db_run($conn, "INSERT INTO foods (name, category, price, prep_time, status) VALUES (?, ?, ?, ?, ?)", 'ssdis', $f);
}

for ($n = 1; $n <= 8; $n++) {
    db_run($conn, "INSERT INTO restaurant_tables (table_no, seats) VALUES (?, ?)", 'ii', [$n, $n % 2 ? 4 : 2]);
}

$offers = [
    ['20% Discount', 'Get 20% discount on your food order. Minimum order: 500 Tk.', 'offer'],
    ['Free Delivery', 'Enjoy free delivery on selected orders. Minimum order: 700 Tk.', 'offer'],
    ['Burger Combo', '1 Chicken Burger, 1 Cold Drink, 1 French Fries', 'combo'],
    ['Pizza Combo', '1 Medium Pizza, 2 Cold Drinks, 1 French Fries', 'combo'],
    ['Chicken Combo', '2 Fried Chicken, 1 French Fries, 1 Cold Drink', 'combo'],
];
foreach ($offers as $o) {
    db_run($conn, "INSERT INTO offers (title, description, kind) VALUES (?, ?, ?)", 'sss', $o);
}

db_run($conn, "INSERT INTO requests (table_no, request) VALUES (5, 'More water'), (3, 'Bring the bill'), (8, 'Extra plate')");

$rahim = get_user_by_email($conn, 'customer@khabar.com')['id'];
db_run($conn, "INSERT INTO feedback (customer_id, rating, comment) VALUES (?, 5, 'Very tasty biryani and quick service!')", 'i', [$rahim]);

// ----- sample orders: [food, qty, table, status, payment status, method, days ago, hour] -----
$orders = [
    ['Chicken Biryani', 2, 3, 'served',    'paid',    'cash',           0, 13],
    ['Kacchi Biryani',  1, 5, 'served',    'paid',    'mobile_banking', 0, 20],
    ['Mango Lassi',     3, 1, 'served',    'paid',    'cash',           1, 13],
    ['Chicken Biryani', 3, 4, 'served',    'paid',    'card',           1, 20],
    ['Cheese Pizza',    1, 2, 'served',    'paid',    'cash',           2, 19],
    ['Beef Bhuna with Rice', 2, 6, 'served', 'paid',  'cash',           3, 20],
    ['Chicken Burger',  2, 7, 'ready',     'pending', 'cash',           0, 21],
    ['Fried Chicken',   1, 8, 'preparing', 'pending', 'card',           0, 21],
    ['Samosa (2 pcs)',  4, 2, 'pending',   'pending', 'cash',           0, 21],
];
foreach ($orders as $o) {
    $food = db_one($conn, "SELECT * FROM foods WHERE name = ?", 's', [$o[0]]);
    $id = create_order($conn, $rahim, $o[2], $food, $o[1], $o[5]);
    $when = date('Y-m-d', strtotime("-{$o[6]} days")) . sprintf(' %02d:15:00', $o[7]);
    db_run($conn, "UPDATE orders SET status = ?, created_at = ? WHERE id = ?", 'ssi', [$o[3], $when, $id]);
    db_run($conn, "UPDATE payments SET status = ?, created_at = ? WHERE order_id = ?", 'ssi', [$o[4], $when, $id]);
}

echo 'Demo data created. <a href="index.php?page=login">Go to login</a>';
mysqli_close($conn);
