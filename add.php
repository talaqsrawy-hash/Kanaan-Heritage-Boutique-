<?php
session_start();
require_once 'dbconfig.inc.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] != 'Employee') {
    header("Location: login.php");
    exit;
}

$errors = array();
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productName = trim($_POST['product_name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $defaultPhoto = $_POST['default_photo'] ?? 'photo1';

    if (empty($productName)) $errors[] = "Product Name is required.";
    if (empty($category)) $errors[] = "Category is required.";
    if ($price === '' || !is_numeric($price) || floatval($price) <= 0) $errors[] = "Price must be a positive number.";
    if ($quantity === '' || !ctype_digit($quantity) || intval($quantity) < 0) $errors[] = "Quantity must be a non-negative integer.";
    if ($rating === '' || !is_numeric($rating) || floatval($rating) < 1 || floatval($rating) > 5) $errors[] = "Rating must be between 1 and 5.";
    if (empty($description)) $errors[] = "Description is required.";

    if (!isset($_FILES['photo1']) || $_FILES['photo1']['error'] != UPLOAD_ERR_OK) {
        $errors[] = "Photo 1 is required.";
    } elseif ($_FILES['photo1']['type'] != 'image/jpeg') {
        $errors[] = "Photo 1 must be a JPEG image.";
    }
    if (!isset($_FILES['photo2']) || $_FILES['photo2']['error'] != UPLOAD_ERR_OK) {
        $errors[] = "Photo 2 is required.";
    } elseif ($_FILES['photo2']['type'] != 'image/jpeg') {
        $errors[] = "Photo 2 must be a JPEG image.";
    }
    if (!isset($_FILES['photo3']) || $_FILES['photo3']['error'] != UPLOAD_ERR_OK) {
        $errors[] = "Photo 3 is required.";
    } elseif ($_FILES['photo3']['type'] != 'image/jpeg') {
        $errors[] = "Photo 3 must be a JPEG image.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO products (product_name, category, description, price, quantity, rating, photo1, photo2, photo3, defaultPhoto)
                VALUES (:product_name, :category, :description, :price, :quantity, :rating, :photo1, :photo2, :photo3, :defaultPhoto)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':product_name' => $productName, ':category' => $category, ':description' => $description,
            ':price' => $price, ':quantity' => $quantity, ':rating' => $rating,
            ':photo1' => 'temp', ':photo2' => 'temp', ':photo3' => 'temp', ':defaultPhoto' => 'temp'
        ));

        $newProductId = $pdo->lastInsertId();
        $photo1Name = $newProductId . '_1.jpeg';
        $photo2Name = $newProductId . '_2.jpeg';
        $photo3Name = $newProductId . '_3.jpeg';

        move_uploaded_file($_FILES['photo1']['tmp_name'], 'images/' . $photo1Name);
        move_uploaded_file($_FILES['photo2']['tmp_name'], 'images/' . $photo2Name);
        move_uploaded_file($_FILES['photo3']['tmp_name'], 'images/' . $photo3Name);

        if ($defaultPhoto == 'photo2') {
            $defaultPhotoName = $photo2Name;
        } elseif ($defaultPhoto == 'photo3') {
            $defaultPhotoName = $photo3Name;
        } else {
            $defaultPhotoName = $photo1Name;
        }

        $updateStmt = $pdo->prepare("UPDATE products SET photo1 = :photo1, photo2 = :photo2, photo3 = :photo3, defaultPhoto = :defaultPhoto WHERE product_id = :id");
        $updateStmt->execute(array(
            ':photo1' => $photo1Name, ':photo2' => $photo2Name, ':photo3' => $photo3Name,
            ':defaultPhoto' => $defaultPhotoName, ':id' => $newProductId
        ));

        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main class="form-container">
            <h2>Add New Product</h2>

            <?php if ($success): ?>
                <div class="success-message">
                    <p>Product added successfully!</p>
                    <p><a href="products.php">Back to Products</a></p>
                </div>
            <?php else: ?>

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

                <form method="post" action="add.php" enctype="multipart/form-data">
                    <fieldset>
                        <legend>Product Information</legend>
                        <div class="form-row">
                            <label for="product_name">Product Name:</label>
                            <input type="text" id="product_name" name="product_name" value="<?php echo htmlspecialchars($_POST['product_name'] ?? ''); ?>">
                        </div>
                        <div class="form-row">
                            <label for="category">Category:</label>
                            <select id="category" name="category">
                                <option value="">-- Select Category --</option>
                                <option value="Textiles" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Textiles') ? 'selected' : ''; ?>>Textiles</option>
                                <option value="Beauty" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Beauty') ? 'selected' : ''; ?>>Beauty</option>
                                <option value="Accessories" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
                                <option value="Pottery" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Pottery') ? 'selected' : ''; ?>>Pottery</option>
                                <option value="Religious" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Religious') ? 'selected' : ''; ?>>Religious</option>
                                <option value="Bags" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Bags') ? 'selected' : ''; ?>>Bags</option>
                                <option value="Home Decor" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Home Decor') ? 'selected' : ''; ?>>Home Decor</option>
                                <option value="Food" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Food') ? 'selected' : ''; ?>>Food</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <label for="price">Price:</label>
                            <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                        </div>
                        <div class="form-row">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($_POST['quantity'] ?? ''); ?>">
                        </div>
                        <div class="form-row">
                            <label for="rating">Rating (1-5):</label>
                            <input type="number" id="rating" name="rating" step="0.1" min="1" max="5" value="<?php echo htmlspecialchars($_POST['rating'] ?? ''); ?>">
                        </div>
                        <div class="form-row">
                            <label for="description">Description:</label>
                            <textarea id="description" name="description" rows="6" cols="50"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Product Photos (JPEG only)</legend>
                        <div class="form-row">
                            <label for="photo1">Photo 1:</label>
                            <input type="file" id="photo1" name="photo1" accept="image/jpeg">
                        </div>
                        <div class="form-row">
                            <label for="photo2">Photo 2:</label>
                            <input type="file" id="photo2" name="photo2" accept="image/jpeg">
                        </div>
                        <div class="form-row">
                            <label for="photo3">Photo 3:</label>
                            <input type="file" id="photo3" name="photo3" accept="image/jpeg">
                        </div>
                        <div class="form-row">
                            <label>Default Photo:</label>
                            <div class="radio-group">
                                <label><input type="radio" id="def_photo1" name="default_photo" value="photo1" checked> Photo 1</label>
                                <label><input type="radio" id="def_photo2" name="default_photo" value="photo2"> Photo 2</label>
                                <label><input type="radio" id="def_photo3" name="default_photo" value="photo3"> Photo 3</label>
                            </div>
                        </div>
                    </fieldset>

                    <p><button type="submit" class="btn-submit">Insert Product</button></p>
                </form>

            <?php endif; ?>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>