<?php
// Customer Home Page
// Backend/database connection can be added later.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Restaurant</title>

    <!-- External CSS -->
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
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


    <!-- ================= HERO SECTION ================= -->

    <section class="hero">

        <div class="hero-overlay">

            <div class="hero-content">

                <p class="hero-small-title">
                    WELCOME TO DINEEASE
                </p>

                <h1>
                    Delicious Food,<br>
                    Delivered With Love
                </h1>

                <p>
                    Discover delicious meals, order your favorite dishes,
                    reserve a table and enjoy a wonderful dining experience.
                </p>

                <div class="hero-buttons">

                    <a href="menu.php" class="btn primary-btn">
                        Explore Menu
                    </a>

                    <a href="reservations.php" class="btn secondary-btn">
                        Reserve a Table
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= CATEGORIES ================= -->

    <section class="categories-section">

        <div class="section-heading">

            <p>EXPLORE OUR MENU</p>

            <h2>Food Categories</h2>

        </div>

        <div class="category-container">

            <a href="menu.php?category=appetizer" class="category-card">
                <div class="category-icon">🥗</div>
                <h3>Appetizers</h3>
                <p>Start your meal with delicious appetizers.</p>
            </a>

            <a href="menu.php?category=main-course" class="category-card">
                <div class="category-icon">🍽️</div>
                <h3>Main Course</h3>
                <p>Enjoy our delicious main dishes.</p>
            </a>

            <a href="menu.php?category=pizza" class="category-card">
                <div class="category-icon">🍕</div>
                <h3>Pizza</h3>
                <p>Freshly prepared delicious pizzas.</p>
            </a>

            <a href="menu.php?category=burger" class="category-card">
                <div class="category-icon">🍔</div>
                <h3>Burgers</h3>
                <p>Juicy burgers prepared with fresh ingredients.</p>
            </a>

            <a href="menu.php?category=dessert" class="category-card">
                <div class="category-icon">🍰</div>
                <h3>Desserts</h3>
                <p>Sweet treats to finish your meal.</p>
            </a>

            <a href="menu.php?category=drinks" class="category-card">
                <div class="category-icon">🥤</div>
                <h3>Drinks</h3>
                <p>Refreshing drinks for every occasion.</p>
            </a>

        </div>

    </section>


    <!-- ================= POPULAR FOOD ================= -->

    <section class="food-section">

        <div class="section-heading">

            <p>OUR SPECIALS</p>

            <h2>Popular Dishes</h2>

            <span>
                Try our customer's favorite dishes.
            </span>

        </div>


        <div class="food-container">

            <!-- Food Card 1 -->

            <div class="food-card">

                <div class="food-image">
                    <img src="../image/burger.jpg" alt="Classic Burger">
                </div>

                <div class="food-info">

                    <span class="food-category">
                        Burger
                    </span>

                    <h3>Classic Beef Burger</h3>

                    <p>
                        Juicy beef patty with fresh vegetables,
                        cheese and special sauce.
                    </p>

                    <div class="food-bottom">

                        <strong>
                            ৳350
                        </strong>

                        <button
                            class="add-cart"
                            data-name="Classic Beef Burger"
                            data-price="350">
                            Add to Cart
                        </button>

                    </div>

                </div>

            </div>


            <!-- Food Card 2 -->

            <div class="food-card">

                <div class="food-image">
                    <img src="../image/pizza.jpg" alt="Chicken Pizza">
                </div>

                <div class="food-info">

                    <span class="food-category">
                        Pizza
                    </span>

                    <h3>Chicken Pizza</h3>

                    <p>
                        Delicious chicken pizza topped with
                        mozzarella cheese and fresh vegetables.
                    </p>

                    <div class="food-bottom">

                        <strong>
                            ৳650
                        </strong>

                        <button
                            class="add-cart"
                            data-name="Chicken Pizza"
                            data-price="650">
                            Add to Cart
                        </button>

                    </div>

                </div>

            </div>


            <!-- Food Card 3 -->

            <div class="food-card">

                <div class="food-image">
                    <img src="../image/pasta.jpg" alt="Creamy Pasta">
                </div>

                <div class="food-info">

                    <span class="food-category">
                        Main Course
                    </span>

                    <h3>Creamy Chicken Pasta</h3>

                    <p>
                        Creamy pasta prepared with chicken,
                        herbs and our special sauce.
                    </p>

                    <div class="food-bottom">

                        <strong>
                            ৳450
                        </strong>

                        <button
                            class="add-cart"
                            data-name="Creamy Chicken Pasta"
                            data-price="450">
                            Add to Cart
                        </button>

                    </div>

                </div>

            </div>


            <!-- Food Card 4 -->

            <div class="food-card">

                <div class="food-image">
                    <img src="../image/steak.jpg" alt="Grilled Steak">
                </div>

                <div class="food-info">

                    <span class="food-category">
                        Main Course
                    </span>

                    <h3>Grilled Beef Steak</h3>

                    <p>
                        Tender grilled beef steak served with
                        vegetables and special sauce.
                    </p>

                    <div class="food-bottom">

                        <strong>
                            ৳850
                        </strong>

                        <button
                            class="add-cart"
                            data-name="Grilled Beef Steak"
                            data-price="850">
                            Add to Cart
                        </button>

                    </div>

                </div>

            </div>

        </div>


        <div class="view-menu">

            <a href="menu.php" class="btn primary-btn">
                View Full Menu
            </a>

        </div>

    </section>


    <!-- ================= WHY CHOOSE US ================= -->

    <section class="why-section">

        <div class="section-heading">

            <p>WHY DINEEASE?</p>

            <h2>We Make Dining Easier</h2>

        </div>


        <div class="why-container">

            <div class="why-card">

                <div class="why-icon">
                    🍴
                </div>

                <h3>Quality Food</h3>

                <p>
                    We provide delicious food prepared
                    with fresh and quality ingredients.
                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">
                    ⚡
                </div>

                <h3>Fast Ordering</h3>

                <p>
                    Order your favorite food quickly
                    through our online ordering system.
                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">
                    🪑
                </div>

                <h3>Easy Reservation</h3>

                <p>
                    Reserve your table online without
                    waiting at the restaurant.
                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">
                    💳
                </div>

                <h3>Easy Payment</h3>

                <p>
                    Make secure and convenient payments
                    for your orders.
                </p>

            </div>

        </div>

    </section>


    <!-- ================= RESERVATION CTA ================= -->

    <section class="reservation-cta">

        <div class="reservation-content">

            <p>ENJOY A GREAT DINING EXPERIENCE</p>

            <h2>Reserve Your Table Today</h2>

            <p>
                Planning a dinner with family or friends?
                Reserve your table in advance.
            </p>

            <a href="reservations.php" class="btn secondary-btn">
                Make a Reservation
            </a>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer class="footer">

        <div class="footer-container">

            <div class="footer-column">

                <h2>Dine<span>Ease</span></h2>

                <p>
                    Your easy and convenient online
                    restaurant management and ordering system.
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

                <h3>Customer Service</h3>

                <a href="profile.php">My Account</a>
                <a href="orders.php">Order History</a>
                <a href="cart.php">Shopping Cart</a>

            </div>


            <div class="footer-column">

                <h3>Contact</h3>

                <p>📍 Dhaka, Bangladesh</p>
                <p>📞 +880 1XXX-XXXXXX</p>
                <p>✉ info@dineease.com</p>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                &copy; 2026 DineEase. All Rights Reserved.
            </p>

        </div>

    </footer>


    <!-- External JavaScript -->
    <script src=".. /Controller/customer.js"></script>

</body>
</html>