<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$username_safe = mysqli_real_escape_string($conn, $username);

$result = mysqli_query($conn,
"SELECT * FROM users WHERE username='$username_safe'");

$user = mysqli_fetch_assoc($result);

if($user){

    if(password_verify($password, $user['password'])){

        $_SESSION['user'] = $user['username'];

        header("Location: profile.php");
        exit();

    } else {
        $error = "❌ Неверный пароль";
    }

} else {
    $error = "❌ Пользователь не найден";
}

}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <a href="glav.php">
<button style="margin:20px; padding:10px 20px; background:#111; color:white; border:none; border-radius:10px; cursor:pointer;">
🏠 На главную
</button>
</a>

<div class="auth-box">

<h1>Вход</h1>

<form method="POST">

<input type="text" name="username" placeholder="Логин" required>
<input type="password" name="password" placeholder="Пароль" required>

<button name="login">Войти</button>

</form>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

</div>

</body>
</html>