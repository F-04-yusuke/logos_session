<?php
include('functions.php');

// 1. 入力チェック
if (
  !isset($_POST['lid']) || $_POST['lid'] === '' ||
  !isset($_POST['lpw']) || $_POST['lpw'] === ''
) {
  exit('paramError');
}

$lid = $_POST["lid"];
$lpw = $_POST["lpw"];

// 2. DB接続
$pdo = connect_to_db();

// 3. 重複チェック（同じIDの人がいないか確認）
$sql = 'SELECT COUNT(*) FROM gs_user_table WHERE lid=:lid';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// すでに1人以上いたらエラー
if ($stmt->fetchColumn() > 0) {
  echo '<p>すでに登録されているIDです。</p>';
  echo '<a href="logos_login.php">login</a>';
  exit();
}

// 4. 登録処理
// パスワードを暗号化
$lpw_hash = password_hash($lpw, PASSWORD_DEFAULT);

// 名前は「一般ユーザー」として登録、kanri_flgは0（一般）
$sql = 'INSERT INTO gs_user_table(id, name, lid, lpw, kanri_flg, life_flg) VALUES(NULL, "一般ユーザー", :lid, :lpw, 0, 0)';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$stmt->bindValue(':lpw', $lpw_hash, PDO::PARAM_STR); // 暗号化したパスワード

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// 5. ログイン画面へ
header("Location:logos_login.php");
exit();
?>