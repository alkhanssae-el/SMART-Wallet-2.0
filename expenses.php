<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM transactions WHERE user_id = ? AND type = 'expense'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Expenses</title>
</head>
<body>

    <h1>My Expenses</h1>

    <a href="dashboard.php">Dashboard</a>
    <a href="transaction_form.php?type=expense">Add Expense</a>

    <?php foreach ($expenses as $expense): ?>

        <div>
            <h3><?php echo htmlspecialchars($expense['description']); ?></h3>
            <p>Amount: <?php echo htmlspecialchars($expense['amount']); ?> DH</p>
            <p>Date: <?php echo htmlspecialchars($expense['transaction_date']); ?></p>
            <a href="transaction_form.php?id=<?php echo $expense['id']; ?>">Edit</a>
            <a href="transaction_delete.php?id=<?php echo $expense['id']; ?>&type=expense">Delete</a>
        </div>

    <?php endforeach; ?>

</body>
</html>