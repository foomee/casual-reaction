<?php
require_once "functions.php";
require_once "works.php";
require_once "reactions.php";

// URLから作品IDを取得
$work_id = $id;

// 作品IDの確認
if ($work_id === false || $work_id === null || !isset($works[$work_id])) {
    exit("作品が見つかりません。");
}

// CSVファイルのパス
$file_path = "data/reactions.csv";

// 投稿データを格納する配列
$reactions_data = [];

// CSVファイルを読み込みモードで開く
$file = fopen($file_path, "r");

if ($file === false) {
    exit("CSVファイルを読み込めませんでした。");
}

// CSVを1行ずつ読み込む
while (($row = fgetcsv($file)) !== false) {
    $reactions_data[] = $row;
}

// 該当する投稿を別の配列に格納する
$filtered_reactions = [];

foreach ($reactions_data as $row) {
    if ($row[1] == $work_id) {
        $filtered_reactions[] = $row;
    }
}

// リアクションを格納する配列
$all_reactions = [];

// リアクションを分解
foreach ($filtered_reactions as $row) {
    $reactions = explode(" ", $row[2]);

    foreach ($reactions as $reaction) {
        $all_reactions[] = $reaction;
    }
}

// リアクションの集計
$result = array_count_values($all_reactions);
// 配列の値を基準に降順（大きい順）で並べ替える関数
arsort($result);

// ファイルを閉じる
fclose($file);

?>


<!-- 投稿が1件もない場合 -->
<?php if (empty($result)): ?>

    <p>まだリアクションはありません。</p>

<?php else: ?>

    <!-- リアクション集計 -->
    <div class="reaction-summary">

        <?php foreach ($result as $reaction => $count): ?>
            <div class="reaction-count">
                <span><?= h($reaction) ?></span>
                <span><?= $count ?></span>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- 投稿一覧 -->
    <div class="reaction-list">

        <?php foreach ($filtered_reactions as $row): ?>
            <div class="reaction-card">
                <p class="reaction-card-emojis">
                    <?= h($row[2]) ?>
                </p>

                <p class="reaction-card-comment">
                    <?= h($row[3]) ?>
                </p>

                <p class="reaction-card-date">
                    <?= h($row[4]) ?>
                </p>
            </div>
        <?php endforeach; ?>

    </div>

<?php endif; ?>