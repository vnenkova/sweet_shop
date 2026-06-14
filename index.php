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

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Начало</title>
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
<body>
	<header>
		<div class="nav-bg">
		<div class="d-flex">
			<ul class="nav">
				<li class="nav-item logo-item"><a href="index.php" class=""><img src="images\Dolce_Boutique_Logo.png" alt="logo" width="125" height="125"></a></li>
				<li class="nav-item"><a href="index.php" class="nav-link active">Начало</a></li>
				<li class="nav-item"><a href="products.php" class="nav-link">Продукти</a></li>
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
			<h1 class="site-name">~ Dolce Boutique – Изкуството на фините десерти ~</h1>
			<div class="row">
			  <div class="column">
			  	<p class="posts-title">Добре дошли в Dolce Boutique – Вашият малък свят на изящни десерти.</p>
				<br>
			  	<p class="posts-text">В Dolce Boutique съчетаваме артистичен подход, премиум съставки и модерна визия, за да създадем десерти, които впечатляват както на вкус, така и на външен вид. Всеки продукт е вдъхновен от европейската сладкарска култура и изработен с внимание към детайла.</p>
			  	<p class="posts-text">За нас красотата е в малките неща — нежният крем, балансираната сладост, перфектната текстура. Вярваме, че десертът е момент на наслада, който заслужава да бъде специален.</p>
			  </div>
			  <div class="column">
			  	<img src="images\purple_cake_index.png" alt="cake" width="500" height="500" class="cake">
			  </div>
			</div>
		</div>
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