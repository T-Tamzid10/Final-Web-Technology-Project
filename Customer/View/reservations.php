<?php
// DineEase - Customer Reservation Page
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>DineEase - Reservations</title>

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
                <a
                    href="reservations.php"
                    class="active">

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


<!-- PAGE HEADER -->

<section class="page-header">

    <h1>
        Table Reservation
    </h1>

    <p>
        Reserve your table and enjoy your dining experience.
    </p>

</section>


<!-- RESERVATION -->

<section class="reservation-section">

    <div class="reservation-container">


        <!-- RESERVATION FORM -->

        <div class="reservation-form">

            <h2>
                Make a Reservation
            </h2>

            <p class="form-description">
                Please provide your reservation details.
            </p>


            <form id="reservation-form">


                <div class="form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        placeholder="Enter your name"
                        required
                    >

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Date
                        </label>

                        <input
                            type="date"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Time
                        </label>

                        <input
                            type="time"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        Number of Guests
                    </label>

                    <select required>

                        <option value="">
                            Select guests
                        </option>

                        <option>
                            1 Guest
                        </option>

                        <option>
                            2 Guests
                        </option>

                        <option>
                            3 Guests
                        </option>

                        <option>
                            4 Guests
                        </option>

                        <option>
                            5 Guests
                        </option>

                        <option>
                            6 Guests
                        </option>

                        <option>
                            7+ Guests
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Special Request
                    </label>

                    <textarea
                        rows="4"
                        placeholder="Any special request?"
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="place-order-btn">

                    Reserve Table

                </button>

            </form>

        </div>


        <!-- RESERVATION INFO -->

        <div class="reservation-info">

            <h2>
                Restaurant Information
            </h2>

            <div class="info-item">

                <strong>
                    📍 Address
                </strong>

                <p>
                    Dhaka, Bangladesh
                </p>

            </div>


            <div class="info-item">

                <strong>
                    🕐 Opening Hours
                </strong>

                <p>
                    Saturday - Thursday
                    <br>
                    10:00 AM - 11:00 PM
                </p>

            </div>


            <div class="info-item">

                <strong>
                    📞 Contact
                </strong>

                <p>
                    +880 1XXX-XXXXXX
                </p>

            </div>


            <div class="reservation-note">

                <strong>
                    Please Note
                </strong>

                <p>
                    Reservations should be made at least
                    1 hour before your preferred dining time.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- MY RESERVATIONS -->

<section class="my-reservations">

    <div class="section-heading">

        <p>YOUR BOOKINGS</p>

        <h2>
            My Reservations
        </h2>

    </div>


    <div class="reservation-card">

        <div>

            <h3>
                Reservation #RS1001
            </h3>

            <p>
                📅 August 22, 2026
            </p>

            <p>
                🕐 7:30 PM
            </p>

            <p>
                👥 4 Guests
            </p>

        </div>


        <span class="reservation-status confirmed">
            Confirmed
        </span>

    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>