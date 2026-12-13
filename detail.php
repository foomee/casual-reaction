<?php
require_once "functions.php";
require_once "works.php";
require_once "reactions.php";

// URLから作品IDを取得
$id = $_GET["id"] ?? null;

// 作品IDが存在するか確認
if ($id === null || !isset($works[$id])) {
    exit("作品が見つかりません。");
}

$work = $works[$id];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= h($work) ?> | Reaction</title>
</head>
<body>
    <h1><?= h($work) ?></h1>

    <h2>リアクションを送る</h2>

    <form action="save.php" method="post">

        <p>リアクションを選択してください</p>

        <label>
            <input type="checkbox" name="reactions[]" value="❤️">
            ❤️
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="😂">
            😂
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="😭">
            😭
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="🔥">
            🔥
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="🌚">
            🌚
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="🍌">
            🍌
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="🗿">
            🗿
        </label>

        <label>
            <input type="checkbox" name="reactions[]" value="👽">
            👽
        </label>

        <p>コメント（任意）</p>

        <textarea name="comment" rows="4" cols="40"></textarea>

        <input type="hidden" name="work_id" value="<?= h($id) ?>">

        <p>
            <button type="submit">送信</button>
        </p>

    </form>

    <a href="index.php">作品一覧に戻る</a>
</body>
</html>