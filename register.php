<?php

require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($full_name === '') {
        $error = 'Please enter your full name.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';

    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, email, password)
                    VALUES (:full_name, :email, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            $success = 'Account created successfully!';

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $error = 'This email address is already registered.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SMART Wallet</title>
</head>
<body>

    <h1>Create an Account</h1>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" required>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>