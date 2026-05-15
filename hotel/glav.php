<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Stay Hotel</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">

<div class="logo">
Royal Stay
</div>

<nav>

<?php if(isset($_SESSION['user'])){ ?>

<a href="profile.php">
<button>Профиль</button>
</a>

<?php }else{ ?>

<a href="login.php">
<button>Вход</button>
</a>

<a href="register.php">
<button>Регистрация</button>
</a>

<?php } ?>

<?php if(isset($_SESSION['user']) && $_SESSION['user'] == 'admin'){ ?>
<a href="admin.php">
<button>Админ панель</button>
</a>
<?php } ?>

</nav>

</header>

<section class="hero">

<div class="hero-content">

<h1>Royal Stay Hotel</h1>

<p>
Комфортные номера для идеального отдыха
</p>

</div>

</section>

<!-- ПОИСК -->
<form method="GET" action="search.php" class="search-box">

<input type="date" name="from" required>
<input type="date" name="to" required>

<button type="submit">🔍 Найти свободные номера</button>

</form>

<section class="rooms">

<h2>Наши номера</h2>

<div class="rooms-grid">

<a class="room-card" href="room.php?id=1">
<img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=60">
<h3>Deluxe Room</h3>
</a>

<a class="room-card" href="room.php?id=2">
<img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=60">
<h3>Luxury Suite</h3>
</a>

<a class="room-card" href="room.php?id=3">
<img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=60">
<h3>Ocean View</h3>
</a>

<a class="room-card" href="room.php?id=4">
<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=60">
<h3>Family Room</h3>
</a>

<a class="room-card" href="room.php?id=5">
<img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=60">
<h3>Premium Suite</h3>
</a>

<a class="room-card" href="room.php?id=6">
<img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=800&q=60">
<h3>Royal Apartment</h3>
</a>

</div>

</section>

</body>
</html>