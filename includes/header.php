<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMART Wallet</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>SMART Wallet</h1>

    <nav>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="dashboard.php">Dashboard</a>
            <a href="incomes.php">Incomes</a>
            <a href="expenses.php">Expenses</a>
            <a href="categories.php">Categories</a>
            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>

    </nav>
</header>

<main>