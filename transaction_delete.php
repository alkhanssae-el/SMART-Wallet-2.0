<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$id = $_GET['id'] ?? '';
$type = $_GET['type'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    exit('Invalid transaction ID.');
}

if (!in_array($type, ['income', 'expense'])) {
    exit('Invalid transaction type.');
}

$sql = "DELETE FROM transactions WHERE id = ? AND user_id = ? AND type = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $user_id, $type]);

header('Location: ' . ($type == 'income' ? 'incomes.php' : 'expenses.php'));
exit;

?>