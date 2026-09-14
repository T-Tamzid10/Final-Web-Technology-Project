<?php $order=$order??[]; ?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Track Order</title>
        <link rel="stylesheet" href="../View/customer.css">
    </head>
    <body>
        <header class="navbar">
            <div class="logo">
                <a href="../Controller/CustomerController.php?action=dashboard">Dine<span>Ease</span></a>
            </div>
        </header>
        <section class="page-header">
            <h1>Track Order #<?= (int)($order['order_id']??0) ?></h1>
            <p>Current status: <strong><?= htmlspecialchars($order['status']??'') ?></strong></p>
            <a class="btn primary-btn" href="../Controller/OrderController.php?action=history">Back to Orders</a>
        </section>
    </body>
</html>