<?php
require_once 'dbconfig.inc.php';

$stmt = $pdo->query("SELECT user_id, email, password_hash, role FROM users ORDER BY role, user_id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment 2 - Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <header>
            <div class="header-brand">
                <img src="images/logo.png" alt="Kanaan Heritage Boutique Logo">
                <h1>Kanaan Heritage Boutique - Assignment 2</h1>
            </div>
        </header>

        <main>
            <h2>Welcome to Assignment 2</h2>
            <p>This is the dynamic PHP version of the Kanaan Heritage Boutique website.</p>
            <p><a href="products.php" class="add-product-link">Go to Products Page (Main Application)</a></p>

            <section class="contact-section">
                <h3>Test User Accounts</h3>
                <p>Use the following credentials to test the application:</p>
                <table class="basket-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Email (Username)</th>
                            <th>Password</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <?php echo ($user['role'] == 'Employee') ? 'employee123' : 'customer123'; ?>
                                </td>
                                <td><?php echo $user['role']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><em>Note: All test accounts use the same password hash. Customer password is "customer123" and Employee password is "employee123".</em></p>
            </section>

            <section class="contact-section">
                <h3>Database Information</h3>
                <p><strong>Database Name:</strong> web1230412_souvenirStore</p>
                <p><strong>Tables:</strong> users, products, orders, order_items</p>
                <p><strong>Products:</strong> 10 sample products</p>
                <p><strong>Users:</strong> 2 Customers, 1 Employee</p>
            </section>
        </main>

        <footer>
            <address>
                <strong>Kanaan Heritage Boutique</strong><br>
                Star Street, Bethlehem, Palestine<br>
                <strong>Phone:</strong> +970-2-274-0000<br>
                <strong>Email:</strong> <a href="mailto:support@kanaanheritage.ps">support@kanaanheritage.ps</a>
            </address>
            <div class="footer-contact">
                <p><a href="contact.php">Contact Support</a></p>
            </div>
            <p class="last-updated"><strong>Last Updated:</strong> June 2026</p>
        </footer>
    </div>

</body>
</html>