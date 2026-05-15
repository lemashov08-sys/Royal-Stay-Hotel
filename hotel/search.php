<?php
include "db.php";

$from = $_GET['from'];
$to = $_GET['to'];

// все номера
$rooms = [
1 => "Deluxe Room",
2 => "Luxury Suite",
3 => "Ocean View",
4 => "Family Room",
5 => "Premium Suite",
6 => "Royal Apartment"
];

$free_rooms = [];

// проверяем каждый номер
foreach($rooms as $id => $name){

    $check = mysqli_query($conn,
    "SELECT * FROM bookings 
     WHERE room_name='$name'
     AND (
        (check_in <= '$to' AND check_out >= '$from')
     )");

    if(mysqli_num_rows($check) == 0){
        $free_rooms[$id] = $name;
    }
}
?>

<h1>Свободные номера</h1>

<?php foreach($free_rooms as $id => $name){ ?>
    <div class="room-card">
        🏨 <?php echo $name; ?>
        <a href="room.php?id=<?php echo $id; ?>">
            <button>Забронировать</button>
        </a>
    </div>
<?php } ?>

<?php if(empty($free_rooms)) echo "<p>Нет свободных номеров</p>"; ?>