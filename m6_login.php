<?php
session_start();
require_once "db.php";

if (!empty($_POST["username"]) && !empty($_POST["password"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: m6_index.php");
        exit;
    } else {
        echo "ユーザー名またはパスワードが違います";
    }
}
?>

<form action="" method="post">
    ユーザー名:
    <input type="text" name="username"><br>

    パスワード:
    <input type="password" name="password"><br>

    <input type="submit" value="ログイン">
</form>