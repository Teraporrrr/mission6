<?php
session_start();
require_once "db.php";

// ログインしていない場合はログインページへ
if (empty($_SESSION["user_id"])) {
    header("Location: m6_login.php");
    exit;
}

$message = "";
$selected_category_id = "";

// カテゴリ追加処理
if (!empty($_POST["action"]) && $_POST["action"] === "add_category") {
    if (!empty($_POST["category_name"])) {
        $category_name = trim($_POST["category_name"]);
        $user_id = $_SESSION["user_id"];

        // すでに同じカテゴリがあるか確認
        $sql = "SELECT id FROM categories WHERE name = :name";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":name", $category_name, PDO::PARAM_STR);
        $stmt->execute();
        $category = $stmt->fetch();

        if ($category) {
            // すでにある場合は、そのカテゴリを選択状態にする
            $selected_category_id = $category["id"];
            $message = "そのカテゴリはすでに存在します。";
        } else {
            // 新しいカテゴリを追加
            $sql = "INSERT INTO categories (name, created_by) 
                    VALUES (:name, :created_by)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":name", $category_name, PDO::PARAM_STR);
            $stmt->bindParam(":created_by", $user_id, PDO::PARAM_INT);
            $stmt->execute();

            // 追加したカテゴリのIDを取得
            $selected_category_id = $pdo->lastInsertId();

            $message = "カテゴリを追加しました。";
        }
    } else {
        $message = "カテゴリ名を入力してください。";
    }
}

// トークテーマ追加処理
if (!empty($_POST["action"]) && $_POST["action"] === "add_theme") {
    if (!empty($_POST["category_id"]) && !empty($_POST["theme"])) {
        $category_id = $_POST["category_id"];
        $theme = trim($_POST["theme"]);
        $user_id = $_SESSION["user_id"];

        $sql = "INSERT INTO themes (category_id, theme, created_by)
                VALUES (:category_id, :theme, :created_by)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->bindParam(":theme", $theme, PDO::PARAM_STR);
        $stmt->bindParam(":created_by", $user_id, PDO::PARAM_INT);
        $stmt->execute();

        $selected_category_id = $category_id;
        $message = "トークテーマを追加しました。";
    } else {
        $message = "カテゴリとトークテーマを入力してください。";
    }
}

// カテゴリ一覧を取得
$sql = "SELECT * FROM categories ORDER BY id ASC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>トークテーマ追加</title>
    
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffe6f0, #fff3c4);
            color: #333;
        }

        .container {
            max-width: 760px;
            margin: 25px auto;
            padding: 15px;
            text-align: center;
        }

        .main-title {
            font-size: 34px;
            color: #ff3b6b;
            text-shadow: 2px 2px 0 #fff;
            margin-bottom: 18px;
        }

        .login-card {
            background: white;
            padding: 14px;
            border-radius: 20px;
            box-shadow: 0 5px 0 #f5a3b7;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .message {
            background: #fff3c4;
            border: 3px solid #ffbe0b;
            color: #8a4b00;
            padding: 12px;
            border-radius: 16px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 7px 0 #ffd6e0;
            border: 4px solid #ff9fbb;
        }

        .form-card h2 {
            margin-top: 0;
            color: #ff3b6b;
            font-size: 24px;
        }

        .form-card p {
            color: #666;
            font-size: 14px;
        }

        input[type="text"],
        select {
            width: 80%;
            max-width: 420px;
            padding: 12px;
            margin: 8px 0 14px;
            border-radius: 14px;
            border: 2px solid #ff9fbb;
            background: #fff8fb;
            font-size: 16px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            padding: 12px 24px;
            border: none;
            border-radius: 999px;
            background: #ffbe0b;
            color: #8a4b00;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 0 #d99000;
        }

        input[type="submit"]:hover {
            transform: translateY(2px);
            box-shadow: 0 3px 0 #d99000;
        }

        .category-card {
            position: relative;
        }

        .category-card::before {
            content: "＋";
            position: absolute;
            top: -18px;
            left: 20px;
            background: #55efc4;
            color: white;
            width: 42px;
            height: 42px;
            line-height: 42px;
            border-radius: 50%;
            font-size: 28px;
            font-weight: bold;
            border: 4px solid white;
        }

        .theme-card {
            position: relative;
        }

        .theme-card::before {
            content: "★";
            position: absolute;
            top: -18px;
            left: 20px;
            background: #ff6b81;
            color: white;
            width: 42px;
            height: 42px;
            line-height: 42px;
            border-radius: 50%;
            font-size: 24px;
            font-weight: bold;
            border: 4px solid white;
        }

        .empty-message {
            background: white;
            padding: 18px;
            border-radius: 18px;
            box-shadow: 0 5px 0 #ffd6e0;
            color: #777;
        }

        .nav-links {
            margin-top: 20px;
        }

        .nav-links a {
            display: inline-block;
            margin: 5px;
            padding: 10px 18px;
            background: #ff6b81;
            color: white;
            text-decoration: none;
            border-radius: 999px;
            font-weight: bold;
        }

        .nav-links a:hover {
            background: #ff4757;
        }

        .small-gacha {
            width: 120px;
            height: 120px;
            background: #ff4d6d;
            border: 5px solid #d63031;
            border-radius: 28px;
            margin: 0 auto 20px;
            position: relative;
            box-shadow: 0 6px 0 #b71540;
        }

        .small-gacha-window {
            width: 70px;
            height: 55px;
            background: #ffccd5;
            border: 4px solid white;
            border-radius: 50%;
            position: absolute;
            top: 14px;
            left: 20px;
        }

        .small-gacha-button {
            width: 34px;
            height: 34px;
            background: #dfe6e9;
            border: 4px solid #636e72;
            border-radius: 50%;
            position: absolute;
            bottom: 16px;
            left: 38px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1 class="main-title">トークテーマ追加</h1>

    <div class="small-gacha">
        <div class="small-gacha-window"></div>
        <div class="small-gacha-button"></div>
    </div>

    <div class="login-card">
        <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8"); ?> さんでログイン中
    </div>

    <?php if (!empty($message)): ?>
        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <div class="form-card category-card">
        <h2>カテゴリを追加</h2>
        <p>追加したいカテゴリがない場合は、先にここで登録できます。</p>

        <form action="" method="post">
            <input type="hidden" name="action" value="add_category">

            <input type="text" name="category_name" placeholder="例：エンタメ">

            <br>

            <input type="submit" value="カテゴリを追加">
        </form>
    </div>

    <div class="form-card theme-card">
        <h2>トークテーマを追加</h2>
        <p>カテゴリを選んで、そのカテゴリに新しいトークテーマを入れます。</p>

        <?php if (count($categories) > 0): ?>

            <form action="" method="post">
                <input type="hidden" name="action" value="add_theme">

                <select name="category_id">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category["id"]; ?>"
                            <?php if ($selected_category_id == $category["id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($category["name"], ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br>

                <input type="text" name="theme" placeholder="例：好きな食べ物は？">

                <br>

                <input type="submit" value="トークテーマを追加">
            </form>

        <?php else: ?>

            <p class="empty-message">
                カテゴリがまだありません。先にカテゴリを追加してください。
            </p>

        <?php endif; ?>
    </div>

    <div class="nav-links">
        <a href="m6_index.php">トップへ戻る</a>
        <a href="m6_logout.php">ログアウト</a>
    </div>

</div>

</body>
</html>