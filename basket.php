<?php
session_start();

if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $removeId = intval($_GET['remove']);
    if (isset($_SESSION['basket'][$removeId])) {
        unset($_SESSION['basket'][$removeId]);
    }
    header("Location: basket.php");
    exit;
}

$basket = isset($_SESSION['basket']) ? $_SESSION['basket'] : array();
$basketTotal = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Basket | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main>
            <h2>Shopping Basket</h2>

            <?php if (empty($basket)): ?>
                <div class="empty-basket">
                    <p>Your basket is empty.</p>
                    <p><a href="products.php" class="btn btn-continue">Continue Shopping</a></p>
                </div>
            <?php else: ?>
                <table class="basket-table">
                    <thead>
                        <tr>
                            <th>Product Image</th>
                            <th>Product Name</th>
                            <th class="numeric">Unit Price</th>
                            <th class="numeric">Quantity</th>
                            <th class="numeric">Line Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($basket as $item): ?>
                            <?php
                            $lineTotal = $item['unit_price'] * $item['quantity'];
                            $basketTotal += $lineTotal;
                            ?>
                            <tr>
                                <td><img src="images/<?php echo htmlspecialchars($item['default_photo']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>"></td>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td class="numeric">$<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td class="numeric"><?php echo $item['quantity']; ?></td>
                                <td class="numeric">$<?php echo number_format($lineTotal, 2); ?></td>
                                <td><a href="basket.php?remove=<?php echo $item['product_id']; ?>" class="remove-link">Remove</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="basket-total">Basket Total: $<?php echo number_format($basketTotal, 2); ?></p>

                <div class="basket-actions">
                    <a href="products.php" class="btn btn-continue">Continue Shopping</a>
                    <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
                </div>
            <?php endif; ?>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>