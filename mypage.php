<?php

session_start();

// ログインしていなければログイン画面へ戻す
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit();
}

$name = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$role = $_SESSION['is_admin'] == 1 ? '管理者' : '一般ユーザ';
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>マイページ</title>
</head>

<body>

  <h1>マイページ</h1>
  <p>ようこそ、<?= $name ?> さん（<?= $role ?>）</p>
  <p><a href="members.php">メンバー一覧</a></p>
  <p><a href="login.php">ログインに戻る</a></p>

</body>

</html>