<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productId <= 0) {
    echo "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Error</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>";
    require_once 'header.inc.php';
    echo "<main class='form-container'><h2>Error</h2><p>Invalid product ID. <a href='products.php'>Back to Products</a></p></main>";
    require_once 'footer.inc.php';
    echo "</body></html>";
    exit;
}

$stmt = $pdo->prepare("SELECT product_id AS productId, product_name AS productName, category, description, price, quantity, rating, photo1, photo2, photo3, defaultPhoto FROM products WHERE product_id = :id");
$stmt->execute(array(':id' => $productId));
$row = $stmt->fetch();

if ($row) {
    $product = new Product(
        $row['productId'], $row['productName'], $row['category'], $row['description'],
        $row['price'], $row['quantity'], $row['rating'],
        $row['photo1'] ?? null, $row['photo2'] ?? null, $row['photo3'] ?? null, $row['defaultPhoto'] ?? null
    );
}

if (!$product) {
    echo "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Error</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>";
    require_once 'header.inc.php';
    echo "<main class='form-container'><h2>Error</h2><p>Product not found. <a href='products.php'>Back to Products</a></p></main>";
    require_once 'footer.inc.php';
    echo "</body></html>";
    exit;
}

$currentPhoto = $product->getDefaultPhoto();
if (isset($_GET['photo'])) {
    $photoNum = intval($_GET['photo']);
    if ($photoNum == 1) $currentPhoto = $product->getPhoto1();
    elseif ($photoNum == 2) $currentPhoto = $product->getPhoto2();
    elseif ($photoNum == 3) $currentPhoto = $product->getPhoto3();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product->getProductName()); ?> | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main>
            <?php echo $product->displayProductPage($currentPhoto); ?>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>