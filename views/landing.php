<?php
$bare = true;   // the home page has its own sidebar
$page_title = 'Home';
$meta_description = 'Khabar Ghor: search the menu, order, track your food and manage the restaurant';
require_once __DIR__ . '/includes/header.php';
?>

<div class="layout">

  <!-- ============ SIDEBAR MENU (same look as the dashboards) ============ -->
  <nav class="sidebar">
    <div class="brand">Khabar Ghor</div>
    <div class="role">Restaurant system</div>
    <a href="#top" class="active">Home</a>
    <a href="#search">Search Menu</a>
    <a href="#who">Who It's For</a>
    <a href="#how">How It Works</a>
    <a href="#hours">Opening Hours</a>
    <a href="#contact">Contact Us</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="index.php?page=<?= h($_SESSION['role']) ?>">My dashboard</a>
      <a href="index.php?page=logout" class="logout">Log out</a>
    <?php else: ?>
      <a href="index.php?page=login">Login</a>
      <a href="index.php?page=signup">Sign up</a>
    <?php endif; ?>
  </nav>

  <main class="content" id="top">

    <!-- ============ HERO with the menu search ============ -->
    <h1>Find your next meal</h1>
    <p class="sub">Search the whole menu in seconds, order with one account and follow your food until it is served. No account needed to search.</p>
    <div class="toolbar">
      <input type="search" id="menuSearch" data-ajax-search="ajax/search_food.php" data-target="#menuBody" data-category="#menuCategory" placeholder="Search by dish or category..." aria-label="Search the menu">
      <select id="menuCategory" aria-label="Category">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= h($c) ?>"><?= h($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- ============ WHY KHABAR GHOR ============ -->
    <div class="grid">
      <div class="card">
        <div class="big">1</div>
        <h3>One account</h3>
        <p>Sign up once and use your own dashboard.</p>
      </div>
      <div class="card">
        <div class="big">&#10003;</div>
        <h3>Track your order</h3>
        <p>See every step: received, preparing, ready, served.</p>
      </div>
      <div class="card">
        <div class="big">%</div>
        <h3>Offers and combos</h3>
        <p>Claim lunch combos and student discounts.</p>
      </div>
      <div class="card">
        <div class="big">7</div>
        <h3>Open every day</h3>
        <p>Lunch and dinner, seven days a week.</p>
      </div>
    </div>

    <!-- ============ MENU SEARCH RESULTS ============ -->
    <section id="search">
      <h2>Our menu</h2>
      <p class="sub" id="menuCount">Type in the search box above, or pick a category.</p>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Dish</th><th>Category</th><th>Price</th><th>Prep time</th><th>Status</th></tr>
          </thead>
          <tbody id="menuBody"><?= food_rows_html($foods) ?></tbody>
        </table>
      </div>
      <p class="sub">Want to order? <a href="index.php?page=signup">Create a free customer account</a> or
        <a href="index.php?page=login">log in</a>.</p>
    </section>

    <!-- ==== WHO IT'S FOR == -->
    <section id="who">
      <h2>Who is Khabar Ghor for?</h2>
      <p class="sub">Choose your type when you sign up. Everyone logs in from the same page.</p>
      <div class="grid">

        <div class="card">
          <span class="badge ok">Customer</span>
          <h3>Customers</h3>
          <ul>
            <li>Browse the full menu</li>
            <li>Track your order step by step</li>
            <li>Claim offers and combos</li>
          </ul>
          <a href="index.php?page=signup&amp;type=customer" class="btn">Sign up</a>
        </div>

        <div class="card">
          <span class="badge info">Waiter</span>
          <h3>Waiters</h3>
          <ul>
            <li>Watch the status of your tables</li>
            <li>See which food is ready to serve</li>
            <li>Answer customer requests</li>
          </ul>
          <a href="index.php?page=signup&amp;type=waiter" class="btn">Sign up</a>
        </div>

        <div class="card">
          <span class="badge warn">Cashier</span>
          <h3>Cashiers</h3>
          <ul>
            <li>Collect bills from tables</li>
            <li>Check cash, bKash, Nagad and card totals</li>
            <li>Count the till at the end of the day</li>
          </ul>
          <a href="index.php?page=signup&amp;type=cashier" class="btn">Sign up</a>
        </div>

        <div class="card">
          <span class="badge">Admin</span>
          <h3>Administrators</h3>
          <ul>
            <li>Watch sales and orders</li>
            <li>See which staff are on duty</li>
            <li>Read reports on best sellers</li>
          </ul>
          <a href="index.php?page=login&amp;type=admin" class="btn">Admin Login</a>
        </div>

      </div>
    </section>

    <!-- ============ HOW IT WORKS ============ -->
    <section id="how">
      <h2>How it works</h2>
      <p class="sub">Three simple steps.</p>
      <ol class="steps">
        <li>
          <h3>1. Sign up</h3>
          <p>Open <a href="index.php?page=signup">Sign up</a>, choose Customer, Waiter or Cashier and fill in your details.</p>
        </li>
        <li>
          <h3>2. Log in</h3>
          <p>Use the <a href="index.php?page=login">single login page</a>. Your own dashboard opens automatically. Admin accounts are made by the owner.</p>
        </li>
        <li>
          <h3>3. Use Khabar Ghor</h3>
          <p>Order and track food, serve tables or collect bills, depending on your account.</p>
        </li>
      </ol>
    </section>

    <!-- ============ OPENING HOURS ============ -->
    <section id="hours">
      <h2>Opening hours</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Days</th><th>Hours</th></tr>
          </thead>
          <tbody>
            <tr><td>Saturday - Thursday</td><td>11:00 AM - 11:00 PM</td></tr>
            <tr><td>Friday</td><td>12:30 PM - 11:00 PM</td></tr>
          </tbody>
        </table>
      </div>
      <p class="sub">We may close early on public holidays.</p>
    </section>

    <!-- ============ CONTACT US ============ -->
    <section id="contact">
      <h2>Contact Us</h2>
      <div class="table-wrap">
        <table>
          <tbody>
            <tr><th>Restaurant</th><td>Khabar Ghor Restaurant</td></tr>
            <tr><th>Address</th><td>House 00, Road 00, Your Area, Dhaka, Bangladesh</td></tr>
            <tr><th>Phone</th><td>+880 1822597855</td></tr>
            <tr><th>Email</th><td><a href="mailto:sadia@khabarghor.example">sadia@khabarghor.example</a></td></tr>
          </tbody>
        </table>
      </div>
      <p class="sub">Need help with an order? Ask any waiter at the restaurant.</p>
    </section>

    <!-- ============ CALL TO ACTION + FOOTER ============ -->
    <section>
      <h2>Hungry?</h2>
      <p class="sub">It takes less than two minutes to create an account.</p>
      <a href="index.php?page=signup" class="btn">Create an account</a>
      <a href="index.php?page=login" class="btn">I already have one</a>
    </section>

    <p class="sub" style="margin-top:2rem">&copy; 2026 Khabar Ghor &middot; Restaurant Management System</p>

  </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
