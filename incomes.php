<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$sort = $_GET['sort'] ?? 'date';

$sql = "SELECT transactions.*, categories.name AS category_name
        FROM transactions
        JOIN categories ON transactions.category_id = categories.id
        WHERE transactions.user_id = ? AND transactions.type = 'income'";

$params = [$user_id];

if ($search != '') {
    $sql .= " AND transactions.description LIKE ?";
    $params[] = "%$search%";
}

if ($category_id != '') {
    $sql .= " AND transactions.category_id = ?";
    $params[] = $category_id;
}

if ($start_date != '') {
    $sql .= " AND transactions.transaction_date >= ?";
    $params[] = $start_date;
}

if ($end_date != '') {
    $sql .= " AND transactions.transaction_date <= ?";
    $params[] = $end_date;
}

if ($sort == 'amount') {
    $sql .= " ORDER BY transactions.amount DESC";
} else {
    $sql .= " ORDER BY transactions.transaction_date DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM categories WHERE user_id IS NULL OR user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <h2>Search and Filter</h2>

    <form method="GET">

        <input type="text" name="search"
               placeholder="Search description"
               value="<?php echo htmlspecialchars($search); ?>">

        <select name="category_id">
            <option value="">All Categories</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>"
                    <?php if ($category_id == $category['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>From:</label>
        <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">

        <label>To:</label>
        <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">

        <select name="sort">
            <option value="date" <?php if ($sort == 'date') echo 'selected'; ?>>Newest first</option>
            <option value="amount" <?php if ($sort == 'amount') echo 'selected'; ?>>Highest amount</option>
        </select>

        <button type="submit">Apply</button>
        <a href="incomes.php">Reset</a>

    </form>

    <h2>Income List</h2>

    <?php foreach ($incomes as $income): ?>

        <div>
            <h3><?php echo htmlspecialchars($income['description']); ?></h3>
            <p>Amount: <?php echo htmlspecialchars($income['amount']); ?> DH</p>
            <p>Date: <?php echo htmlspecialchars($income['transaction_date']); ?></p>
            <p>Category: <?php echo htmlspecialchars($income['category_name']); ?></p>

            <a href="transaction_form.php?id=<?php echo $income['id']; ?>">Edit</a>
            <a href="transaction_delete.php?id=<?php echo $income['id']; ?>&type=income">Delete</a>
        </div>

    <?php endforeach; ?>

</body>
</html>