<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>入力内容確認</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>入力内容の確認</h1>
    <?php
    if($_SERVER["REQUEST_METHOD"]==="POST") {
        $username = $_POST["username"];
        $age = $_POST["age"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $question = $_POST["question"];
        $gender = $_POST["gender"];
    }


        //バリデーション
$errors = [];
if (empty($_POST['username']) || !preg_match('/^[ぁ-んァ-ヶ一-龠a-zA-Z]+$/u', $_POST['username'])) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}
if (!isset($_POST['age']) || !is_numeric($_POST['age']) || $_POST['age'] < 0 || $_POST['age'] > 150) {
    $errors[] = "年齢は0から150の間で入力してください。";
}
if (empty($_POST['phone']) || !preg_match('/^[0-9\-]+$/', $_POST['phone'])) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}
if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}
if (empty($_POST['address']) || !preg_match('/^[ぁ-んァ-ヶ一-龠a-zA-Z\s]+$/u', $_POST['address'])) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字のみ使用できます。";
}
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
} else {
    //入力内容の表示
    echo"<p>名前:" .htmlspecialchars($username,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>年齢:" .htmlspecialchars($age,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>電話番号:" .htmlspecialchars($phone,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>メールアドレス:" .htmlspecialchars($email,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>住所:" .htmlspecialchars($address,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>質問:" .htmlspecialchars($question,ENT_QUOTES,'UTF-8')."</p>";
    echo"<p>性別:" .htmlspecialchars($gender,ENT_QUOTES,'UTF-8')."</p>";
}
?>
</body>
</html>



    