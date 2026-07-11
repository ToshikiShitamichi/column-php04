<?php

session_start();

$dbn = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd = '';
$pdo = new PDO($dbn, $user, $pwd);

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';



$sql = 'INSERT INTO users_table (username, password, is_admin, deleted_at) VALUES (:username, :password, 0, NULL)';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $password, PDO::PARAM_STR);
$stmt->execute();

header('Location: login.php');
exit();
