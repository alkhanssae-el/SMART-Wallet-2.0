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

// Monthly income
$sql = "SELECT SUM(amount) FROM transactions
        WHERE user_id = ? AND type = 'income'
        AND MONTH(transaction_date) = MONTH(CURRENT_DATE())
        AND YEAR(transaction_date) = YEAR(CURRENT_DATE())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$monthly_income = $stmt->fetchColumn() ?? 0;

// Monthly expenses
$sql = "SELECT SUM(amount) FROM transactions
        WHERE user_id = ? AND type = 'expense'
        AND MONTH(transaction_date) = MONTH(CURRENT_DATE())
        AND YEAR(transaction_date) = YEAR(CURRENT_DATE())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$monthly_expenses = $stmt->fetchColumn() ?? 0;

$balance = $total_income - $total_expenses;

require_once 'includes/header.php';

?>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>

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

<?php require_once 'includes/footer.php'; ?>