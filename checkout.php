<?php
session_start();
require_once 'dbconfig.inc.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'Customer') {
    header("Location: login.php");
    exit;
}

$basket = isset($_SESSION['basket']) ? $_SESSION['basket'] : array();
if (empty($basket)) {
    header("Location: basket.php");
    exit;
}

$errors = array();
$orderComplete = false;
$orderId = '';
$orderTotal = 0;

foreach ($basket as $item) {
    $orderTotal += $item['unit_price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cardholderName = trim($_POST['cardholder_name'] ?? '');
    $cardNumber = trim($_POST['card_number'] ?? '');
    $expiryMonth = $_POST['expiry_month'] ?? '';
    $expiryYear = $_POST['expiry_year'] ?? '';
    $cvv = trim($_POST['cvv'] ?? '');

    if (empty($cardholderName)) $errors[] = "Cardholder Name is required.";
    if (empty($cardNumber)) {
        $errors[] = "Card Number is required.";
    } elseif (!ctype_digit($cardNumber) || strlen($cardNumber) != 16) {
        $errors[] = "Card Number must be exactly 16 digits.";
    }
    if (empty($expiryMonth)) $errors[] = "Expiry Month is required.";
    if (empty($expiryYear)) $errors[] = "Expiry Year is required.";
    if (empty($cvv)) {
        $errors[] = "CVV is required.";
    } elseif (!ctype_digit($cvv) || strlen($cvv) != 3) {
        $errors[] = "CVV must be exactly 3 digits.";
    }

    if (empty($errors)) {
        $orderId = '1' . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);

        $orderStmt = $pdo->prepare("INSERT INTO orders (order_id, user_id, total_amount) VALUES (:order_id, :user_id, :total_amount)");
        $orderStmt->execute(array(':order_id' => $orderId, ':user_id' => $_SESSION['user_id'], ':total_amount' => $orderTotal));

        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity)");
        foreach ($basket as $item) {
            $itemStmt->execute(array(
                ':order_id' => $orderId, ':product_id' => $item['product_id'],
                ':product_name' => $item['product_name'], ':unit_price' => $item['unit_price'], ':quantity' => $item['quantity']
            ));
            $updateQtyStmt = $pdo->prepare("UPDATE products SET quantity = quantity - :qty WHERE product_id = :pid");
            $updateQtyStmt->execute(array(':qty' => $item['quantity'], ':pid' => $item['product_id']));
        }

        unset($_SESSION['basket']);
        $orderComplete = true;
    }
}

$currentYear = intval(date('Y'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main class="checkout-container">
            <h2>Checkout</h2>

            <?php if ($orderComplete): ?>
                <div class="order-success">
                    <h3>Order Placed Successfully!</h3>
                    <p><strong>Order ID:</strong> <?php echo $orderId; ?></p>
                    <p><strong>Order Total:</strong> $<?php echo number_format($orderTotal, 2); ?></p>
                    <p>Thank you for your purchase!</p>
                    <p><a href="products.php" class="btn btn-continue">Continue Shopping</a></p>
                </div>
            <?php else: ?>

                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th class="numeric">Unit Price</th>
                                <th class="numeric">Quantity</th>
                                <th class="numeric">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($basket as $item): ?>
                                <tr>
                                    <td><img src="images/<?php echo htmlspecialchars($item['default_photo']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="60"></td>
                                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td class="numeric">$<?php echo number_format($item['unit_price'], 2); ?></td>
                                    <td class="numeric"><?php echo $item['quantity']; ?></td>
                                    <td class="numeric">$<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="total-row" style="text-align: right; padding: 10px 0;"><strong>Total: $<?php echo number_format($orderTotal, 2); ?></strong></p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="error-section">
                        <h4>Please correct the following errors:</h4>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="checkout-form">
                    <h3>Payment Information</h3>
                    <form method="post" action="checkout.php">
                        <fieldset>
                            <legend>Credit Card Details</legend>
                            <div class="form-row">
                                <label for="cardholder_name">Cardholder Name:</label>
                                <input type="text" id="cardholder_name" name="cardholder_name" placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['cardholder_name'] ?? ''); ?>">
                            </div>
                            <div class="form-row">
                                <label for="card_number">Card Number (16 digits):</label>
                                <input type="text" id="card_number" name="card_number" placeholder="1234567890123456" maxlength="16" value="<?php echo htmlspecialchars($_POST['card_number'] ?? ''); ?>">
                            </div>
                            <div class="form-row">
                                <label for="expiry_month">Expiry Month:</label>
                                <select id="expiry_month" name="expiry_month">
                                    <option value="">-- Month --</option>
                                    <?php for ($m = 1; $m <= 12; $m++): ?>
                                        <option value="<?php echo str_pad($m, 2, '0', STR_PAD_LEFT); ?>" <?php echo (isset($_POST['expiry_month']) && $_POST['expiry_month'] == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : ''; ?>>
                                            <?php echo str_pad($m, 2, '0', STR_PAD_LEFT); ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="form-row">
                                <label for="expiry_year">Expiry Year:</label>
                                <select id="expiry_year" name="expiry_year">
                                    <option value="">-- Year --</option>
                                    <?php for ($y = $currentYear; $y <= $currentYear + 10; $y++): ?>
                                        <option value="<?php echo $y; ?>" <?php echo (isset($_POST['expiry_year']) && $_POST['expiry_year'] == $y) ? 'selected' : ''; ?>>
                                            <?php echo $y; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="form-row">
                                <label for="cvv">CVV (3 digits):</label>
                                <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" value="<?php echo htmlspecialchars($_POST['cvv'] ?? ''); ?>">
                            </div>
                        </fieldset>

                        <button type="submit" class="btn-place-order">Place Order</button>
                    </form>
                </div>

                <p style="text-align: center; margin-top: 20px;"><a href="basket.php">Back to Basket</a></p>

            <?php endif; ?>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>