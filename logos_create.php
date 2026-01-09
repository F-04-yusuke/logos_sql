<?php
// 1. POSTデータ取得
$url = $_POST['url'];
$type = $_POST['source_type'];
$time_page = $_POST['time_page'];
$summary = $_POST['summary'];

// 2. DB接続します
try {
  // XAMPPの初期設定（ホスト:localhost, ID:root, PW:なし）
  $pdo = new PDO('mysql:dbname=gs_db;charset=utf8;host=localhost', 'root', '');
} catch (PDOException $e) {
  exit('DBConnectError:'.$e->getMessage());
}

// 3. データ登録SQL作成
// SQLインジェクション対策のため、変数を直接入れずに :name のようにプレースホルダーを使います
$sql = "INSERT INTO gs_logos_table(id, url, type, time_page, summary, indate) VALUES(NULL, :url, :type, :time_page, :summary, sysdate())";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':summary', $summary, PDO::PARAM_STR);

// 4. SQL実行
$status = $stmt->execute();

// 5. データ登録処理後
if($status==false){
  // SQL実行時にエラーがある場合
  $error = $stmt->errorInfo();
  exit("SQL_ERROR:".$error[2]);
}else{
  // 成功したら入力画面に戻る
  header("Location: logos_input.php");
  exit();
}
?>