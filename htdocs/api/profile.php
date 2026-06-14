<?php
require_once "../session_init.php";  

require_once "../db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Моля, първо се логнете!']);
    exit;
}

$address = $_POST['address'] ?? "";

if (empty($address)) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, попълнете адреса си!']);
	exit;
}

$stmt = $conn->prepare("UPDATE users SET address = ? where id = ?");
$stmt->bind_param("si", $address, $_SESSION['user_id']);
$result = $stmt->execute();
$stmt->close();

if ($result) {
	echo json_encode(['status' => 'success', 'message' => 'Успешно обновен адрес!']);
	exit;
} else {
	echo json_encode(['status' => 'error', 'message' => 'Грешка при обновяване на адрес!']);
	exit;
}