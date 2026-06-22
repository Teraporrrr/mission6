<?php
session_start();
require_once "db.php";

$theme_result = "";
$category_result = "";
$selected_category_id = "all";

$sql = "SELECT * FROM categories ORDER BY id ASC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

$sql = "SELECT themes.*, categories.name AS category_name
        FROM themes
        JOIN categories ON themes.category_id = categories.id
        ORDER BY themes.id ASC";
$stmt = $pdo->query($sql);
$all_themes = $stmt->fetchAll();

if (!empty($_POST["category_id"])) {
    $category_id = $_POST["category_id"];
    $selected_category_id = $category_id;
    
    // 「すべて」が選ばれた場合
    if ($category_id === "all") {
        $sql = "SELECT themes.*, categories.name AS category_name
                FROM themes
                JOIN categories ON themes.category_id = categories.id";
        $stmt = $pdo->query($sql);
        $themes = $stmt->fetchAll();
    } else {
        // 特定のカテゴリが選ばれた場合
        $sql = "SELECT themes.*, categories.name AS category_name
                FROM themes
                JOIN categories ON themes.category_id = categories.id
                WHERE themes.category_id = :category_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->execute();
        $themes = $stmt->fetchAll();
    }
    
    // PHPのrandom_int()でランダムに1つ選ぶ
    if (count($themes) > 0) {
        $random_index = random_int(0, count($themes) - 1);
        $theme = $themes[$random_index];

        $theme_result = $theme["theme"];
        $category_result = $theme["category_name"];
    } else {
        $theme_result = "このカテゴリにはまだトークテーマがありません。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>トークテーマガチャ</title>
    
    <style>
    body {
        margin: 0;
        font-family: "Arial", sans-serif;
        background: linear-gradient(135deg, #ffe6f0, #fff3c4);
        color: #333;
    }

    .container {
        max-width: 900px;
        margin: 10px auto;
        padding: 0px 10px;
        text-align: center;
    }

    .main-title {
        font-size: 32px;
        color: #ff3b6b;
        text-shadow: 2px 2px 0 #fff;
        margin-bottom: 15px;
    }

    .login-card {
        background: white;
        padding: 5px;
        border-radius: 5px;
        box-shadow: 0 4px 0 #f5a3b7;
        margin-bottom: 15px;
    }

    .login-card a {
        display: inline-block;
        margin: 5px;
        padding: 10px 18px;
        background: #ff6b81;
        color: white;
        text-decoration: none;
        border-radius: 999px;
        font-weight: bold;
    }

    .login-card a:hover {
        background: #ff4757;
    }

    .hint {
        color: #777;
        font-size: 14px;
    }

    .gacha-machine {
        width: 320px;
        margin: 0 auto 12px;
        background: #ff4d6d;
        border: 5px solid #d63031;
        border-radius: 24px;
        padding: 9px;
        box-shadow: 0 7px 0 #b71540;
        position: relative;
    }

    .gacha-top {
        background: #ffccd5;
        border: 4px solid white;
        width: 180px;
        height: 130px;
        margin: 0 auto 12px;
        border-radius: 50%;
        position: relative;
        overflow: hidden;
    }

    .capsule {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        position: absolute;
        border: 3px solid white;
    }

    .capsule:nth-child(1) {
        background: #74b9ff;
        top: 18px;
        left: 28px;
    }

    .capsule:nth-child(2) {
        background: #ffeaa7;
        top: 35px;
        left: 88px;
    }

    .capsule:nth-child(3) {
        background: #55efc4;
        top: 70px;
        left: 55px;
    }

    .capsule:nth-child(4) {
        background: #fd79a8;
        top: 65px;
        left: 120px;
    }

    .gacha-body {
        background: #fff;
        border-radius: 18px;
        padding: 18px;
        box-shadow: inset 0 0 0 4px #ffd6e0;
    }

    .gacha-body label {
        font-weight: bold;
        color: #ff3b6b;
    }

    select {
        padding: 10px;
        border-radius: 12px;
        border: 2px solid #ff9fbb;
        font-size: 16px;
        margin: 10px 0;
        background: #fff8fb;
    }

    .gacha-button {
        display: inline-block;
        margin-top: 10px;
        padding: 14px 28px;
        border: none;
        border-radius: 999px;
        background: #ffbe0b;
        color: #8a4b00;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 6px 0 #d99000;
    }

    .gacha-button:hover {
        transform: translateY(2px);
        box-shadow: 0 4px 0 #d99000;
    }

    .handle {
        width: 70px;
        height: 70px;
        background: #dfe6e9;
        border: 5px solid #636e72;
        border-radius: 50%;
        margin: 18px auto 0;
        position: relative;
    }

    .handle::after {
        content: "";
        width: 16px;
        height: 45px;
        background: #636e72;
        position: absolute;
        top: 10px;
        left: 27px;
        border-radius: 10px;
        transform: rotate(35deg);
    }

    .result-card {
        background: white;
        border: 5px solid #ffbe0b;
        border-radius: 30px;
        padding: 25px;
        margin: 30px auto;
        max-width: 600px;
        box-shadow: 0 8px 0 #e17055;
    }

    .result-card h2 {
        color: #ff3b6b;
        margin-top: 0;
    }

    .category-label {
        color: #636e72;
        font-weight: bold;
    }

    .theme-text {
        font-size: 26px;
        font-weight: bold;
        color: #2d3436;
        background: #fff3c4;
        padding: 18px;
        border-radius: 20px;
        display: inline-block;
    }

    .theme-list-title {
        margin-top: 50px;
        font-size: 28px;
        color: #ff3b6b;
    }

    .theme-list {
        display: grid;
        gap: 15px;
        margin-top: 20px;
    }

    .theme-item {
        background: white;
        padding: 18px;
        border-radius: 18px;
        border-left: 10px solid #ff6b81;
        box-shadow: 0 5px 0 #ffd6e0;
        text-align: left;
    }

    .theme-category {
        color: #ff3b6b;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .theme-content {
        font-size: 17px;
    }

    .empty-message {
        color: #777;
    }
</style>
</head>
<body>

<div class="container">

    <h1 class="main-title">トークテーマガチャ</h1>

    <div class="login-card">
        <?php if (!empty($_SESSION["user_id"])): ?>
            <p>
                <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?> さんでログイン中
            </p>
            <a href="m6_add_theme.php">カテゴリ&トークテーマ追加</a>
            <a href="m6_logout.php">ログアウト</a>
        <?php else: ?>
            <a href="m6_register.php">新規登録</a>
            <a href="m6_login.php">ログイン</a>
            <p class="hint">
                ↑ログインするとカテゴリとテーマが追加できるよ！
            </p>
        <?php endif; ?>
    </div>

    <div class="gacha-machine">
        <div class="gacha-top">
            <div class="capsule"></div>
            <div class="capsule"></div>
            <div class="capsule"></div>
            <div class="capsule"></div>
        </div>

        <div class="gacha-body">
            <form action="" method="post">
                <label>カテゴリ</label><br>

                <select name="category_id">
                    <option value="all" <?php if ($selected_category_id === "all") echo "selected"; ?>>
                        すべて
                    </option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category["id"]; ?>"
                            <?php if ($selected_category_id == $category["id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($category["name"], ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br>

                <input class="gacha-button" type="submit" value="ガチャを回す">
            </form>

            <div class="handle"></div>
        </div>
    </div>

    <?php if (!empty($theme_result)): ?>
        <div class="result-card">
            <h2>カプセルから出たテーマ</h2>

            <?php if (!empty($category_result)): ?>
                <p class="category-label">
                    カテゴリ：<?php echo htmlspecialchars($category_result, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>

            <p class="theme-text">
                <?php echo htmlspecialchars($theme_result, ENT_QUOTES, "UTF-8"); ?>
            </p>
        </div>
    <?php endif; ?>

    <h3 class="theme-list-title">トークテーマ一覧</h3>

    <div class="theme-list">
        <?php if (count($all_themes) > 0): ?>
            <?php foreach ($all_themes as $theme): ?>
                <div class="theme-item">
                    <div class="theme-category">
                        <?php echo htmlspecialchars($theme["category_name"], ENT_QUOTES, "UTF-8"); ?>
                    </div>

                    <div class="theme-content">
                        <?php echo htmlspecialchars($theme["theme"], ENT_QUOTES, "UTF-8"); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-message">まだトークテーマが登録されていません。</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>