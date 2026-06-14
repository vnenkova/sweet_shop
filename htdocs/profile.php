<?php

require_once "session_init.php";

require_once "db.php";

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id, first_name, last_name, email, address, user_type FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
} else if (isset($_COOKIE['rememberMe'])) {
    $remember_token = $_COOKIE['rememberMe'];
    $stmt = $conn->prepare("SELECT id, first_name, last_name, email, address, user_type FROM users WHERE remember_token = ?");
    $stmt->bind_param("s", $remember_token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user) {
        $_SESSION['user'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_id'] = $user['id'];
    }
}

$customers = $conn->query("SELECT id, first_name, last_name FROM users WHERE id <> 5");
$customers_array = [];
while ($row = $customers->fetch_assoc()) {
	$customers_array[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Профил
    </title>
	<link rel="stylesheet" href="https://use.typekit.net/zpy8rod.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="images/cake_big_icon.ico">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="assets/js/main.js?v=1.0"></script>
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
					<li class="nav-item"><a href="profile.php" class="nav-link active">Профил</a></li>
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
		<div class="site-bg" style="padding-bottom: 100px">
		<div class="container" style="text-align: center;">
			<h1 class="site-name">Зравейте, <?php echo $_SESSION['user'] ?>! </h1>
				<div class="addr-div">
					<p style="margin-top: 0; margin-bottom: 0;">Вашият адрес:</p> 
					<textarea id="address" class="address"><?php echo $user['address'] ?></textarea>
					<input type="button" value="Запази" id="editAddress">
				</div>
				<div class="addr-div">
					<p style="margin-top: 0; margin-bottom: 0;">Вашият имейл:</p>
					<input type="email" class="email" id="email" disabled value="<?php echo $user['email'] ?>">
				</div>
				<?php if($user['user_type'] == 1) : ?>
					<div style="display:flex; margin-left: 600px">
						<div style="font-size: 18pt; padding-right: 10px;">Избери клиент:</div>
						<select name="" id="customer_select">
							<option value="" style="font-size: 16pt">избери</option>
							<?php foreach($customers_array as $c) : ?>
								<option value="<?php echo $c['id'] ?>" style="font-size: 16pt"><?php echo $c['first_name'] ?> <?php echo $c['last_name'] ?></option>
							<?php endforeach ?>
						</select>
						<input type="button" value="Филтрирай" id="filterBtn">
					</div>
				<?php endif ?>
				<table>
					<caption>
						<?php if($user['user_type'] == 1) : ?>Всички поръчки<?php endif ?>
						<?php if($user['user_type'] == 0) : ?>Вашите поръчки<?php endif ?>
					</caption>
					<thead style="background: #a380c9;">
						<tr>
							<th>Номер на поръчка</th>
							<?php if($user['user_type'] == 1) : ?>
								<th>Потребител</th>
							<?php endif ?>
							<th>Продукт</th>
							<th>Цена</th>
							<th>Статус</th>
							<th>Дата на поръчка</th>
							<th>Дата на доставка</th>
							<?php if($user['user_type'] == 1) : ?>
								<th>Действия</th>
							<?php endif ?>
						</tr>
					</thead>
					<tbody style="text-align: left;"></tbody>
				</table>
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
<script>
</script>
</body>
</html>