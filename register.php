<?php

require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {

        $sql = "INSERT INTO users (full_name, email, password)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$full_name, $email, $hashed_password]);

        echo "Account created successfully!";

    } catch (PDOException $e) {

        $error = "This email is already registered.";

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

    <form action="register.php" method="POST">

        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Register</button>

    </form>

    <?php if ($error != ''): ?>
    <p><?php echo $error; ?></p>
    <?php endif; ?>
    <p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>