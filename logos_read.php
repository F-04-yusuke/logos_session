<?php
session_start();             // 1. セッションを使う宣言
include("functions.php");    // 2. 関数ファイル読み込み
check_session_id();          // 3. ログイン状態のチェック

$pdo = connect_to_db();   // DB接続

// 論理削除されていない（deleted_atが空の）データだけ取得
$sql = 'SELECT * FROM gs_logos_table WHERE deleted_at IS NULL ORDER BY indate DESC';

$stmt = $pdo->prepare($sql);
try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$output = "";
foreach ($result as $record) {
    // URLや分類などの表示
    $output .= "<tr>";
    $output .= "<td><a href='{$record["url"]}' target='_blank'>リンク</a></td>";
    $output .= "<td>{$record["type"]}</td>";
    $output .= "<td>{$record["time_page"]}</td>";
    $output .= "<td>{$record["summary"]}</td>";
    $output .= "<td>{$record["indate"]}</td>";
    // 編集・削除ボタン（講義スタイル）
    $output .= "<td><a href='logos_edit.php?id={$record["id"]}'>編集</a></td>";
    $output .= "<td><a href='logos_delete.php?id={$record["id"]}'>削除</a></td>";
    $output .= "</tr>";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS一覧</title>
  <style>table{border-collapse: collapse; width: 100%;} td,th{border: 1px solid #ccc; padding: 10px;}</style>
</head>
<body>
  <fieldset>
    <legend>
      LOGOS一覧（ようこそ <?= $_SESSION['name'] ?> さん）
      <a href="logos_logout.php" style="color:red; font-size:12px; margin-left:10px;">[ログアウト]</a>
    </legend>
    <a href="logos_input.php">入力画面</a>
    <table>
      <thead>
        <tr>
          <th>URL</th>
          <th>分類</th>
          <th>箇所</th>
          <th>要約</th>
          <th>日時</th>
          <th>編集</th>
          <th>削除</th>
        </tr>
      </thead>
      <tbody>
        <?= $output ?>
      </tbody>
    </table>
  </fieldset>
</body>
</html>