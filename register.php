<?php
session_start();
require_once 'dbconfig.inc.php';

$errors = array();
$success = false;
$newUserId = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $dateOfBirth = $_POST['date_of_birth'] ?? '';
    $flatUnit = trim($_POST['flat_unit'] ?? '');
    $street = trim($_POST['street'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'Customer';

    $fieldErrors = array();

    if (empty($firstName)) $fieldErrors['first_name'] = "First Name is required.";
    if (empty($lastName)) $fieldErrors['last_name'] = "Last Name is required.";
    if (empty($email)) {
        $fieldErrors['email'] = "Email Address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = "Email format is not valid.";
    } else {
        $stmt = $pdo->prepare("SELECT email FROM users WHERE email = :email");
        $stmt->execute(array(':email' => $email));
        if ($stmt->rowCount() > 0) {
            $fieldErrors['email'] = "This email is already registered.";
        }
    }
    if (empty($mobile)) $fieldErrors['mobile'] = "Mobile Number is required.";
    if (empty($dateOfBirth)) {
        $fieldErrors['date_of_birth'] = "Date of Birth is required.";
    } else {
        $dob = strtotime($dateOfBirth);
        $today = strtotime(date('Y-m-d'));
        if ($dob === false || $dob >= $today) {
            $fieldErrors['date_of_birth'] = "Date of Birth must be a valid date in the past.";
        } else {
            $age = date('Y', $today) - date('Y', $dob);
            if (date('md', $today) < date('md', $dob)) $age--;
            if ($age < 18) $fieldErrors['date_of_birth'] = "You must be at least 18 years old.";
        }
    }
    if (empty($street)) $fieldErrors['street'] = "Street Name & No is required.";
    if (empty($city)) $fieldErrors['city'] = "City is required.";
    if (empty($country)) $fieldErrors['country'] = "Country is required.";
    if (empty($postalCode)) {
        $fieldErrors['postal_code'] = "Postal Code is required.";
    } elseif (!ctype_digit($postalCode) || strlen($postalCode) != 6) {
        $fieldErrors['postal_code'] = "Postal Code must be exactly 6 digits.";
    }
    if (empty($password)) $fieldErrors['password'] = "Password is required.";
    if ($password !== $confirmPassword) $fieldErrors['confirm_password'] = "Passwords do not match.";

    if (empty($fieldErrors)) {
        $prefix = ($role == 'Employee') ? '2' : '1';
        $randomPart = str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
        $userId = $prefix . $randomPart;
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (user_id, first_name, last_name, email, mobile, date_of_birth, flat_unit, street, city, country, postal_code, password_hash, role)
                VALUES (:user_id, :first_name, :last_name, :email, :mobile, :date_of_birth, :flat_unit, :street, :city, :country, :postal_code, :password_hash, :role)";
        $stmt = $pdo->prepare($sql);
        $params = array(
            ':user_id' => $userId, ':first_name' => $firstName, ':last_name' => $lastName,
            ':email' => $email, ':mobile' => $mobile, ':date_of_birth' => $dateOfBirth,
            ':flat_unit' => $flatUnit, ':street' => $street, ':city' => $city,
            ':country' => $country, ':postal_code' => $postalCode, ':password_hash' => $passwordHash, ':role' => $role
        );
        if ($stmt->execute($params)) {
            $success = true;
            $newUserId = $userId;
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    } else {
        foreach ($fieldErrors as $field => $msg) {
            $errors[] = $msg;
        }
    }
}

function hasError($field, $fieldErrors) {
    return isset($fieldErrors[$field]) ? 'error' : '';
}

function showError($field, $fieldErrors) {
    if (isset($fieldErrors[$field])) {
        return '<p class="form-error">' . htmlspecialchars($fieldErrors[$field]) . '</p>';
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Registration | Kanaan Heritage Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="page-wrapper no-sidebar">
        <?php require_once 'header.inc.php'; ?>

        <?php if ($success): ?>
            <main class="form-container">
                <div class="success-message">
                    <h2>Registration Successful!</h2>
                    <p>Your account has been created successfully.</p>
                    <p><strong>Your User ID:</strong> <?php echo $newUserId; ?></p>
                    <p><a href="login.php">Click here to Login</a></p>
                </div>
            </main>
        <?php else: ?>
            <main class="form-container">
                <h2>Create an Account</h2>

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

                <form method="post" action="register.php">
                    <fieldset>
                        <legend>Personal Information</legend>
                        <div class="form-row">
                            <label for="first_name">First Name:</label>
                            <input type="text" id="first_name" name="first_name" placeholder="e.g. Jane" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" class="<?php echo hasError('first_name', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('first_name', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="last_name">Last Name:</label>
                            <input type="text" id="last_name" name="last_name" placeholder="e.g. Smith" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" class="<?php echo hasError('last_name', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('last_name', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="email">Email Address:</label>
                            <input type="email" id="email" name="email" placeholder="e.g. jane@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" class="<?php echo hasError('email', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('email', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="mobile">Mobile Number:</label>
                            <input type="text" id="mobile" name="mobile" placeholder="e.g. +970-59-123-4567" value="<?php echo htmlspecialchars($_POST['mobile'] ?? ''); ?>" class="<?php echo hasError('mobile', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('mobile', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="date_of_birth">Date of Birth:</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>" class="<?php echo hasError('date_of_birth', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('date_of_birth', $fieldErrors ?? []); ?>
                    </fieldset>

                    <fieldset>
                        <legend>Address</legend>
                        <div class="form-row">
                            <label for="flat_unit">Flat / Unit No (optional):</label>
                            <input type="text" id="flat_unit" name="flat_unit" placeholder="e.g. 4B" value="<?php echo htmlspecialchars($_POST['flat_unit'] ?? ''); ?>">
                        </div>

                        <div class="form-row">
                            <label for="street">Street Name &amp; No:</label>
                            <input type="text" id="street" name="street" placeholder="e.g. Star Street" value="<?php echo htmlspecialchars($_POST['street'] ?? ''); ?>" class="<?php echo hasError('street', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('street', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="city">City:</label>
                            <input type="text" id="city" name="city" placeholder="e.g. Bethlehem" value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>" class="<?php echo hasError('city', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('city', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="country">Country:</label>
                            <input type="text" id="country" name="country" placeholder="e.g. Palestine" value="<?php echo htmlspecialchars($_POST['country'] ?? ''); ?>" class="<?php echo hasError('country', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('country', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="postal_code">Postal Code (6 digits):</label>
                            <input type="text" id="postal_code" name="postal_code" placeholder="e.g. 009700" value="<?php echo htmlspecialchars($_POST['postal_code'] ?? ''); ?>" class="<?php echo hasError('postal_code', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('postal_code', $fieldErrors ?? []); ?>
                    </fieldset>

                    <fieldset>
                        <legend>Account Security</legend>
                        <div class="form-row">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" placeholder="Enter password" class="<?php echo hasError('password', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('password', $fieldErrors ?? []); ?>

                        <div class="form-row">
                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password" class="<?php echo hasError('confirm_password', $fieldErrors ?? []); ?>">
                        </div>
                        <?php echo showError('confirm_password', $fieldErrors ?? []); ?>
                    </fieldset>

                    <fieldset>
                        <legend>Account Type</legend>
                        <div class="form-row">
                            <label>Role:</label>
                            <div class="radio-group">
                                <label><input type="radio" id="role_customer" name="role" value="Customer" <?php echo (!isset($_POST['role']) || $_POST['role'] == 'Customer') ? 'checked' : ''; ?>> Customer</label>
                                <label><input type="radio" id="role_employee" name="role" value="Employee" <?php echo (isset($_POST['role']) && $_POST['role'] == 'Employee') ? 'checked' : ''; ?>> Employee</label>
                            </div>
                        </div>
                    </fieldset>

                    <p>
                        <button type="submit" class="btn-submit">Register</button>
                        <button type="reset" class="btn-reset">Clear Form</button>
                    </p>
                </form>
            </main>
        <?php endif; ?>

        <?php require_once 'footer.inc.php'; ?>
    </div>

</body>
</html>