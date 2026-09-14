<?php
$order = $order ?? []; $orderItems = $orderItems ?? [];
?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Order Details</title>
        <link rel="stylesheet" href="../View/customer.css">
    </head>
    <body>
        <header class="navbar">
            <div class="logo">
                <a href="../Controller/CustomerController.php?action=dashboard">Dine<span>Ease</span></a>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="../Controller/CustomerController.php?action=dashboard">Home</a></li>
                    <li><a href="../Controller/FoodController.php?action=menu">Menu</a></li>
                    <li><a href="../Controller/ReservationController.php?action=index">Reservation</a></li>
                    <li><a href="../Controller/OrderController.php?action=history">My Orders</a></li>
                </ul>
            </nav>
        </header>
        <section class="cart-section">
            <div class="section-heading">
                <p>ORDER</p>
                <h2>Order #<?= htmlspecialchars($order['order_id'] ?? '') ?></h2>
            </div>
            <div class="cart-container">
                <div class="cart-items">
                    <?php foreach($orderItems as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <h3><?= htmlspecialchars($item['food_name'] ?? '') ?></h3>
                                <p>Qty: <?= (int)($item['quantity'] ?? 0) ?> × ৳<?= htmlspecialchars($item['price'] ?? 0) ?></p>
                            </div>
                            <strong>৳<?= htmlspecialchars(($item['quantity'] ?? 0)*($item['price'] ?? 0)) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Status</span>
                        <strong><?= htmlspecialchars($order['status'] ?? '') ?></strong>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <strong>৳<?= htmlspecialchars($order['total_amount'] ?? 0) ?></strong>
                    </div>
                    <a class="checkout-btn" href="../Controller/OrderController.php?action=track&order_id=<?= (int)($order['order_id'] ?? 0) ?>">Track Order</a>
                    <a class="continue-shopping" href="../Controller/PaymentController.php?action=status&order_id=<?= (int)($order['order_id'] ?? 0) ?>">Payment Status</a>
                </div>
            </div>
        </section>
    </body>
</html>