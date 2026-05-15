<?php
session_start();
include "db.php";

$id = $_GET['id'] ?? 1;

$rooms = [

1 => [
"title" => "Deluxe Room",
"price" => 50,
"image" => "https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80",
"description" => "Уютный современный номер с большой кроватью."
],

2 => [
"title" => "Luxury Suite",
"price" => 90,
"image" => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80",
"description" => "Просторный люкс с панорамными окнами."
],

3 => [
"title" => "Ocean View",
"price" => 80,
"image" => "https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80",
"description" => "Светлый номер с современным дизайном."
],

4 => [
"title" => "Family Room",
"price" => 70,
"image" => "https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80",
"description" => "Большой семейный номер."
],

5 => [
"title" => "Premium Suite",
"price" => 120,
"image" => "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80",
"description" => "Элегантный номер премиум класса."
],

6 => [
"title" => "Royal Apartment",
"price" => 150,
"image" => "https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1200&q=80",
"description" => "Роскошные апартаменты."
]

];

$room = $rooms[$id];

if(isset($_POST['book'])){

    if(!isset($_SESSION['user'])){
        die("Сначала войдите");
    }

    $user = $_SESSION['user'];
    $room_name = $room['title'];

    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    if($check_in >= $check_out){
        $success = "❌ Неверные даты";
    } else {

        // 🔴 проверка пересечений
        $check = mysqli_query($conn,
        "SELECT * FROM bookings 
        WHERE room_name='$room_name'
        AND (
            ('$check_in' <= check_out AND '$check_out' >= check_in)
        )");

        if(mysqli_num_rows($check) > 0){
            $success = "❌ Эти даты уже заняты";
        } else {

            mysqli_query($conn,
            "INSERT INTO bookings(username, room_name, check_in, check_out, price)
            VALUES('$user', '$room_name', '$check_in', '$check_out', {$room['price']})");

            $success = "✅ Номер забронирован";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title><?php echo $room['title']; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<section class="room-page">

<a class="back-btn" href="glav.php">
← На главную
</a>

<div class="room-box">

<img src="<?php echo $room['image']; ?>">

<div class="room-info">

<h1><?php echo $room['title']; ?></h1>

<p><?php echo $room['description']; ?></p>

<p style="font-size:22px; font-weight:bold;">
💰 Цена за ночь: <?php echo $room['price']; ?>$
</p>

<div class="stars">★★★★★</div>

<form method="POST">

<input type="date" name="check_in" required>
<input type="date" name="check_out" required>

<button class="book-btn" type="submit" name="book">
Забронировать
</button>

</form>

<?php
if(isset($success)){
echo "<p>$success</p>";
}
?>

</div>

</div>

</section>

</body>
</html>