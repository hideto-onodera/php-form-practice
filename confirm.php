<?php
//フォームから送信された情報を受け取る
$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録（2/3）確認</title>
</head>

<body>
    <h1>ユーザー登録（2/3）確認</h1>
    <form action="complete.php" method="post">

        <p>以下の内容で登録します。よろしいですか？</p>
        <p>お名前:<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>メールアドレス:<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>年齢:<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>歳</p>

        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">

        <button type="button" onclick="history.back()">戻る</button>
        <button type="submit">登録する</complete></button>

    </form>
</body>

</html>