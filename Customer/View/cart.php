<?php
// DineEase - Shopping Cart
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEase - Cart</title>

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
            <span id="cart-count">0</span>
        </a>

        <a href="../Controller/CustomerController.php?action=profile" class="profile-btn">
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
<?php if (empty($cartItems)): ?><p>Your cart is empty.</p><?php endif; ?>
<?php foreach (($cartItems ?? []) as $item): ?>
<div class="cart-item"><img src="<?= htmlspecialchars($item['image'] ?? '') ?>" alt="<?= htmlspecialchars($item['food_name'] ?? '') ?>"><div class="cart-item-info"><h3><?= htmlspecialchars($item['food_name'] ?? '') ?></h3><p>৳<?= htmlspecialchars($item['price'] ?? 0) ?> per item</p><form method="POST" action="../Controller/CartController.php?action=update"><input type="hidden" name="food_id" value="<?= (int)$item['food_id'] ?>"><input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1"><button type="submit">Update</button></form></div><strong>৳<?= htmlspecialchars($item['item_total'] ?? 0) ?></strong><form method="POST" action="../Controller/CartController.php?action=remove"><input type="hidden" name="food_id" value="<?= (int)$item['food_id'] ?>"><button type="submit" class="remove-item">Remove</button></form></div>
<?php endforeach; ?>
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

                <strong>৳<?= htmlspecialchars($subtotal ?? 0) ?></strong>

            </div>

            <div class="summary-row">

                <span>
                    Delivery Fee
                </span>

                <strong>৳<?= htmlspecialchars($deliveryFee ?? 0) ?></strong>

            </div>

            <div class="summary-row">

                <span>
                    Tax
                </span>

                <strong>৳<?= htmlspecialchars($tax ?? 0) ?></strong>

            </div>

            <hr>

            <div class="summary-total">

                <span>
                    Total
                </span>

                <strong>৳<?= htmlspecialchars($total ?? 0) ?></strong>

            </div>

            <a
                href="../Controller/OrderController.php?action=checkout"
                class="checkout-btn">

                Proceed to Checkout

            </a>

            <a
                href="../Controller/FoodController.php?action=menu"
                class="continue-shopping">

                ← Continue Shopping

            </a>

        </div>

    </div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>