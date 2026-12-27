<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$type = $_GET['type'] ?? 'income';

if ($type != 'income' && $type != 'expense') {
    exit('Invalid transaction type.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $category_id = $_POST['category_id'];

    $sql = "INSERT INTO transactions (amount, description, type, transaction_date, category_id, user_id)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$amount, $description, $type, $date, $category_id, $_SESSION['user_id']]);

    header('Location: ' . ($type == 'income' ? 'incomes.php' : 'expenses.php'));
    exit;
}

$sql = "SELECT * FROM categories WHERE user_id IS NULL OR user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add <?php echo ucfirst($type); ?></title>
</head>
<body>

    <h1>Add <?php echo ucfirst($type); ?></h1>

    <form method="POST">

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Description</label>
        <input type="text" name="description" required>

        <label>Date</label>
        <input type="date" name="date" required>

        <label>Category</label>
        <select name="category_id" required>

            <?php foreach ($categories as $category): ?>

                <option value="<?php echo $category['id']; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Add <?php echo ucfirst($type); ?></button>

    </form>

    <a href="<?php echo $type == 'income' ? 'incomes.php' : 'expenses.php'; ?>">
        Back to <?php echo ucfirst($type); ?>s
    </a>

</body>
</html>