<?php $reviews=$reviews??[]; ?>
<!doctype html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>My Reviews</title>
       <link rel="stylesheet" href="../View/customer.css">
    </head>
    <body>
        <header class="navbar">
            <div class="logo">
                <a href="../Controller/CustomerController.php?action=dashboard">Dine<span>Ease</span></a>
            </div>
        </header>
        <section class="cart-section">
            <div class="section-heading">
                <p>CUSTOMER</p>
                <h2>My Reviews</h2>
            </div>
            <div class="cart-items">
                <?php if(!$reviews): ?>
                    <p>No reviews yet.</p>
                <?php endif; ?>
                <?php foreach($reviews as $review): ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <h3><?= htmlspecialchars($review['food_name']??'') ?></h3>
                            <p><?= str_repeat('⭐',(int)($review['rating']??0)) ?></p>
                            <p><?= htmlspecialchars($review['comment']??'') ?></p>
                        </div>
                        <form method="post" action="../Controller/ReviewController.php?action=delete">
                            <input type="hidden" name="review_id" value="<?= (int)$review['review_id'] ?>">
                            <button class="remove-item" type="submit">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </body>
</html>