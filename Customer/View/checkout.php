<?php
// DineEase - Checkout Page
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Checkout</title>

   <link rel="stylesheet" href="../View/customer.css">

</head>

<body>


<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">

        <a href="../Controller/CustomerController.php?action=dashboard">
            Dine<span>Ease</span>
        </a>

    </div>

    <nav>

        <ul class="nav-links">

            <li>
                <a href="../Controller/CustomerController.php?action=dashboard">Home</a>
            </li>

            <li>
                <a href="../Controller/FoodController.php?action=menu">Menu</a>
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
            <span id="cart-count">2</span>
        </a>

        <a href="../Controller/CustomerController.php?action=profile" class="profile-btn">
            👤 Profile
        </a>

    </div>

</header>


<!-- CHECKOUT -->

<section class="checkout-section">

    <div class="section-heading">

        <p>COMPLETE YOUR ORDER</p>

        <h2>Checkout</h2>

    </div>


    <div class="checkout-container">


        <!-- CUSTOMER INFORMATION -->

        <div class="checkout-form">

            <h2>
                Customer Information
            </h2>

            <form id="checkout-form" method="POST" action="../Controller/OrderController.php?action=placeOrder">

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your name"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="01XXXXXXXXX"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="example@email.com"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Delivery Address
                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        placeholder="Enter your delivery address"
                        required
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Order Type
                    </label>

                    <div class="radio-options">

                        <label>
                            <input
                                type="radio"
                                name="order_type"
                                value="delivery"
                                checked
                            >
                            Delivery
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="order_type"
                                value="pickup"
                            >
                            Pickup
                        </label>

                    </div>

                </div>


                <h2>
                    Payment Method
                </h2>


                <div class="payment-options">

                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            value="cash"
                            checked
                        >

                        💵 Cash on Delivery

                    </label>


                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            value="card"
                        >

                        💳 Credit/Debit Card

                    </label>


                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment"
                            value="mobile"
                        >

                        📱 Mobile Banking

                    </label>

                </div>


                <button
                    type="submit"
                    class="place-order-btn">

                    Place Order

                </button>

            </form>

        </div>


        <!-- ORDER SUMMARY -->

        <div class="checkout-summary">

            <h2>
                Your Order
            </h2>

            <div class="checkout-item">

                <span>
                    Classic Beef Burger × 1
                </span>

                <strong>
                    ৳350
                </strong>

            </div>


            <div class="checkout-item">

                <span>
                    Chicken Pizza × 1
                </span>

                <strong>
                    ৳650
                </strong>

            </div>


            <hr>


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
                    Delivery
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


            <div class="summary-total">

                <span>
                    Total
                </span>

                <strong>
                    ৳1110
                </strong>

            </div>

        </div>

    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>