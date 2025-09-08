<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メール送信完了</title>
</head>
<body>
    <h1>仮会員登録ありがとうございます</h1>
    <p>本登録用のURLを送信しました。（デバッグ用に画面に表示）</p>
    <p><a href="<?php echo htmlspecialchars($verifyUrl); ?>">
        <?php echo htmlspecialchars($verifyUrl); ?>
    </a></p>
</body>
</html>