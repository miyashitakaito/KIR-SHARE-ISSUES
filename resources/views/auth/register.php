<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>仮会員登録</title>
</head>
<body>
    <h1>仮会員登録</h1>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="?page=register_submit" method="post">
        <label>Email: <input type="email" name="email" required></label><br>
        <button type="submit">登録</button>
    </form>
</body>
</html>