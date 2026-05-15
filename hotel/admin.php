<?php
session_start();
include "db.php";

if(!isset($_SESSION['user']) || $_SESSION['user'] != 'admin'){
    die("Доступ запрещён");
}

// пользователи
$users = mysqli_query($conn, "SELECT * FROM users");

// бронирования
$bookings = mysqli_query($conn, "SELECT * FROM bookings");

// удаление брони
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id=$id");
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Админ панель</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <a href="glav.php">
<button style="margin:20px; padding:10px 20px; background:#111; color:white; border:none; border-radius:10px; cursor:pointer;">
🏠 На главную
</button>
</a>

<div class="admin">

<h1>🔐 Админ панель</h1>

<h2>👥 Пользователи</h2>

<table>
<tr>
<th>ID</th>
<th>Логин</th>
</tr>

<?php while($u = mysqli_fetch_assoc($users)){ ?>
<tr>
<td><?php echo $u['id']; ?></td>
<td><?php echo $u['username']; ?></td>
</tr>
<?php } ?>
</table>

<h2>🏨 Бронирования</h2>

<table>
<tr>
<th>ID</th>
<th>Пользователь</th>
<th>Номер</th>
<th>Заезд</th>
<th>Выезд</th>
<th>Действие</th>
<th>Цена</th>
</tr>

<?php while($b = mysqli_fetch_assoc($bookings)){ ?>
<tr>
<td><?php echo $b['id']; ?></td>
<td><?php echo $b['username']; ?></td>
<td><?php echo $b['room_name']; ?></td>
<td><?php echo $b['check_in']; ?></td>
<td><?php echo $b['check_out']; ?></td>
<td><?php echo $b['price']; ?>$</td>
<td>
<a href="?delete=<?php echo $b['id']; ?>">
<button>❌ Отменить</button>
</a>
</td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>