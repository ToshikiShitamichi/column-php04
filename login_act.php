<?php

session_start();

$dbn = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd = '';
$pdo = new PDO($dbn, $user, $pwd);

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 【注意】このファイルはわざと危険な書き方にしてあります。記事に沿って直していきます。

$sql = "SELECT * FROM users_table WHERE username = '$username' AND password = '$password' AND deleted_at IS NULL";
$stmt = $pdo->prepare($sql);
// $stmt->bindValue(':username', $username, PDO::PARAM_STR);
// $stmt->bindValue(':password', $password, PDO::PARAM_STR);
$stmt->execute();

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
  $_SESSION['login_id'] = $row['id'];
  $_SESSION['username'] = $row['username'];
  $_SESSION['is_admin'] = $row['is_admin'];
  header('Location: mypage.php');
  exit();
} else {
  // $safe = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
  echo "<p>「{$username}」ではログインできませんでした。</p>";
  echo '<a href="login.php">ログインに戻る</a>';
  exit();
}
