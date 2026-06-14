<?php
require_once "../session_init.php";  
require_once "../db.php";

if (!isset($_SESSION['user_id'])) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, първо влезте в профила си!']);
	exit;
}

$product_id = $_POST['product_id'];
$sum = $_POST['sum'];

$stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, sum) VALUES (?, ?, ?)");
$stmt->bind_param("iid", $_SESSION['user_id'], $product_id, $sum);
$result = $stmt->execute();
$stmt->close();

if ($result) {
	echo json_encode(['status' => 'success', 'message' => 'Успешно поръчахте!']);
	exit;
} else {
	echo json_encode(['status' => 'error', 'message' => 'Грешка при поръчване на продукт!']);
	exit;
}