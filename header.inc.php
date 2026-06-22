<header>
    <div class="header-brand">
        <img src="images/logo.png" alt="Kanaan Heritage Boutique Logo">
        <h1>Kanaan Heritage Boutique</h1>
    </div>
    <nav>
        <ul>
            <li><a href="products.php">Products</a></li>
            <li><a href="register.php">Register</a></li>
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
            <li><a href="basket.php">Basket</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <p class="user-info">Welcome, <strong><?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?></strong> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</p>
    <?php endif; ?>
</header>