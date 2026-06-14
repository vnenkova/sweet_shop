<?php

require_once "session_init.php";

require_once "db.php";

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id, first_name, last_name, address, user_type FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
} else if (isset($_COOKIE['rememberMe'])) {
    $remember_token = $_COOKIE['rememberMe'];
    $stmt = $conn->prepare("SELECT id, first_name, last_name, address, user_type FROM users WHERE remember_token = ?");
    $stmt->bind_param("s", $remember_token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user) {
        $_SESSION['user'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_id'] = $user['id'];
    }
}

$desserts = $conn->query("SELECT id, name, photo, price, weight FROM products");
$desserts_array = [];

while ($row = $desserts->fetch_assoc()) {
	$desserts_array[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Продукти</title>
	<link rel="stylesheet" href="https://use.typekit.net/zpy8rod.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="images/cake_big_icon.ico">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="assets/js/main.js"></script>
</head>
<div id="popup-message">🍫Добавено в кошницата!🍫</div>
<body>
	<header>
		<div class="nav-bg">
		<div class="d-flex">
			<ul class="nav">
				<li class="nav-item logo-item"><a href="index.php" class=""><img src="images\Dolce_Boutique_Logo.png" alt="logo" width="125" height="125"></a></li>
				<li class="nav-item"><a href="index.php" class="nav-link">Начало</a></li>
				<li class="nav-item"><a href="products.php" class="nav-link active">Продукти</a></li>
				<?php if (isset($_SESSION['user_id'])) : ?>
					<li class="nav-item"><a href="profile.php" class="nav-link">Профил</a></li>
				<?php endif ?>
				<?php if (!isset($_SESSION['user_id'])) : ?>
					<li class="nav-item right-item"><a href="register.php" class="nav-link">Регистрация</a></li>
					<li class="nav-item"><a href="login.php" class="nav-link">Вход</a></li>
				<?php endif ?>
				<?php if (isset($_SESSION['user_id'])) : ?>
					<li class="nav-item right-item"><a href="#" id="logoutLink" class="nav-link">Изход</a></li>
				<?php endif ?>
			</ul>
		</div>
	</div>
	</header>
	<main>
		<div class="site-bg">
		<div class="container d-flex">
			<h1 class="site-name">~ Dolce Boutique – Нашите предложения ~</h1>
		</div>
		<div class="container d-flex">
			<?php foreach ($desserts_array as $d) : ?>
				<div class="img-box">
					<img src="<?php echo $d['photo'] ?>" alt="<?php echo $d['name'] ?>" width="380" height="450">
					<p><?php echo $d['name'] ?></p>
					<p class="txt">Цена: <?php echo number_format($d['price'], 2) ?> лв./<?php echo $d['weight'] ?> гр.</p>
					<button class="black order" data-id="<?php echo $d['id'] ?>" data-price="<?php echo $d['price'] ?>">Вземи ме!</button>
				</div>
			<?php endforeach ?>
		</div>
	</main>
	<footer>
            <div class="footerDiv">
            	<div class="icons">
	            	<a href="#" class="fa fa-facebook"></a>
	            	<a href="#" class="fa fa-instagram"></a>
	            	<a href="#" class="fa fa-twitter"></a>
            	</div>
            	<div class="copyright">
            		Вероника Ненкова 2025 &copy; Всички права запазени.
            	</div>
            </div>
	</footer>
</div>
</body>
</html>