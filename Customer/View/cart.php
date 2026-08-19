<?php
// DineEase - Shopping Cart
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Cart</title>

    <link rel="stylesheet" href="customer.css">

</head>

<body>


<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        <a href="index.php">
            Dine<span>Ease</span>
        </a>
    </div>

    <nav>

        <ul class="nav-links">

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="menu.php">Menu</a>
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


<!-- CART -->

<section class="cart-section">

    <div class="section-heading">

        <p>YOUR ORDER</p>

        <h2>Shopping Cart</h2>

    </div>


    <div class="cart-container">


        <!-- CART ITEMS -->

        <div class="cart-items">


            <div class="cart-item">

                <img
                    src="../image/burger.jpg"
                    alt="Burger"
                >

                <div class="cart-item-info">

                    <h3>
                        Classic Beef Burger
                    </h3>

                    <p>
                        ৳350 per item
                    </p>

                    <div class="quantity-control">

                        <button>
                            −
                        </button>

                        <input
                            type="number"
                            value="1"
                            min="1"
                        >

                        <button>
                            +
                        </button>

                    </div>

                </div>

                <strong>
                    ৳350
                </strong>

                <button class="remove-item">
                    Remove
                </button>

            </div>


            <div class="cart-item">

                <img
                    src="../image/pizza.jpg"
                    alt="Pizza"
                >

                <div class="cart-item-info">

                    <h3>
                        Chicken Pizza
                    </h3>

                    <p>
                        ৳650 per item
                    </p>

                    <div class="quantity-control">

                        <button>
                            −
                        </button>

                        <input
                            type="number"
                            value="1"
                            min="1"
                        >

                        <button>
                            +
                        </button>

                    </div>

                </div>

                <strong>
                    ৳650
                </strong>

                <button class="remove-item">
                    Remove
                </button>

            </div>


        </div>


        <!-- ORDER SUMMARY -->

        <div class="cart-summary">

            <h2>
                Order Summary
            </h2>

            <div class="summary-row">

                <span>
                    Subtotal
                </span>

                <strong>
                    ৳1000
                </strong>

            </div>

            <div class="summary-row">

                <span>
                    Delivery Fee
                </span>

                <strong>
                    ৳60
                </strong>

            </div>

            <div class="summary-row">

                <span>
                    Tax
                </span>

                <strong>
                    ৳50
                </strong>

            </div>

            <hr>

            <div class="summary-total">

                <span>
                    Total
                </span>

                <strong>
                    ৳1110
                </strong>

            </div>

            <a
                href="checkout.php"
                class="checkout-btn">

                Proceed to Checkout

            </a>

            <a
                href="menu.php"
                class="continue-shopping">

                ← Continue Shopping

            </a>

        </div>

    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>