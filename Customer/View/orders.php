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
                <a
                    href="../Controller/OrderController.php?action=history"
                    class="active">
                    My Orders
                </a>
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
<?php if (empty($orders)): ?><p>No orders found.</p><?php endif; ?>
<?php foreach (($orders ?? []) as $order): ?>
<div class="order-card">
<div class="order-header"><div><h3>Order #<?= (int)$order['order_id'] ?></h3><p><?= htmlspecialchars($order['created_at'] ?? '') ?></p></div><span class="order-status <?= htmlspecialchars($order['status'] ?? '') ?>"><?= htmlspecialchars(ucfirst($order['status'] ?? '')) ?></span></div>
<div class="order-footer"><strong>Total: ৳<?= htmlspecialchars($order['total_amount'] ?? 0) ?></strong><a href="../Controller/OrderController.php?action=details&id=<?= (int)$order['order_id'] ?>" class="details-btn">View Details</a><?php if (in_array($order['status'] ?? '', ['pending','processing','preparing','ready'])): ?><a href="../Controller/OrderController.php?action=track&id=<?= (int)$order['order_id'] ?>" class="details-btn">Track Order</a><?php endif; ?></div>
</div>
<?php endforeach; ?>
</div>

</section>


<script src="../Controller/customer.js"></script>

</body>
</html>