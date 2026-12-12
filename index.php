<?php
require_once "functions.php";
require_once "works.php";
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Reaction</title>
</head>
<body>
    <h1>作品一覧</h1>

    <?php foreach ($works as $id => $work): ?>
        <div>
            <a href="detail.php?id=<?= $id ?>">
                <?= h($work) ?>
            </a>
        </div>
    <?php endforeach; ?>

</body>
</html>