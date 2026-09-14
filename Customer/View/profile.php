<?php
// DineEase - Customer Profile
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>DineEase - My Profile</title>
<link rel="stylesheet" href="../View/customer.css">
</head>

<body>




<header class="navbar">

    <div class="logo">

        <a href="../Controller/CustomerController.php?action=dashboard">
            Dine<span>Ease</span>
        </a>

    </div>


    <nav>

        <ul class="nav-links">

            <li>
                <a href="../Controller/CustomerController.php?action=dashboard">
                    Home
                </a>
            </li>

            <li>
                <a href="../Controller/FoodController.php?action=menu">
                    Menu
                </a>
            </li>

            <li>
                <a href="../Controller/ReservationController.php?action=index">
                    Reservation
                </a>
            </li>

            <li>
                <a href="../Controller/OrderController.php?action=history">
                    My Orders
                </a>
            </li>

        </ul>

    </nav>


    <div class="nav-actions">

        <a
            href="../Controller/CartController.php?action=index"
            class="cart-btn">

            🛒 Cart

            <span id="cart-count">
                0
            </span>

        </a>

        <a
            href="../Controller/CustomerController.php?action=profile"
            class="profile-btn">

            👤 Profile

        </a>

    </div>

</header>




<section class="profile-section">

    <div class="profile-container">


       

        <aside class="profile-sidebar">

            <div class="profile-avatar">
                TA
            </div>

            <h2>
                Toufiq Ahammed
            </h2>

            <p>
                Customer
            </p>


            <div class="profile-menu">

                <a
                    href="#personal"
                    class="profile-menu-item active">

                    👤 Personal Information

                </a>

                <a
                    href="#password"
                    class="profile-menu-item">

                    🔒 Change Password

                </a>

                <a
                    href="../Controller/OrderController.php?action=history"
                    class="profile-menu-item">

                    📦 My Orders

                </a>

                <a
                    href="../Controller/ReservationController.php?action=index"
                    class="profile-menu-item">

                    🪑 Reservations

                </a>

                <a
                    href="../../Login/Controller/LogoutController.php"
                    class="profile-menu-item logout-link">

                    🚪 Logout

                </a>

            </div>

        </aside>


        

        <main class="profile-content">


          

            <div
                class="profile-panel"
                id="personal">

                <div class="panel-header">

                    <div>

                        <p>
                            ACCOUNT
                        </p>

                        <h2>
                            Personal Information
                        </h2>

                    </div>

                    <button
                        class="edit-profile-btn">

                        Edit Profile

                    </button>

                </div>


                <form id="profile-form" method="POST" action="../Controller/CustomerController.php?action=updateProfile">


                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name" value="<?= htmlspecialchars($customer['name'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email" value="<?= htmlspecialchars($customer['email'] ?? '') ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Date of Birth
                            </label>

                            <input
                                type="date"
                                name="date_of_birth" value="<?= htmlspecialchars($customer['date_of_birth'] ?? '') ?>"
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label>
                            Address
                        </label>

                        <textarea
                            rows="4"
                            disabled
                        >Dhaka, Bangladesh</textarea>

                    </div>


                    <button
                        type="submit"
                        class="save-profile-btn"
                        style="display:none;">

                        Save Changes

                    </button>

                </form>

            </div>


          

            <div
                class="profile-panel"
                id="password">

                <div class="panel-header">

                    <div>

                        <p>
                            SECURITY
                        </p>

                        <h2>
                            Change Password
                        </h2>

                    </div>

                </div>


                <form method="POST" action="../Controller/CustomerController.php?action=changePassword">

                    <div class="form-group">

                        <label>
                            Current Password
                        </label>

                        <input
                            type="password"
                            name="current_password" placeholder="Current password" required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            New Password
                        </label>

                        <input
                            type="password"
                            name="new_password" placeholder="New password" required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="confirm_password" placeholder="Confirm new password" required
                        >

                    </div>


                    <button
                        type="submit"
                        class="save-profile-btn">

                        Change Password

                    </button>

                </form>

            </div>

        </main>

    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>