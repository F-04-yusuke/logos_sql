<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - 根拠の投稿（DB版）</title>
</head>
<body>
  <fieldset>
    <legend>根拠の投稿</legend>
    <a href="logos_read.php">一覧画面へ</a>
    <form action="logos_create.php" method="POST">
      <div>情報源URL: <input type="text" name="url" required></div>
      <div>
        分類: 
        <select name="source_type">
          <option value="YouTube">YouTube</option>
          <option value="記事">記事</option>
          <option value="書籍">書籍</option>
        </select>
      </div>
      <div>該当箇所: <input type="text" name="time_page" placeholder="例: 7:15"></div>
      <div>概略（抜粋）: <br>
        <textarea name="summary" rows="4" cols="40"></textarea>
      </div>
      <button type="submit">投稿</button>
    </form>
  </fieldset>
</body>
</html>