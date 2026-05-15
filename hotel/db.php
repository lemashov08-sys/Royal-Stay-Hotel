<?php
$conn = mysqli_connect("localhost","root","","hotel_db");

if(!$conn){
    die("Ошибка подключения: " . mysqli_connect_error());
}
?>