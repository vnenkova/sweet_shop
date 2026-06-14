<?php

require_once "session_init.php";

if(isset($_SESSION['user_id'])) {
	header("Location: profile.php");
	exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Регистрация</title>
	<link rel="stylesheet" href="https://use.typekit.net/zpy8rod.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="images/cake_big_icon.ico">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="assets/js/main.js"></script>
</head>
<body>
	<header>
		<div class="nav-bg">
		<div class="d-flex">
			<ul class="nav">
				<li class="nav-item logo-item"><a href="index.php" class=""><img src="images\Dolce_Boutique_Logo.png" alt="logo" width="125" height="125"></a></li>
				<li class="nav-item"><a href="index.php" class="nav-link">Начало</a></li>
				<li class="nav-item"><a href="products.php" class="nav-link">Продукти</a></li>
				<?php if (isset($_SESSION['user_id'])) : ?>
					<li class="nav-item"><a href="profile.php" class="nav-link">Профил</a></li>
				<?php endif ?>
				<?php if (!isset($_SESSION['user_id'])) : ?>
					<li class="nav-item right-item"><a href="register.php" class="nav-link active">Регистрация</a></li>
					<li class="nav-item"><a href="login.php" class="nav-link">Вход</a></li>
				<?php endif ?>
				<?php if (isset($_SESSION['user_id'])) : ?>
					<li class="nav-item right-item"><a href="#" id="logoutLink" class="nav-link">Изход</a></li>
				<?php endif ?>
			</ul>
		</div>
	</div>
	</header>
	<main class="site-bg">
			<div class="con">
                <form class="form" action="#" method="#">
                    <h2 class="black">Регистрация</h2>
                    <label for="fname" class="font">Име:</label>
                    <input type="text" id="fname" name="first_name" placeholder="Вашето име">
                    <label for="lname" class="font">Фамилия:</label>
                    <input type="text" id="lname" name="last_name" placeholder="Вашата фамилия">
                    <label for="email" class="font">Имейл:</label>
                    <input type="email" id="email" name="email" placeholder="Вашият имейл">
                    <label for="addr">Адрес:</label>
                    <input type="text" id="addr" name="address" placeholder="Вашият адрес">
                    <label for="pass" class="font">Парола:</label>
                    <input type="password" id="pass" name="password" placeholder="Вашата парола">
                    <label for="pass_conf" class="font">Повторете паролата:</label>
                    <input type="password" id="pass_conf" name="password_confirmation" placeholder="Повторете паролата">
                    
                    <input type="submit" value="Регистрирай се!" class="button" id="regBtn">
                    <div class="noProfileDiv">
                    	<a href="login.php" class="noProfile">Вече имате профил? Влезте сега!</a>
                    </div>
                </form>   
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