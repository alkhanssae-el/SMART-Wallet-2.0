<?php

require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($full_name === '' || strlen($full_name) > 60) {

        $error = "Please enter a valid full name (maximum 60 characters).";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            $sql = "INSERT INTO users (full_name, email, password)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$full_name, $email, $hashed_password]);

            $success = "Account created successfully!";

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $error = "This email is already registered.";
            } else {
                $error = "Something went wrong. Please try again.";
            }

        }
    }
}

require_once 'includes/header.php';

?>

<h2>Register</h2>

<form action="register.php" method="POST">

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name"
           maxlength="60" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password"
           minlength="8" required>

    <button type="submit">Register</button>

</form>

<?php if ($error != ''): ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($success != ''): ?>
    <p><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<p>Already have an account? <a href="login.php">Login</a></p>

<?php require_once 'includes/footer.php'; ?>