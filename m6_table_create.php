<?php
$dsn = 'mysql:dbname=XXXDB;host=localhost';
$user = 'XXXUSER';
$password = 'XXXPASSWORD';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$sql_users = "CREATE TABLE IF NOT EXISTS users"
        ." ("
        . "id INT AUTO_INCREMENT PRIMARY KEY,"
        . "username VARCHAR(50) NOT NULL UNIQUE,"
        . "password_hash VARCHAR(255) NOT NULL"
        .");";
        
$stmt = $pdo->query($sql_users);

$sql_categories = "CREATE TABLE IF NOT EXISTS categories"
        ." ("
        . "id INT AUTO_INCREMENT PRIMARY KEY,"
        . "name VARCHAR(100) NOT NULL UNIQUE,"
        . "created_by INT,"
        . "FOREIGN KEY (created_by) REFERENCES users(id)"
        .");";
$stmt = $pdo->query($sql_categories);

$sql_themes = "CREATE TABLE IF NOT EXISTS themes"
        ." ("
        . "id INT AUTO_INCREMENT PRIMARY KEY,"
        . "category_id INT NOT NULL,"
        . "theme TEXT NOT NULL,"
        . "created_by INT,"
        . "FOREIGN KEY (category_id) REFERENCES categories(id),"
        . "FOREIGN KEY (created_by) REFERENCES users(id)"
        .");";
$stmt = $pdo->query($sql_themes);

echo "テーブルを作成しました";

?>