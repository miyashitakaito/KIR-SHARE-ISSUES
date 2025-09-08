<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>本登録</title>
</head>
<body>
    <h1>本登録フォーム</h1>
    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="?page=register_complete_submit" method="post">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <label>パスワード: <input type="password" name="password" required></label><br>
        <label>パスワード確認: <input type="password" name="password_confirm" required></label><br>
        <label>ニックネーム: <input type="text" name="nickname" required></label><br>
        <button type="submit">本登録</button>
    </form>
</body>
</html>