<?php
// DineEase - Food Details Page

$food_id = $_GET['id'] ?? 1;

/*
    Later this ID will be used to retrieve
    food information from MySQL.
*/
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Food Details</title>

    <link rel="stylesheet" href="../css/customer.css">

</head>

<body>


<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo">
        <a href="index.php">Dine<span>Ease</span></a>
    </div>

    <nav>

        <ul class="nav-links">

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="menu.php" class="active">Menu</a>
            </li>

            <li>
                <a href="reservations.php">Reservation</a>
            </li>

            <li>
                <a href="orders.php">My Orders</a>
            </li>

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


<!-- ================= FOOD DETAILS ================= -->

<section class="food-details-section">

    <div class="food-details-container">


        <!-- Image -->

        <div class="food-details-image">

            <img
                src="../image/burger.jpg"
                alt="Classic Beef Burger"
            >

        </div>


        <!-- Information -->

        <div class="food-details-info">

            <span class="food-category">
                BURGER
            </span>

            <h1>
                Classic Beef Burger
            </h1>

            <div class="rating">
                ⭐⭐⭐⭐⭐
                <span>(124 Reviews)</span>
            </div>

            <h2 class="details-price">
                ৳350
            </h2>

            <p>
                Our Classic Beef Burger is prepared with
                a juicy beef patty, fresh lettuce, tomato,
                cheese and our special homemade sauce.
            </p>


            <div class="food-features">

                <div>
                    <strong>🥩</strong>
                    <span>Fresh Beef</span>
                </div>

                <div>
                    <strong>🧀</strong>
                    <span>Cheese</span>
                </div>

                <div>
                    <strong>🥬</strong>
                    <span>Fresh Vegetables</span>
                </div>

            </div>


            <!-- Quantity -->

            <div class="quantity-section">

                <label>
                    Quantity
                </label>

                <div class="quantity-control">

                    <button id="quantity-minus">
                        −
                    </button>

                    <input
                        type="number"
                        id="food-quantity"
                        value="1"
                        min="1"
                        max="20"
                    >

                    <button id="quantity-plus">
                        +
                    </button>

                </div>

            </div>


            <!-- Add Cart -->

            <button
                class="details-add-cart"
                id="details-add-cart">

                Add to Cart

            </button>


            <a
                href="menu.php"
                class="back-menu">

                ← Back to Menu

            </a>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="footer-container">

        <div class="footer-column">

            <h2>Dine<span>Ease</span></h2>

            <p>
                Delicious food made easier.
            </p>

        </div>

        <div class="footer-column">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="cart.php">Cart</a>

        </div>

        <div class="footer-column">

            <h3>Customer</h3>

            <a href="profile.php">Profile</a>
            <a href="orders.php">My Orders</a>
            <a href="reservations.php">Reservations</a>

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