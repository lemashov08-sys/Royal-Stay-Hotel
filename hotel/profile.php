<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

$user_safe = mysqli_real_escape_string($conn, $user);

$bookings = mysqli_query($conn,
"SELECT * FROM bookings WHERE username='$user_safe'");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Профиль</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="profile">

<h1>👤 <?php echo htmlspecialchars($user); ?></h1>

<a href="glav.php">
<button>🏠 На главную</button>
</a>

<a href="logout.php">
<button>🚪 Выйти</button>
</a>

<h2>🏨 Мои брони</h2>

<?php
if(mysqli_num_rows($bookings) > 0){
    while($b = mysqli_fetch_assoc($bookings)){
        echo "<div class='booking'>🏨 ".htmlspecialchars($b['room_name'])."</div>";
    }
} else {
    echo "<div class='booking'>У вас пока нет бронирований</div>";
}
?>

</div>

</body>
</html>