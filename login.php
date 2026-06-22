<?php
session_start();
require_once 'dbconfig.inc.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id, first_name, last_name, email, password_hash, role FROM users WHERE email = :email");
        $stmt->execute(array(':email' => $email));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];

            if (isset($_SESSION['return_url']) && !empty($_SESSION['return_url'])) {
                $returnUrl = $_SESSION['return_url'];
                unset($_SESSION['return_url']);
                header("Location: " . $returnUrl);
                exit;
            }
            header("Location: products.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <main class="form-container">
            <h2>User Login</h2>

            <?php if (!empty($error)): ?>
                <div class="error-section">
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <fieldset>
                    <legend>Login Credentials</legend>
                    <div class="form-row">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-row">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <p>
                        <button type="submit" class="btn-submit">Login</button>
                    </p>
                </fieldset>
            </form>

            <p style="text-align: center; margin-top: 15px;">Don't have an account? <a href="register.php">Register here</a>.</p>
        </main>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>