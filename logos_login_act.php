<?php
// 最初にセッションを開始
session_start();
// 共通ファイル（DB接続）を読み込み
include("functions.php");

// 1. ログイン画面から送られてきたデータを受け取る
$lid = $_POST["lid"];
$lpw = $_POST["lpw"];

// 2. データベースに接続
$pdo = connect_to_db();

// 3. IDが一致するユーザーを探すSQL（退会していない人だけ）
$sql = "SELECT * FROM gs_user_table WHERE lid = :lid AND life_flg = 0";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$status = $stmt->execute();

// 4. データを取り出す
if ($status == false) {
    // SQLエラーがあれば表示
    $error = $stmt->errorInfo();
    exit("QueryError:".$error[2]);
}

// 抽出したデータを $val に入れる
$val = $stmt->fetch(PDO::FETCH_ASSOC);

// 5. パスワードがあっているかチェック
// password_verify(生パスワード, ハッシュ化されたパスワード)
if (!$val) {
    // ユーザーが見つからない場合
    echo "<p>IDまたはパスワードが間違っています。</p>";
    echo "<a href='logos_login.php'>戻る</a>";
    exit();
} else if(password_verify($lpw, $val['lpw'])){
    // 【成功！】
    // セッションに情報を預ける（これが「通行手形」になる）
    $_SESSION["chk_ssid"]  = session_id(); // セッションID
    $_SESSION["kanri_flg"] = $val['kanri_flg']; // 管理者かどうか
    $_SESSION["name"]      = $val['name'];      // 名前

    // 一覧画面へ移動
    header("Location: logos_read.php");
    exit();
} else {
    // パスワードが違う場合
    echo "<p>IDまたはパスワードが間違っています。</p>";
    echo "<a href='logos_login.php'>戻る</a>";
    exit();
}
?>