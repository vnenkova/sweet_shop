<?php
date_default_timezone_set('Europe/Sofia');

require_once "../db.php";

$now = new DateTime();
$now_str = $now->format("Y-m-d H:i:s");
$status = $_POST['status'];

if (isset($_POST['id'])) {
	$id = $_POST['id'];
	$stmt = $conn->prepare("UPDATE orders SET status = ?, delivered_on = ? WHERE id = ?");
	$stmt->bind_param("ssi", $status, $now_str, $id);
	$result = $stmt->execute();
	$stmt->close();

	if ($result) {
		echo json_encode(['status' => 'success', 'message' => 'Успешно обновена поръчка!']);
		exit;
	} else {
		echo json_encode(['status' => 'error', 'message' => 'Грешка при обновяване на поръчката!']);
		exit;
	}
}