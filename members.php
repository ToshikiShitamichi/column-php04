<?php

session_start();

// メンバー限定ページ：ログインしていなければログイン画面へ
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit();
}

$dbn = 'mysql:dbname=p2p_sample;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd = '';
$pdo = new PDO($dbn, $user, $pwd);

$sql = 'SELECT username FROM users_table WHERE deleted_at IS NULL';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>メンバー一覧</title>
</head>

<body>

  <h1>メンバー一覧</h1>

  <ul>
    <?php foreach ($rows as $row): ?>
      <li><?= $row['username'] ?></li>
    <?php endforeach; ?>
  </ul>

  <p><a href="mypage.php">マイページ</a></p>

</body>

</html>
