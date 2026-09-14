<?php $order=$order??[]; $payment=$payment??[]; ?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Payment Status</title>
        <link rel="stylesheet" href="../View/customer.css">
    </head>
    <body>
        <header class="navbar">
            <div class="logo">
                <a href="../Controller/CustomerController.php?action=dashboard">Dine<span>Ease</span></a>
            </div>
        </header>
        <section class="page-header">
            <h1>Payment Status</h1>
            <p>Order #<?= (int)($order['order_id']??0) ?></p>
            <p>Method: <?= htmlspecialchars($payment['payment_method']??'Not available') ?></p>
            <p>Status: <strong><?= htmlspecialchars($payment['payment_status']??'Not available') ?></strong></p>
            <p>Amount: ৳<?= htmlspecialchars($payment['amount']??$order['total_amount']??0) ?></p>
            <a class="btn primary-btn" href="../Controller/OrderController.php?action=history">My Orders</a>
        </section>
    </body>
</html>