<?php
// DineEase - Customer Orders
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>DineEase - My Orders</title>

    <link
        rel="stylesheet"
        href="customer.css"
    >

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
                <a href="index.php">
                    Home
                </a>
            </li>

            <li>
                <a href="menu.php">
                    Menu
                </a>
            </li>

            <li>
                <a href="reservations.php">
                    Reservation
                </a>
            </li>

            <li>
                <a
                    href="orders.php"
                    class="active">
                    My Orders
                </a>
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


<!-- PAGE HEADER -->

<section class="page-header">

    <h1>
        My Orders
    </h1>

    <p>
        View and track your previous and current orders.
    </p>

</section>


<!-- ORDERS -->

<section class="orders-section">

    <div class="orders-container">


        <!-- CURRENT ORDER -->

        <div class="order-card">

            <div class="order-header">

                <div>

                    <h3>
                        Order #DE1001
                    </h3>

                    <p>
                        August 19, 2026
                    </p>

                </div>

                <span class="order-status processing">
                    Processing
                </span>

            </div>


            <div class="order-body">

                <div class="order-food">

                    <img
                        src="../image/burger.jpg"
                        alt="Burger"
                    >

                    <div>

                        <h4>
                            Classic Beef Burger
                        </h4>

                        <p>
                            Quantity: 1
                        </p>

                    </div>

                    <strong>
                        ৳350
                    </strong>

                </div>


                <div class="order-food">

                    <img
                        src="../image/pizza.jpg"
                        alt="Pizza"
                    >

                    <div>

                        <h4>
                            Chicken Pizza
                        </h4>

                        <p>
                            Quantity: 1
                        </p>

                    </div>

                    <strong>
                        ৳650
                    </strong>

                </div>

            </div>


            <div class="order-footer">

                <strong>
                    Total: ৳1110
                </strong>

                <a
                    href="#"
                    class="details-btn">

                    Track Order

                </a>

            </div>

        </div>


        <!-- COMPLETED ORDER -->

        <div class="order-card">

            <div class="order-header">

                <div>

                    <h3>
                        Order #DE0987
                    </h3>

                    <p>
                        August 15, 2026
                    </p>

                </div>

                <span class="order-status completed">
                    Completed
                </span>

            </div>


            <div class="order-body">

                <div class="order-food">

                    <img
                        src="../image/pasta.jpg"
                        alt="Pasta"
                    >

                    <div>

                        <h4>
                            Creamy Chicken Pasta
                        </h4>

                        <p>
                            Quantity: 2
                        </p>

                    </div>

                    <strong>
                        ৳900
                    </strong>

                </div>

            </div>


            <div class="order-footer">

                <strong>
                    Total: ৳960
                </strong>

                <a
                    href="#"
                    class="details-btn">

                    View Details

                </a>

            </div>

        </div>


        <!-- CANCELLED ORDER -->

        <div class="order-card">

            <div class="order-header">

                <div>

                    <h3>
                        Order #DE0945
                    </h3>

                    <p>
                        August 10, 2026
                    </p>

                </div>

                <span class="order-status cancelled">
                    Cancelled
                </span>

            </div>


            <div class="order-body">

                <div class="order-food">

                    <img
                        src="../image/steak.jpg"
                        alt="Steak"
                    >

                    <div>

                        <h4>
                            Grilled Beef Steak
                        </h4>

                        <p>
                            Quantity: 1
                        </p>

                    </div>

                    <strong>
                        ৳850
                    </strong>

                </div>

            </div>


            <div class="order-footer">

                <strong>
                    Total: ৳910
                </strong>

                <a
                    href="menu.php"
                    class="details-btn">

                    Order Again

                </a>

            </div>

        </div>


    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>