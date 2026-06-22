<?php
session_start();
require_once "db.php";

$message = "";

if (!empty($_POST["username"]) && !empty($_POST["password"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // すでに同じユーザー名があるか確認
    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch();

    if ($user) {
        $message = "このユーザー名はすでに使われています。";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password_hash) 
                VALUES (:username, :password_hash)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":password_hash", $password_hash, PDO::PARAM_STR);
        $stmt->execute();

        $message = "登録が完了しました。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ユーザー登録</title>
</head>
<body>

<h1>ユーザー登録</h1>

<?php if (!empty($message)): ?>
    <p><?php echo $message?></p>
<?php endif; ?>

<form action="" method="post">
    ユーザー名:
    <input type="text" name="username"><br>

    パスワード:
    <input type="password" name="password"><br>

    <input type="submit" value="登録">
</form>

<a href="m6_login.php">ログイン</a>

</body>
</html>