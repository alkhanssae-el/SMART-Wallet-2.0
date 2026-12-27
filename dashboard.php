<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

// Total income
$sql = "SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'income'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$total_income = $stmt->fetchColumn() ?? 0;

// Total expenses
$sql = "SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'expense'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$total_expenses = $stmt->fetchColumn() ?? 0;

// Current month income
$sql = "SELECT SUM(amount) FROM transactions
        WHERE user_id = ? AND type = 'income'
        AND MONTH(transaction_date) = MONTH(CURRENT_DATE())
        AND YEAR(transaction_date) = YEAR(CURRENT_DATE())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$monthly_income = $stmt->fetchColumn() ?? 0;

// Current month expenses
$sql = "SELECT SUM(amount) FROM transactions
        WHERE user_id = ? AND type = 'expense'
        AND MONTH(transaction_date) = MONTH(CURRENT_DATE())
        AND YEAR(transaction_date) = YEAR(CURRENT_DATE())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$monthly_expenses = $stmt->fetchColumn() ?? 0;

// Balance
$balance = $total_income - $total_expenses;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SMART Wallet</title>
</head>
<body>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>

    <h2>Financial Overview</h2>

    <div>
        <h3>Total Income</h3>
        <p><?php echo $total_income; ?> DH</p>
    </div>

    <div>
        <h3>Total Expenses</h3>
        <p><?php echo $total_expenses; ?> DH</p>
    </div>

    <div>
        <h3>Current Balance</h3>
        <p><?php echo $balance; ?> DH</p>
    </div>

    <h2>This Month</h2>

    <div>
        <h3>Monthly Income</h3>
        <p><?php echo $monthly_income; ?> DH</p>
    </div>

    <div>
        <h3>Monthly Expenses</h3>
        <p><?php echo $monthly_expenses; ?> DH</p>
    </div>

    <a href="incomes.php">Incomes</a>
    <a href="expenses.php">Expenses</a>
    <a href="categories.php">Categories</a>
    <a href="logout.php">Logout</a>

</body>
</html>