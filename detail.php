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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($work) ?> | Reaction</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="container work-detail">

        <!-- 作品タイトル -->
        <h1 class="work-title"><?= h($work) ?></h1>

        <!-- 動画プレーヤー -->
        <section class="video-section">
            <div class="video-player">
                <!-- 後から動画プレーヤーを実装 -->
            </div>
        </section>

        <!-- リアクション投稿フォーム -->
        <section class="reaction-form">
            <h2>リアクションを送る</h2>

            <form action="save.php" method="post">

                <p>リアクションを選択してください</p>

                <?php foreach ($allowed_reactions as $reaction): ?>
                    <label>
                        <input
                            type="checkbox"
                            name="reactions[]"
                            value="<?= h($reaction) ?>"
                        >
                        <?= h($reaction) ?>
                    </label>
                <?php endforeach; ?>

                <p>コメント（任意）</p>

                <textarea name="comment" rows="4" cols="40"></textarea>

                <input type="hidden" name="work_id" value="<?= h($id) ?>">

                <p>
                    <button type="submit">送信</button>
                </p>

            </form>
        </section>

        <a href="index.php">作品一覧に戻る</a>

        <!-- リアクション表示 -->
        <section class="reaction-area">
            <h2>リアクション</h2>

            <?php require "result.php"; ?>
        </section>

        <a href="index.php">作品一覧に戻る</a>

    </main>

</body>
</html>