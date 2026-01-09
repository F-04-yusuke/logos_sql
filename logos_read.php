<?php
// 1. DB接続
try {
  $pdo = new PDO('mysql:dbname=gs_db;charset=utf8;host=localhost', 'root', '');
} catch (PDOException $e) {
  exit('DBConnectError:'.$e->getMessage());
}

// 2. 並び替え条件
$sort = $_GET['sort'] ?? 'indate';
$sql = "SELECT * FROM gs_logos_table ORDER BY indate DESC";
if ($sort === 'type') {
    $sql = "SELECT * FROM gs_logos_table ORDER BY type ASC, indate DESC";
}

$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

// 3. データ表示作成
$view="";
if($status==false) {
  $error = $stmt->errorInfo();
  exit("SQL_ERROR:".$error[2]);
}else{
  while( $result = $stmt->fetch(PDO::FETCH_ASSOC)){
    $url  = htmlspecialchars($result['url'], ENT_QUOTES, 'UTF-8');
    $type = htmlspecialchars($result['type'], ENT_QUOTES, 'UTF-8');
    $pos  = htmlspecialchars($result['time_page'], ENT_QUOTES, 'UTF-8');
    $sum  = htmlspecialchars($result['summary'], ENT_QUOTES, 'UTF-8');
    $time = htmlspecialchars($result['indate'], ENT_QUOTES, 'UTF-8');

    // --- 【追加ポイント1：PHP側】分類に応じて色を変える準備 ---
    $labelClass = '';
    if ($type === 'YouTube') {
        $labelClass = 'label-youtube'; // 赤系
    } elseif ($type === '記事') {
        $labelClass = 'label-article'; // 青系
    } elseif ($type === '書籍') {
        $labelClass = 'label-book';    // 緑系
    }
    // --------------------------------------------------

    $view .= "<tr>";
    $view .= "<td class='url-cell'><a href='{$url}' target='_blank'>{$url}</a></td>";
    
    // --- 【追加ポイント2：HTML出力】spanタグで囲んでクラスを付ける ---
    $view .= "<td class='type-cell'><span class='label {$labelClass}'>{$type}</span></td>";
    // ----------------------------------------------------------
    
    $view .= "<td>{$pos}</td>";
    $view .= "<td>{$sum}</td>";
    $view .= "<td>{$time}</td>";
    $view .= "</tr>";
  }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>LOGOS 根拠一覧（DB版）</title>
<style>
    table { border-collapse: collapse; width: 100%; margin-top: 10px; table-layout: fixed; font-family: sans-serif; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; word-wrap: break-word; vertical-align: middle; }
    th { background: #eee; }
    .url-cell { width: 30%; font-size: 0.9em; }
    .type-cell { width: 100px; text-align: center; } /* 分類の列幅を固定して中央寄せ */
    tbody tr:nth-child(even) { background-color: #f9f9f9; }
    tbody tr:hover { background-color: #ffffe0; transition: background-color 0.3s; }

    /* --- 【追加ポイント3：CSS】ラベルのデザイン --- */
    .label {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px; /* 角丸にする */
        color: white;        /* 文字色を白に */
        font-size: 0.85em;
        font-weight: bold;
        box-shadow: 1px 1px 3px rgba(0,0,0,0.2); /* ほんのり影をつける */
    }
    /* それぞれの色設定 */
    .label-youtube { background-color: #cc0000; } /* YouTubeカラー */
    .label-article { background-color: #007bff; } /* 記事っぽい青 */
    .label-book    { background-color: #28a745; } /* 書籍っぽい緑 */
    /* ------------------------------------------ */
</style>
</head>
<body>
<fieldset style="border: 2px solid #333; border-radius: 8px; padding: 20px;">
    <legend style="font-weight: bold; font-size: 1.2em; padding: 0 10px;">根拠の一覧（DB連携版）</legend>
    <div style="margin-bottom: 15px;">
        <a href="logos_input.php" style="text-decoration: none; background: #333; color: white; padding: 5px 10px; border-radius: 4px;">← 投稿画面に戻る</a>
        <span style="margin-left: 20px;">並び替え：</span>
        <a href="logos_read.php?sort=indate" style="margin-left: 5px;">【新着順】</a> | 
        <a href="logos_read.php?sort=type" style="margin-left: 5px;">【分類順】</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>URL</th>
          <th>分類</th>
          <th>該当箇所</th>
          <th>概略</th>
          <th>投稿時間</th>
        </tr>
      </thead>
      <tbody>
        <?= $view ?>
      </tbody>
    </table>
</fieldset>
</body>
</html>