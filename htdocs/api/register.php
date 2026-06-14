<?php

require_once "../db.php";

$first_name = $_POST["first_name"] ?? "";
$last_name = $_POST["last_name"] ?? "";
$email = $_POST["email"] ?? "";
$address = $_POST["address"] ?? "";
$password = $_POST["password"] ?? "";
$password_confirmation = $_POST["password_confirmation"] ?? "";

$check_recaptcha = $_POST["recaptcha"];


$hashPassword = password_hash($password, PASSWORD_DEFAULT);

//проверка за непопълнени полета
if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($password_confirmation)) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, попълнете всички полета!']);
	exit;
}

//проверка за невалидно име
if (!preg_match("/^[a-zA-Zа-яА-ЯёЁЪъЩщЮюЯяЙйЁё'\s-]+$/u", $first_name)) {
	echo json_encode(['status' => 'error', 'message' => 'Невалидно име!']);
	exit;
}

//проверка за невалидна фамилия
if (!preg_match("/^[a-zA-Zа-яА-ЯёЁЪъЩщЮюЯяЙйЁё'\s-]+$/u", $last_name)) {
	echo json_encode(['status' => 'error', 'message' => 'Невалидна фамилия!']);
	exit;
}

//проверка за невалиден имейл
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	echo json_encode(['status' => 'error', 'message' => 'Невалиден имейл адрес!']);
	exit;
}

//проверка за невалиден адрес
if (!is_string($address) || !preg_match("/[\p{L}]/u", $address)) {
    echo json_encode(['status' => 'error', 'message' => 'Невалиден адрес!']);
    exit;
}

//проверка за съвпадение на паролите
if ($password != $password_confirmation) {
	echo json_encode(['status' => 'error', 'message' => 'Паролите не съвпадат!']);
	exit;
}

//recaptcha проверка
if (!$response->success) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, потвърдете, че не сте робот!']);
	exit;
}

//проверка дали такъв потребител вече съществува
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
	echo json_encode(['status' => 'error', 'message' => 'Вече съществува потребител с този имейл!']);
	exit;
}

//иначе - ако такъв потребител не съществува, да се добави в базата
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, address, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $first_name, $last_name, $email, $address, $hashPassword);
$result = $stmt->execute(); //true или false

if ($result) {
	echo json_encode(['status' => 'success', 'message' => 'Успешно се регистрирахте!']);
	exit;
} else {
	echo json_encode(['status' => 'error', 'message' => 'Грешка при регистрация! Моля, опитайте пак!']);
	exit;
}






