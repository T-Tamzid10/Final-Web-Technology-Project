<?php
// DineEase - Customer Menu Page
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Menu</title>

    <link rel="stylesheet" href="customer.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo">
        <a href="index.php">Dine<span>Ease</span></a>
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php" class="active">Menu</a></li>
            <li><a href="reservations.php">Reservation</a></li>
            <li><a href="orders.php">My Orders</a></li>
        </ul>
    </nav>

    <div class="nav-actions">

        <a href="cart.php" class="cart-btn">
            🛒 Cart
            <span id="cart-count">0</span>
        </a>

        <a href="profile.php" class="profile-btn">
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

        <div class="search-box">

            <input
                type="text"
                id="food-search"
                placeholder="Search food..."
            >

            <button id="search-btn">
                🔍 Search
            </button>

        </div>


        <div class="category-filter">

            <button class="filter-btn active" data-category="all">
                All
            </button>

            <button class="filter-btn" data-category="burger">
                Burgers
            </button>

            <button class="filter-btn" data-category="pizza">
                Pizza
            </button>

            <button class="filter-btn" data-category="main">
                Main Course
            </button>

            <button class="filter-btn" data-category="appetizer">
                Appetizers
            </button>

            <button class="filter-btn" data-category="dessert">
                Desserts
            </button>

        </div>

    </div>


    <!-- ================= FOOD GRID ================= -->

    <div class="menu-grid">


        <!-- Burger -->

        <div class="menu-food-card" data-category="burger">

            <img src="../image/burger.jpg" alt="Classic Beef Burger">

            <div class="menu-food-info">

                <span>Burger</span>

                <h3>Classic Beef Burger</h3>

                <p>
                    Juicy beef patty with cheese, lettuce,
                    tomato and special sauce.
                </p>

                <div class="menu-price-row">

                    <strong>৳350</strong>

                    <a
                        href="food-details.php?id=1"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>


        <!-- Pizza -->

        <div class="menu-food-card" data-category="pizza">

            <img src="../image/pizza.jpg" alt="Chicken Pizza">

            <div class="menu-food-info">

                <span>Pizza</span>

                <h3>Chicken Pizza</h3>

                <p>
                    Fresh chicken, mozzarella cheese,
                    vegetables and special sauce.
                </p>

                <div class="menu-price-row">

                    <strong>৳650</strong>

                    <a
                        href="food-details.php?id=2"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>


        <!-- Pasta -->

        <div class="menu-food-card" data-category="main">

            <img src="../image/pasta.jpg" alt="Chicken Pasta">

            <div class="menu-food-info">

                <span>Main Course</span>

                <h3>Creamy Chicken Pasta</h3>

                <p>
                    Creamy pasta with chicken, herbs
                    and our special sauce.
                </p>

                <div class="menu-price-row">

                    <strong>৳450</strong>

                    <a
                        href="food-details.php?id=3"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>


        <!-- Steak -->

        <div class="menu-food-card" data-category="main">

            <img src="../image/steak.jpg" alt="Grilled Steak">

            <div class="menu-food-info">

                <span>Main Course</span>

                <h3>Grilled Beef Steak</h3>

                <p>
                    Tender grilled beef steak with
                    vegetables and sauce.
                </p>

                <div class="menu-price-row">

                    <strong>৳850</strong>

                    <a
                        href="food-details.php?id=4"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>


        <!-- Salad -->

        <div class="menu-food-card" data-category="appetizer">

            <img src="../image/salad.jpg" alt="Fresh Salad">

            <div class="menu-food-info">

                <span>Appetizer</span>

                <h3>Fresh Garden Salad</h3>

                <p>
                    Fresh vegetables with lettuce,
                    cucumber, tomato and dressing.
                </p>

                <div class="menu-price-row">

                    <strong>৳250</strong>

                    <a
                        href="food-details.php?id=5"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>


        <!-- Dessert -->

        <div class="menu-food-card" data-category="dessert">

            <img src="../image/dessert.jpg" alt="Chocolate Cake">

            <div class="menu-food-info">

                <span>Dessert</span>

                <h3>Chocolate Cake</h3>

                <p>
                    Soft chocolate cake with rich
                    chocolate cream.
                </p>

                <div class="menu-price-row">

                    <strong>৳280</strong>

                    <a
                        href="food-details.php?id=6"
                        class="details-btn">
                        Details
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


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

            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="reservations.php">Reservation</a>
            <a href="orders.php">My Orders</a>

        </div>

        <div class="footer-column">

            <h3>Customer</h3>

            <a href="cart.php">Shopping Cart</a>
            <a href="profile.php">My Profile</a>
            <a href="orders.php">Order History</a>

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