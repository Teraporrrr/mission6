<?php
$dsn = 'mysql:dbname=XXXDB;host=localhost';
$user = 'XXXUSER';
$password = 'XXXPASSWORD';

$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$sql = "SHOW CREATE TABLE users";
$result = $pdo->query($sql);

foreach ($result as $row) {
    echo $row[1];
    echo "<hr>";
}

$sql = "SHOW CREATE TABLE categories";
$result = $pdo->query($sql);

foreach ($result as $row) {
    echo $row[1];
    echo "<hr>";
}

$sql = "SHOW CREATE TABLE themes";
$result = $pdo->query($sql);

foreach ($result as $row) {
    echo $row[1];
    echo "<hr>";
}
?>