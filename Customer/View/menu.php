<?php
// DineEase - Customer Menu Page
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Menu</title>

    <link rel="stylesheet" href="../View/customer.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo">
        <a href="../Controller/CustomerController.php?action=dashboard">Dine<span>Ease</span></a>
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="../Controller/CustomerController.php?action=dashboard">Home</a></li>
            <li><a href="../Controller/FoodController.php?action=menu" class="active">Menu</a></li>
            <li><a href="../Controller/ReservationController.php?action=index">Reservation</a></li>
            <li><a href="../Controller/OrderController.php?action=history">My Orders</a></li>
        </ul>
    </nav>

    <div class="nav-actions">

        <a href="../Controller/CartController.php?action=index" class="cart-btn">
            🛒 Cart
            <span id="cart-count">0</span>
        </a>

        <a href="../Controller/CustomerController.php?action=profile" class="profile-btn">
            👤 Profile
        </a>

    </div>

</header>


<!-- ================= PAGE HEADER ================= -->

<section class="page-header">

    <h1>Our Menu</h1>

    <p>
        Explore our delicious food and choose your favorite dishes.
    </p>

</section>


<!-- ================= SEARCH & FILTER ================= -->

<section class="menu-section">

    <div class="menu-tools">

        <form class="search-box" method="GET" action="../Controller/FoodController.php">
<input type="hidden" name="action" value="menu">

            <input
                type="text"
                name="search" id="food-search"
                placeholder="Search food..."
            >

            <button id="search-btn">
                🔍 Search
            </button>
</form>

        </div>


        <div class="category-filter">

            <button class="filter-btn active" data-category="all">
                All
            </button>

            <?php foreach (($categories ?? []) as $category): ?>
                <a class="filter-btn"
                   href="../Controller/FoodController.php?action=menu&category=<?= (int)$category['category_id'] ?>">
                    <?= htmlspecialchars($category['category_name'] ?? '') ?>
                </a>
            <?php endforeach; ?>

        </div>

    </div>


    <!-- ================= FOOD GRID ================= -->

    <div class="menu-grid">
<?php foreach (($foods ?? []) as $food): ?>
<div class="menu-food-card" data-category="<?= htmlspecialchars(strtolower($food['category_name'] ?? '')) ?>">
<img src="<?= htmlspecialchars($food['image'] ?? '') ?>" alt="<?= htmlspecialchars($food['food_name'] ?? '') ?>">
<div class="menu-food-info"><span><?= htmlspecialchars($food['category_name'] ?? '') ?></span><h3><?= htmlspecialchars($food['food_name'] ?? '') ?></h3><p><?= htmlspecialchars($food['description'] ?? '') ?></p><div class="menu-price-row"><strong>৳<?= htmlspecialchars($food['price'] ?? 0) ?></strong><a href="../Controller/FoodController.php?action=details&id=<?= (int)$food['food_id'] ?>" class="details-btn">Details</a></div></div></div>
<?php endforeach; ?>
</div>

<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="footer-container">

        <div class="footer-column">

            <h2>Dine<span>Ease</span></h2>

            <p>
                Your easy and convenient online
                restaurant ordering system.
            </p>

        </div>

        <div class="footer-column">

            <h3>Quick Links</h3>

            <a href="../Controller/CustomerController.php?action=dashboard">Home</a>
            <a href="../Controller/FoodController.php?action=menu">Menu</a>
            <a href="../Controller/ReservationController.php?action=index">Reservation</a>
            <a href="../Controller/OrderController.php?action=history">My Orders</a>

        </div>

        <div class="footer-column">

            <h3>Customer</h3>

            <a href="../Controller/CartController.php?action=index">Shopping Cart</a>
            <a href="../Controller/CustomerController.php?action=profile">My Profile</a>
            <a href="../Controller/OrderController.php?action=history">Order History</a>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            &copy; 2026 DineEase. All Rights Reserved.
        </p>

    </div>

</footer>


<script src="../Controller/customer.js"></script>

</body>
</html>