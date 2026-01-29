<?php
// 1. ログインチェックなど
session_start();
include("functions.php");
check_session_id();

// 2. ID受け取り
if (!isset($_GET['id'])) {
    exit('paramError');
}
$id = $_GET['id'];

// 3. DB接続・データ取得
$pdo = connect_to_db();
$sql = 'SELECT * FROM gs_logos_table WHERE id=:id';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

$record = $stmt->fetch(PDO::FETCH_ASSOC);

// データが取れなかった場合
if (!$record) {
    exit('データが見つかりませんでした');
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - 情報源の編集</title>
  <style>
    /* logos_input.php と同じスタイル */
    body{font-family:sans-serif; padding:20px;}
    fieldset{border:1px solid #ccc; padding:20px; border-radius:5px; max-width: 600px;}
    legend{font-weight:bold; font-size: 1.2em;}
    div{margin-bottom:15px;}
    label{display:inline-block; width:100px; font-weight:bold; vertical-align:top;}
    input[type=text], textarea, select {padding:5px; width: 70%;}
  </style>
</head>
<body>
  <form action="logos_update.php" method="POST">
    <fieldset>
      <legend>情報源の編集</legend>
      <a href="logos_read.php">一覧画面へ</a>
      <a href="logos_logout.php">ログアウト</a>
      <br><br>

      <div>
        <label>URL:</label>
        <input type="text" name="url" value="<?= $record['url'] ?>" required maxlength="255">
      </div>

      <div>
        <label>分類:</label>
        <select name="source_type">
          <option value="YouTube" <?= $record['type'] === 'YouTube' ? 'selected' : '' ?>>YouTube</option>
          <option value="記事" <?= $record['type'] === '記事' ? 'selected' : '' ?>>記事</option>
          <option value="書籍" <?= $record['type'] === '書籍' ? 'selected' : '' ?>>書籍</option>
          <option value="X" <?= $record['type'] === 'X' ? 'selected' : '' ?>>X</option>
          <option value="その他" <?= $record['type'] === 'その他' ? 'selected' : '' ?>>その他</option>
        </select>
      </div>

      <div>
        <label>該当箇所:</label>
        <input type="text" name="time_page" value="<?= $record['time_page'] ?>" maxlength="64">
      </div>

      <div>
        <label>要約:</label>
        <textarea name="summary" rows="4" maxlength="50"><?= $record['summary'] ?></textarea>
      </div>
      
      <input type="hidden" name="id" value="<?= $record['id'] ?>">

      <button type="submit">更新する</button>
    </fieldset>
  </form>
</body>
</html>