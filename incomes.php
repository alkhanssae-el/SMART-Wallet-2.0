<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM transactions WHERE user_id = ? AND type = 'income'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Incomes</title>
</head>
<body>

    <h1>My Incomes</h1>

    <a href="dashboard.php">Dashboard</a>
    <a href="transaction_form.php?type=income">Add Income</a>

    <?php foreach ($incomes as $income): ?>

        <div>
            <h3><?php echo htmlspecialchars($income['description']); ?></h3>
            <p>Amount: <?php echo htmlspecialchars($income['amount']); ?> DH</p>
            <p>Date: <?php echo htmlspecialchars($income['transaction_date']); ?></p>
            <a href="transaction_form.php?id=<?php echo $income['id']; ?>">Edit</a>
            <a href="transaction_delete.php?id=<?php echo $income['id']; ?>&type=income">Delete</a>
        </div>

    <?php endforeach; ?>

</body>
</html>