<?php
session_start();
include('functions.php');
check_session_id();

// 1. 入力チェック（URLとIDは必須！）
if (!isset($_POST['url']) || $_POST['url'] === '') {
    exit('エラー：URLが入力されていません。');
}
if (!isset($_POST['id']) || $_POST['id'] === '') {
    exit('エラー：更新対象のIDが見つかりません。');
}

$url = $_POST['url'];
$type = $_POST['source_type'];
$time_page = $_POST['time_page'];
$summary = $_POST['summary'];
$id = $_POST['id'];

// 2. 文字数チェック
if (mb_strlen($summary) > 50) {
    echo "<p>エラー：要約が長すぎます（50文字以下にしてください）。</p>";
    echo "<p>現在の文字数: " . mb_strlen($summary) . "文字</p>";
    // ブラウザの戻るボタンで戻ってもらう
    exit();
}

$pdo = connect_to_db();

// 3. 更新SQL
$sql = 'UPDATE gs_logos_table SET url=:url, type=:type, time_page=:time_page, summary=:summary WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':summary', $summary, PDO::PARAM_STR);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

header("Location:logos_read.php");
exit();