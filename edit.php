<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'Employee') {
    header("Location: login.php");
    exit;
}

$errors = array();
$success = false;

$productId = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['product_id']) ? intval($_POST['product_id']) : 0);

if ($productId <= 0) {
    echo "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Error</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>";
    require_once 'header.inc.php';
    echo "<main class='form-container'><h2>Error</h2><p>Invalid product ID.</p></main>";
    require_once 'footer.inc.php';
    echo "</body></html>";
    exit;
}

$stmt = $pdo->prepare("SELECT product_id AS productId, product_name AS productName, category, description, price, quantity, rating, photo1, photo2, photo3, defaultPhoto FROM products WHERE product_id = :id");
$stmt->execute(array(':id' => $productId));
$product = $stmt->fetchObject('Product');

if (!$product) {
    echo "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>Error</title><link rel=\"stylesheet\" href=\"style.css\"></head><body>";
    require_once 'header.inc.php';
    echo "<main class='form-container'><h2>Error</h2><p>Product not found.</p></main>";
    require_once 'footer.inc.php';
    echo "</body></html>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_changes'])) {
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $defaultPhoto = $_POST['default_photo'] ?? 'photo1';

    if ($price === '' || !is_numeric($price) || floatval($price) <= 0) $errors[] = "Price must be a positive number.";
    if ($quantity === '' || !ctype_digit($quantity) || intval($quantity) < 0) $errors[] = "Quantity must be a non-negative integer.";
    if (empty($description)) $errors[] = "Description is required.";

    $photo1 = $product->getPhoto1();
    $photo2 = $product->getPhoto2();
    $photo3 = $product->getPhoto3();

    if (isset($_FILES['replace_photo1']) && $_FILES['replace_photo1']['error'] == UPLOAD_ERR_OK) {
        if ($_FILES['replace_photo1']['type'] == 'image/jpeg') {
            $photo1 = $productId . '_1.jpeg';
            move_uploaded_file($_FILES['replace_photo1']['tmp_name'], 'images/' . $photo1);
        } else {
            $errors[] = "Replacement Photo 1 must be a JPEG image.";
        }
    }
    if (isset($_FILES['replace_photo2']) && $_FILES['replace_photo2']['error'] == UPLOAD_ERR_OK) {
        if ($_FILES['replace_photo2']['type'] == 'image/jpeg') {
            $photo2 = $productId . '_2.jpeg';
            move_uploaded_file($_FILES['replace_photo2']['tmp_name'], 'images/' . $photo2);
        } else {
            $errors[] = "Replacement Photo 2 must be a JPEG image.";
        }
    }
    if (isset($_FILES['replace_photo3']) && $_FILES['replace_photo3']['error'] == UPLOAD_ERR_OK) {
        if ($_FILES['replace_photo3']['type'] == 'image/jpeg') {
            $photo3 = $productId . '_3.jpeg';
            move_uploaded_file($_FILES['replace_photo3']['tmp_name'], 'images/' . $photo3);
        } else {
            $errors[] = "Replacement Photo 3 must be a JPEG image.";
        }
    }

    if ($defaultPhoto == 'photo2') {
        $newDefaultPhoto = $photo2;
    } elseif ($defaultPhoto == 'photo3') {
        $newDefaultPhoto = $photo3;
    } else {
        $newDefaultPhoto = $photo1;
    }

    if (empty($errors)) {
        $updateSql = "UPDATE products SET description = :description, price = :price, quantity = :quantity, photo1 = :photo1, photo2 = :photo2, photo3 = :photo3, defaultPhoto = :defaultPhoto WHERE product_id = :id";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute(array(
            ':description' => $description, ':price' => $price, ':quantity' => $quantity,
            ':photo1' => $photo1, ':photo2' => $photo2, ':photo3' => $photo3,
            ':defaultPhoto' => $newDefaultPhoto, ':id' => $productId
        ));
        $success = true;
        $stmt->execute(array(':id' => $productId));
        $product = $stmt->fetchObject('Product');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main class="form-container">
            <h2>Edit Product</h2>

            <?php if ($success): ?>
                <div class="success-message">
                    <p>Product updated successfully!</p>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-section">
                    <h3>Please correct the following errors:</h3>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="edit.php" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo $product->getProductId(); ?>">

                <fieldset>
                    <legend>Product Information</legend>
                    <div class="form-row">
                        <label>Product ID:</label>
                        <input type="text" value="<?php echo $product->getProductId(); ?>" disabled>
                    </div>
                    <div class="form-row">
                        <label>Product Name:</label>
                        <input type="text" value="<?php echo htmlspecialchars($product->getProductName()); ?>" disabled>
                    </div>
                    <div class="form-row">
                        <label>Category:</label>
                        <select disabled><option><?php echo htmlspecialchars($product->getCategory()); ?></option></select>
                    </div>
                    <div class="form-row">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="6" cols="50"><?php echo htmlspecialchars($product->getDescription()); ?></textarea>
                    </div>
                    <div class="form-row">
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?php echo $product->getPrice(); ?>">
                    </div>
                    <div class="form-row">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="<?php echo $product->getQuantity(); ?>">
                    </div>
                    <div class="form-row">
                        <label>Rating:</label>
                        <input type="text" value="<?php echo $product->getRating(); ?>" disabled>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Default Photo</legend>
                    <div class="form-row">
                        <label></label>
                        <div class="radio-group">
                            <label><input type="radio" id="def_photo1" name="default_photo" value="photo1" <?php echo ($product->getDefaultPhoto() == $product->getPhoto1()) ? 'checked' : ''; ?>> Photo 1</label>
                            <label><input type="radio" id="def_photo2" name="default_photo" value="photo2" <?php echo ($product->getDefaultPhoto() == $product->getPhoto2()) ? 'checked' : ''; ?>> Photo 2</label>
                            <label><input type="radio" id="def_photo3" name="default_photo" value="photo3" <?php echo ($product->getDefaultPhoto() == $product->getPhoto3()) ? 'checked' : ''; ?>> Photo 3</label>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Replace Photos (Optional - JPEG only)</legend>
                    <div class="form-row">
                        <label for="replace_photo1">Replace Photo 1:</label>
                        <input type="file" id="replace_photo1" name="replace_photo1" accept="image/jpeg">
                    </div>
                    <div class="form-row">
                        <label for="replace_photo2">Replace Photo 2:</label>
                        <input type="file" id="replace_photo2" name="replace_photo2" accept="image/jpeg">
                    </div>
                    <div class="form-row">
                        <label for="replace_photo3">Replace Photo 3:</label>
                        <input type="file" id="replace_photo3" name="replace_photo3" accept="image/jpeg">
                    </div>
                </fieldset>

                <p><button type="submit" name="save_changes" class="btn-submit">Save Changes</button></p>
            </form>

            <p style="text-align: center; margin-top: 20px;"><a href="products.php">Back to Products</a></p>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>