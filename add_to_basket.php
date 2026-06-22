<?php
session_start();
require_once 'dbconfig.inc.php';

$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productId <= 0) {
    header("Location: products.php");
    exit;
}

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'Customer') {
    $_SESSION['return_url'] = 'add_to_basket.php?id=' . $productId;
    header("Location: login.php");
    exit;
}

$error = '';

$stmt = $pdo->prepare("SELECT product_id, product_name, price, quantity, defaultPhoto FROM products WHERE product_id = :id");
$stmt->execute(array(':id' => $productId));
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

    if ($quantity <= 0) {
        $error = "Quantity must be a positive integer.";
    } elseif ($quantity > $product['quantity']) {
        $error = "Requested quantity exceeds available stock. Only " . $product['quantity'] . " items available.";
    } else {
        if (!isset($_SESSION['basket'])) {
            $_SESSION['basket'] = array();
        }

        if (isset($_SESSION['basket'][$productId])) {
            $_SESSION['basket'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['basket'][$productId] = array(
                'product_id' => $productId,
                'product_name' => $product['product_name'],
                'unit_price' => $product['price'],
                'quantity' => $quantity,
                'default_photo' => $product['defaultPhoto']
            );
        }

        header("Location: basket.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add to Basket | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main class="form-container">
            <h2>Add to Basket</h2>

            <?php if (!empty($error)): ?>
                <div class="error-section">
                    <p><strong>Error:</strong> <?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="add_to_basket.php?id=<?php echo $productId; ?>">
                <fieldset>
                    <legend>Product Information</legend>
                    <div class="form-row">
                        <label>Product ID:</label>
                        <input type="text" value="<?php echo $product['product_id']; ?>" disabled>
                    </div>
                    <div class="form-row">
                        <label>Product Name:</label>
                        <input type="text" value="<?php echo htmlspecialchars($product['product_name']); ?>" disabled>
                    </div>
                    <div class="form-row">
                        <label>Unit Price:</label>
                        <input type="text" value="$<?php echo number_format($product['price'], 2); ?>" disabled>
                    </div>
                    <div class="form-row">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                    </div>
                </fieldset>

                <p><button type="submit" class="btn-submit">Add to Basket</button></p>
            </form>

            <p style="text-align: center; margin-top: 15px;"><a href="products.php">Back to Products</a></p>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>