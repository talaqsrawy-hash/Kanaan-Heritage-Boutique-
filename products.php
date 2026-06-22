<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

// Default search state
$defaultState = array(
    'name' => '',
    'max_price' => '',
    'category' => '',
    'sort_col' => 'product_id',
    'sort_dir' => 'ASC',
    'current_page' => 1,
    'per_page' => 10
);

// Handle reset
if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    unset($_SESSION['product_search_state']);
    header("Location: products.php");
    exit;
}

// Get search state from POST or session
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $state = array(
        'name' => trim($_POST['name'] ?? ''),
        'max_price' => trim($_POST['max_price'] ?? ''),
        'category' => $_POST['category'] ?? '',
        'sort_col' => $_POST['sort_col'] ?? 'product_id',
        'sort_dir' => $_POST['sort_dir'] ?? 'ASC',
        'current_page' => 1,
        'per_page' => isset($_POST['per_page']) ? intval($_POST['per_page']) : 10
    );
    $_SESSION['product_search_state'] = json_encode($state);
} elseif (isset($_GET['page']) || isset($_GET['sort_col']) || isset($_GET['sort_dir']) || isset($_GET['per_page'])) {
    $state = $defaultState;
    if (isset($_SESSION['product_search_state'])) {
        $saved = json_decode($_SESSION['product_search_state'], true);
        if (is_array($saved)) {
            $state = array_merge($state, $saved);
        }
    }
    if (isset($_GET['page'])) {
        $state['current_page'] = intval($_GET['page']);
    }
    if (isset($_GET['sort_col'])) {
        if ($state['sort_col'] == $_GET['sort_col']) {
            $state['sort_dir'] = ($state['sort_dir'] == 'ASC') ? 'DESC' : 'ASC';
        } else {
            $state['sort_col'] = $_GET['sort_col'];
            $state['sort_dir'] = 'ASC';
        }
    }
    if (isset($_GET['per_page'])) {
        $state['per_page'] = intval($_GET['per_page']);
        $state['current_page'] = 1;
    }
    $_SESSION['product_search_state'] = json_encode($state);
} else {
    $state = $defaultState;
    if (isset($_SESSION['product_search_state'])) {
        $saved = json_decode($_SESSION['product_search_state'], true);
        if (is_array($saved)) {
            $state = array_merge($defaultState, $saved);
        }
    }
}

// Get categories for dropdown
$catStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

// Build WHERE clause
$whereConditions = array();
$params = array();

if (!empty($state['name'])) {
    $whereConditions[] = "product_name LIKE :name";
    $params[':name'] = '%' . $state['name'] . '%';
}
if (!empty($state['max_price']) && is_numeric($state['max_price'])) {
    $whereConditions[] = "price <= :max_price";
    $params[':max_price'] = $state['max_price'];
}
if (!empty($state['category'])) {
    $whereConditions[] = "category = :category";
    $params[':category'] = $state['category'];
}

$whereSql = '';
if (!empty($whereConditions)) {
    $whereSql = 'WHERE ' . implode(' AND ', $whereConditions);
}

// Get total count
$countSql = "SELECT COUNT(*) FROM products $whereSql";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();

// Pagination
$perPage = $state['per_page'];
if ($perPage == 0) {
    $perPage = $totalRecords;
    if ($perPage == 0) $perPage = 10;
}
$totalPages = ($totalRecords > 0) ? ceil($totalRecords / $perPage) : 1;
$currentPage = min($state['current_page'], $totalPages);
if ($currentPage < 1) $currentPage = 1;
$offset = ($currentPage - 1) * $perPage;

// Sort validation
$allowedSortCols = array('product_id', 'price', 'category');
$sortCol = in_array($state['sort_col'], $allowedSortCols) ? $state['sort_col'] : 'product_id';
$sortDir = ($state['sort_dir'] == 'DESC') ? 'DESC' : 'ASC';

// Fetch products
$sql = "SELECT product_id AS productId, product_name AS productName, category, description,
        price, quantity, rating, photo1, photo2, photo3, defaultPhoto
        FROM products $whereSql ORDER BY $sortCol $sortDir";

if ($state['per_page'] != 0) {
    $sql .= " LIMIT :limit OFFSET :offset";
}

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
if ($state['per_page'] != 0) {
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
}
$stmt->execute();
$rows = $stmt->fetchAll();

$products = [];
foreach ($rows as $row) {
    $products[] = new Product(
        $row['productId'],
        $row['productName'],
        $row['category'],
        $row['description'],
        $row['price'],
        $row['quantity'],
        $row['rating'],
        $row['photo1'],
        $row['photo2'],
        $row['photo3'],
        $row['defaultPhoto']
    );
}

$state['current_page'] = $currentPage;
$_SESSION['product_search_state'] = json_encode($state);

// Helper function to create badge class
function getBadgeClass($category) {
    $slug = strtolower(str_replace(' ', '-', $category));
    return 'badge badge-' . $slug;
}

// Helper function to determine if photo is active
function isActivePhoto($product, $photoNum) {
    $photo = 'photo' . $photoNum;
    $method = 'get' . ucfirst($photo);
    return $product->getDefaultPhoto() == $product->$method();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper">
        <?php require_once 'header.inc.php'; ?>

        <aside id="search-panel">
            <h3>Filter products</h3>
            <form method="post" action="products.php">
                <fieldset>
                    <legend>Search Filters</legend>
                    <p>
                        <label for="name">Product name</label>
                        <input type="text" id="name" name="name" placeholder="e.g. Keffiyeh" value="<?php echo htmlspecialchars($state['name']); ?>">
                    </p>
                    <p>
                        <label for="max_price">Max price ($)</label>
                        <input type="number" id="max_price" name="max_price" placeholder="e.g. 50" step="0.01" value="<?php echo htmlspecialchars($state['max_price']); ?>">
                    </p>
                    <p>
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($state['category'] == $cat) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <input type="hidden" name="sort_col" value="<?php echo htmlspecialchars($sortCol); ?>">
                    <input type="hidden" name="sort_dir" value="<?php echo htmlspecialchars($sortDir); ?>">
                    <input type="hidden" name="per_page" value="<?php echo $state['per_page']; ?>">
                    <p>
                        <button type="submit">Filter</button>
                    </p>
                    <p>
                        <a href="products.php?reset=1" class="reset-link">Reset / Show all</a>
                    </p>
                </fieldset>
            </form>
        </aside>

        <main>
            <h2>Our Products</h2>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Employee'): ?>
                <p><a href="add.php" class="add-product-link">+ Add Product</a></p>
            <?php endif; ?>

            <div class="per-page-control">
                <form method="get" action="products.php">
                    <label for="per_page">Records per page:</label>
                    <select id="per_page" name="per_page">
                        <option value="5" <?php echo ($state['per_page'] == 5) ? 'selected' : ''; ?>>5</option>
                        <option value="10" <?php echo ($state['per_page'] == 10) ? 'selected' : ''; ?>>10</option>
                        <option value="15" <?php echo ($state['per_page'] == 15) ? 'selected' : ''; ?>>15</option>
                        <option value="20" <?php echo ($state['per_page'] == 20) ? 'selected' : ''; ?>>20</option>
                        <option value="0" <?php echo ($state['per_page'] == 0) ? 'selected' : ''; ?>>All</option>
                    </select>
                    <button type="submit">Show</button>
                </form>
            </div>

            <p>Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?> (<?php echo $totalRecords; ?> total records)</p>

            <div id="product-grid">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $role = 'guest';
                        if (isset($_SESSION['role'])) {
                            $role = $_SESSION['role'];
                        }
                        $isEmployee = ($role == 'Employee');
                        $badgeClass = getBadgeClass($product->getCategory());
                        ?>
                        <article class="product-card">
                            <div class="card-image">
                                <img src="images/<?php echo htmlspecialchars($product->getDefaultPhoto()); ?>" alt="<?php echo htmlspecialchars($product->getProductName()); ?>">
                            </div>
                            <p class="card-id"><a href="view.php?id=<?php echo $product->getProductId(); ?>">#<?php echo $product->getProductId(); ?></a></p>
                            <h4 class="card-name" title="<?php echo htmlspecialchars($product->getProductName()); ?>"><?php echo htmlspecialchars($product->getProductName()); ?></h4>
                            <div class="card-thumbnails">
                                <a href="view.php?id=<?php echo $product->getProductId(); ?>&photo=1" class="<?php echo isActivePhoto($product, 1) ? 'active-photo' : ''; ?>">
                                    <img src="images/<?php echo htmlspecialchars($product->getPhoto1()); ?>" alt="Photo 1">
                                </a>
                                <a href="view.php?id=<?php echo $product->getProductId(); ?>&photo=2" class="<?php echo isActivePhoto($product, 2) ? 'active-photo' : ''; ?>">
                                    <img src="images/<?php echo htmlspecialchars($product->getPhoto2()); ?>" alt="Photo 2">
                                </a>
                                <a href="view.php?id=<?php echo $product->getProductId(); ?>&photo=3" class="<?php echo isActivePhoto($product, 3) ? 'active-photo' : ''; ?>">
                                    <img src="images/<?php echo htmlspecialchars($product->getPhoto3()); ?>" alt="Photo 3">
                                </a>
                            </div>
                            <span class="<?php echo $badgeClass; ?>"><?php echo htmlspecialchars($product->getCategory()); ?></span>
                            <p class="card-price">$<?php echo number_format($product->getPrice(), 2); ?></p>
                            <div class="card-actions">
                                <a href="view.php?id=<?php echo $product->getProductId(); ?>" class="btn btn-view">View</a>
                                <?php if ($isEmployee): ?>
                                    <a href="edit.php?id=<?php echo $product->getProductId(); ?>" class="btn btn-edit">Edit</a>
                                <?php else: ?>
                                    <a href="add_to_basket.php?id=<?php echo $product->getProductId(); ?>" class="btn btn-basket">+ Basket</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #888;">No products found matching your criteria.</p>
                <?php endif; ?>

                <nav id="pagination-bar">
                    <?php if ($currentPage > 1): ?>
                        <a href="products.php?page=<?php echo ($currentPage - 1); ?>&sort_col=<?php echo $sortCol; ?>&sort_dir=<?php echo $sortDir; ?>&per_page=<?php echo $state['per_page']; ?>" class="page-btn">&larr; Previous</a>
                    <?php else: ?>
                        <span class="page-btn disabled">&larr; Previous</span>
                    <?php endif; ?>

                    <span class="page-indicator">Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?></span>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="products.php?page=<?php echo ($currentPage + 1); ?>&sort_col=<?php echo $sortCol; ?>&sort_dir=<?php echo $sortDir; ?>&per_page=<?php echo $state['per_page']; ?>" class="page-btn">Next &rarr;</a>
                    <?php else: ?>
                        <span class="page-btn disabled">Next &rarr;</span>
                    <?php endif; ?>
                </nav>
            </div>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>