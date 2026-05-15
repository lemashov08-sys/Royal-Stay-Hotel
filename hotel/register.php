<?php
session_start();
include "db.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// проверка есть ли уже такой пользователь
$check = mysqli_query($conn,
"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($check) > 0){
    $error = "Логин занят";
} else {

    mysqli_query($conn,
    "INSERT INTO users(username, password)
    VALUES('$username', '$password')");

    $_SESSION['user'] = $username;

    header("Location: glav.php");
    exit();
}

}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Регистрация</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<a href="glav.php">
<button style="margin:20px; padding:10px 20px; background:#111; color:white; border:none; border-radius:10px; cursor:pointer;">
🏠 На главную
</button>
</a>
<div class="auth-box">

<h1>Регистрация</h1>

<form method="POST">

<input type="text" name="username" placeholder="Логин" required>
<input type="password" name="password" placeholder="Пароль" required>

<button name="register">Зарегистрироваться</button>

</form>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

</div>

</body>
</html>