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

            <li>
                <a href="../Controller/CustomerController.php?action=dashboard">Home</a>
            </li>

            <li>
                <a href="../Controller/FoodController.php?action=menu" class="active">Menu</a>
            </li>

            <li>
                <a href="../Controller/ReservationController.php?action=index">Reservation</a>
            </li>

            <li>
                <a href="../Controller/OrderController.php?action=history">My Orders</a>
            </li>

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


<!-- ================= FOOD DETAILS ================= -->

<section class="food-details-section">

    <div class="food-details-container">


        <!-- Image -->

        <div class="food-details-image">

            <img
                src="<?= htmlspecialchars($food['image'] ?? '') ?>"
                alt="<?= htmlspecialchars($food['food_name'] ?? '') ?>"
            >

        </div>


        <!-- Information -->

        <div class="food-details-info">

            <span class="food-category">
                <?= htmlspecialchars(strtoupper($food['category_name'] ?? '')) ?>
            </span>

            <h1>
                <?= htmlspecialchars($food['food_name'] ?? '') ?>
            </h1>

            <div class="rating">
                ⭐⭐⭐⭐⭐
                <span>(124 Reviews)</span>
            </div>

            <h2 class="details-price">
                ৳<?= htmlspecialchars($food['price'] ?? 0) ?>
            </h2>

            <p>
                Our <?= htmlspecialchars($food['food_name'] ?? '') ?> is prepared with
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

            <form method="POST" action="../Controller/CartController.php?action=add">
                <input type="hidden" name="food_id" value="<?= (int)$food['food_id'] ?>">
                <input type="number" name="quantity" value="1" min="1" max="20">
                <button type="submit" class="details-add-cart">Add to Cart</button>
            </form>


            <a
                href="../Controller/FoodController.php?action=menu"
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

            <a href="../Controller/CustomerController.php?action=dashboard">Home</a>
            <a href="../Controller/FoodController.php?action=menu">Menu</a>
            <a href="../Controller/CartController.php?action=index">Cart</a>

        </div>

        <div class="footer-column">

            <h3>Customer</h3>

            <a href="../Controller/CustomerController.php?action=profile">Profile</a>
            <a href="../Controller/OrderController.php?action=history">My Orders</a>
            <a href="../Controller/ReservationController.php?action=index">Reservations</a>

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