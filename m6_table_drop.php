<?php
$dsn = 'mysql:dbname=XXXDB;host=localhost';
$user = 'XXXUSER';
$password = 'XXXPASSWORD';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$sql = 'DROP TABLE IF EXISTS themes,categories,users';
$stmt = $pdo->query($sql);

echo "テーブルを消去しました";

?>