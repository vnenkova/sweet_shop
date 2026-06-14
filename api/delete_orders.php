<?php

require_once "../db.php";

if (isset($_POST['id'])) {
	$id = $_POST['id'];
	$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
	$stmt->bind_param("i", $id);
	$result = $stmt->execute();
	$stmt->close();

	if ($result) {
		echo json_encode(['status' => 'success', 'message' => 'Успешно изтрита поръчка!']);
		exit;
	} else {
		echo json_encode(['status' => 'error', 'message' => 'Грешка при изтриване на поръчката!']);
		exit;
	}
}