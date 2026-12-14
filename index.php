<?php
require_once "functions.php";
require_once "works.php";
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reaction</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="container">

        <h1>作品一覧</h1>

        <div class="work-list">
            <?php foreach ($works as $id => $work): ?>
                <a class="work-card" href="detail.php?id=<?= $id ?>">
                    <div class="work-thumbnail"></div>

                    <div class="work-info">
                        <h2><?= h($work) ?></h2>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    </main>

</body>
</html>