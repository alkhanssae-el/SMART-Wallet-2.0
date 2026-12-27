<?php

session_start();

require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];

        header('Location: dashboard.php');
        exit;

    } else {

        $error = 'Invalid email or password.';

    }
}

require_once 'includes/header.php';

?>

<h2>Login</h2>

<form action="login.php" method="POST">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>

</form>

<?php if ($error != ''): ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<p>Don't have an account? <a href="register.php">Register</a></p>

<?php require_once 'includes/footer.php'; ?>