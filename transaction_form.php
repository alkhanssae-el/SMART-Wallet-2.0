<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$transaction = null;
$type = $_GET['type'] ?? 'income';

// Get transaction if editing
if (isset($_GET['id'])) {

    $sql = "SELECT * FROM transactions WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['id'], $user_id]);

    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        exit('Transaction not found.');
    }

    $type = $transaction['type'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $category_id = $_POST['category_id'];

    if (isset($_POST['id']) && $_POST['id'] != '') {

        $sql = "UPDATE transactions
                SET amount = ?, description = ?, transaction_date = ?, category_id = ?
                WHERE id = ? AND user_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$amount, $description, $date, $category_id, $_POST['id'], $user_id]);

    } else {

        $sql = "INSERT INTO transactions (amount, description, type, transaction_date, category_id, user_id)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$amount, $description, $type, $date, $category_id, $user_id]);

    }

    header('Location: ' . ($type == 'income' ? 'incomes.php' : 'expenses.php'));
    exit;
}

// Get categories
$sql = "SELECT * FROM categories WHERE user_id IS NULL OR user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $transaction ? 'Edit' : 'Add'; ?> <?php echo ucfirst($type); ?></title>
</head>
<body>

    <h1><?php echo $transaction ? 'Edit' : 'Add'; ?> <?php echo ucfirst($type); ?></h1>

    <form method="POST">

        <input type="hidden" name="id" value="<?php echo $transaction['id'] ?? ''; ?>">

        <label>Amount</label>
        <input type="number" name="amount" step="0.01"
               value="<?php echo htmlspecialchars($transaction['amount'] ?? ''); ?>" required>

        <label>Description</label>
        <input type="text" name="description"
               value="<?php echo htmlspecialchars($transaction['description'] ?? ''); ?>" required>

        <label>Date</label>
        <input type="date" name="date"
               value="<?php echo htmlspecialchars($transaction['transaction_date'] ?? ''); ?>" required>

        <label>Category</label>
        <select name="category_id" required>

            <?php foreach ($categories as $category): ?>

                <option value="<?php echo $category['id']; ?>"
                    <?php if (($transaction['category_id'] ?? '') == $category['id']) echo 'selected'; ?>>

                    <?php echo htmlspecialchars($category['name']); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">
            <?php echo $transaction ? 'Update' : 'Add'; ?> <?php echo ucfirst($type); ?>
        </button>

    </form>

    <a href="<?php echo $type == 'income' ? 'incomes.php' : 'expenses.php'; ?>">
        Back
    </a>

</body>
</html>