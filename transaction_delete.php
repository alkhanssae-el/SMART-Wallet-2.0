<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$id = $_GET['id'];

$sql = "DELETE FROM transactions WHERE id = ? AND user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $user_id]);

header('Location: ' . ($_GET['type'] == 'income' ? 'incomes.php' : 'expenses.php'));
exit;

?>