<?php
session_start();
include('functions.php');
check_session_id();

// 1. 入力チェック（URLだけは絶対必須！）
if (!isset($_POST['url']) || $_POST['url'] === '') {
    exit('エラー：URLが入力されていません。');
}

// データの受け取り
$url = $_POST['url'];
$type = $_POST['source_type']; // 分類は空でもOK（チェックしない）
$time_page = $_POST['time_page'];
$summary = $_POST['summary'];

// 2. 文字数チェック（サーバー側での厳密な検査）
// mb_strlen は日本語の文字数を正しく数える関数です
if (mb_strlen($summary) > 50) {
    echo "<p>エラー：要約が長すぎます（50文字以下にしてください）。</p>";
    echo "<p>現在の文字数: " . mb_strlen($summary) . "文字</p>";
    echo '<a href="logos_input.php">戻る</a>';
    exit();
}

// 3. DB接続
$pdo = connect_to_db();

// 4. データ登録SQL
$sql = 'INSERT INTO gs_logos_table(id, url, type, time_page, summary, indate, deleted_at) VALUES(NULL, :url, :type, :time_page, :summary, sysdate(), NULL)';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':summary', $summary, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header("Location:logos_input.php");
exit();