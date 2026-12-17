<?php
require_once "functions.php";
require_once "works.php";
require_once "reactions.php";

// POSTデータを取得
$reactions = $_POST["reactions"] ?? [];
$comment = $_POST["comment"] ?? "";
$work_id = filter_input(INPUT_POST, "work_id", FILTER_VALIDATE_INT);

// 作品IDの確認
if ($work_id === false || !isset($works[$work_id])) {
    exit("不正な作品IDです。");
}

// リアクションの形式を確認
if (!is_array($reactions)) {
    exit("不正なリアクションです。");
}

// リアクションがあるか確認。(リアクションが必須)
if (empty($reactions)) {
    exit("リアクションを1つ以上選択してください。");
}

// 送信されたリアクションが許可リストに含まれているか検証
foreach ($reactions as $reaction) {
    if (!in_array($reaction, $allowed_reactions, true)) {
        exit("許可されていないリアクションです。");
    }
} 

// CSVファイルのパス
$file_path = "data/reactions.csv";

// 投稿IDの初期値
$new_id = 1;

// CSVに既存データがある場合、最後の投稿IDを取得
if (file_exists($file_path) && filesize($file_path) > 0) {
    $file = fopen($file_path, "r");

    while (($row = fgetcsv($file)) !== false) {
        $new_id = (int)$row[0] + 1;
    }

    fclose($file);
}

// 保存するデータをまとめる
$data = [
    $new_id,
    $work_id,
    implode(" ", $reactions),
    $comment,
    date("Y-m-d H:i:s")
];

// CSVファイルを追記モードで開く
$file = fopen($file_path, "a");

// CSVに書き込む
if ($file === false) {
    exit("CSVファイルを開けませんでした。");
}

if (fputcsv($file, $data) === false) {
    fclose($file);
    exit("CSVへの保存に失敗しました。");
}

// ファイルを閉じる
fclose($file);

// 作品ページにリダイレクト
header("Location: detail.php?id=" . $work_id);
exit;