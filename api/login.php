<?php

require_once "../db.php";

$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";
$remember = isset($_POST['remember']) ? (int)$_POST['remember'] : 0;

$check_recaptcha = $_POST['recaptcha'];


//функция за произволен стринг (за токен)
function randomStr($length)
{
	return substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ", $length)), 0, $length);
}

//проверка за непопълнени полета
if (empty($email) || empty($password)) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, попълнете всички полета!']);
	exit;
}

//проверка за невалиден имейл
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	echo json_encode(['status' => 'error', 'message' => 'Невалиден имейл адрес!']);
	exit;
}

//recaptcha проверка
if (!$response->success) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, потвърдете, че не сте робот!']);
	exit;
}

//вход + проверка за верни данни
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
	if (password_verify($password, $user['password'])) {
		$_SESSION['user'] = $user['first_name'] . ' ' . $user['last_name'];
		$_SESSION['user_id'] = $user['id'];
		if ($remember) {
			$remember_token = randomStr(20);
			$stmt = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
			$stmt->bind_param("si", $remember_token, $user['id']);
			$stmt->execute();
			setcookie('rememberMe', $remember_token, time() + (60 * 60 * 24 * 30), "/", false, true);
		} 
		echo json_encode(['status' => 'success', 'message' => 'Успешен вход в системата!']);
	} else {
		echo json_encode(['status' => 'error', 'message' => 'Грешни данни за вход! Моля, опитайте пак!']);
		exit;
	}
} else {
	echo json_encode(['status' => 'error', 'message' => 'Грешни данни за вход! Моля, опитайте пак!']);
	exit;
}


