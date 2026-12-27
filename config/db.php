<?php

$host = 'mysql';
$dbname = 'money_tracker';
$username = 'student';
$password = 'student';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Database connection failed. Please try again later.");

}

?>