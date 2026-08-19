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
                <a href="orders.php">
                    My Orders
                </a>
            </li>

        </ul>

    </nav>


    <div class="nav-actions">

        <a
            href="cart.php"
            class="cart-btn">

            🛒 Cart

            <span id="cart-count">
                0
            </span>

        </a>

        <a
            href="profile.php"
            class="profile-btn">

            👤 Profile

        </a>

    </div>

</header>


<!-- PROFILE -->

<section class="profile-section">

    <div class="profile-container">


        <!-- PROFILE SIDEBAR -->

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
                    href="orders.php"
                    class="profile-menu-item">

                    📦 My Orders

                </a>

                <a
                    href="reservations.php"
                    class="profile-menu-item">

                    🪑 Reservations

                </a>

                <a
                    href="#"
                    class="profile-menu-item logout-link">

                    🚪 Logout

                </a>

            </div>

        </aside>


        <!-- PROFILE CONTENT -->

        <main class="profile-content">


            <!-- PERSONAL INFORMATION -->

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


                <form id="profile-form">


                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                value="Toufiq Ahammed"
                                disabled
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                value="customer@example.com"
                                disabled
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
                                value="+880 1XXX-XXXXXX"
                                disabled
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Date of Birth
                            </label>

                            <input
                                type="date"
                                value="2000-01-01"
                                disabled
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


            <!-- PASSWORD -->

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


                <form>

                    <div class="form-group">

                        <label>
                            Current Password
                        </label>

                        <input
                            type="password"
                            placeholder="Current password"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            New Password
                        </label>

                        <input
                            type="password"
                            placeholder="New password"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            placeholder="Confirm new password"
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