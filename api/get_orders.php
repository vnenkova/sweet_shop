<?php
require_once "../session_init.php";  

require_once "../db.php";

if (!isset($_SESSION['user_id'])) {
	echo json_encode(['status' => 'error', 'message' => 'Моля, първо влезте в профила си!']);
	exit;
}

if (isset($_GET['user_id'])) {
	$filter_user_id = $_GET['user_id'];
}

$stmt = $conn->prepare("SELECT user_type FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$is_admin = $user['user_type'] == 1;

if ($is_admin) {
	if (!empty($filter_user_id)) {
		$stmt = $conn->prepare("SELECT orders.id, users.email, products.name, orders.sum, orders.status, orders.created_at, orders.delivered_on FROM orders JOIN users ON orders.user_id = users.id JOIN products on orders.product_id = products.id WHERE users.id = ? ORDER BY orders.created_at DESC");
		$stmt->bind_param("i", $filter_user_id);
	} else {
		$stmt = $conn->prepare("SELECT orders.id, users.email, products.name, orders.sum, orders.status, orders.created_at, orders.delivered_on FROM orders JOIN users ON orders.user_id = users.id JOIN products on orders.product_id = products.id ORDER BY orders.created_at DESC");
	}
} else {
	$stmt = $conn->prepare("SELECT orders.id, products.name, orders.sum, orders.status, orders.created_at, orders.delivered_on FROM orders JOIN products ON orders.product_id = products.id WHERE orders.user_id = ? ORDER BY orders.created_at DESC");
	$stmt->bind_param("i", $_SESSION['user_id']);
}

$stmt->execute();
$result = $stmt->get_result();

$colspan = $is_admin ? 8 : 6;

if ($result->num_rows === 0) {
    echo "<tr><td colspan='$colspan' style='text-align: center'>Нямате поръчки за показване.</td></tr>";
    exit;
}


$order_status = "";

$months = [
			1  => "Ян.",
			2  => "Фев.",
			3  => "Март",
			4  => "Апр.",
			5  => "Май",
			6  => "Юни",
			7  => "Юли",
			8  => "Авг.",
			9  => "Септ.",
			10 => "Окт.",
			11 => "Ное.",
			12 => "Дек."
		];

$weekdays = [
	"Monday"    => "Понеделник",
	"Tuesday"   => "Вторник",
	"Wednesday" => "Сряда",
	"Thursday"   => "Четвъртък",
	"Friday"    => "Петък",
	"Saturday"  => "Събота",
	"Sunday"    => "Неделя"
];

while ($row = $result->fetch_assoc()) {
	if ($row['status'] == 0) {
		$order_status = "Обработва се";
	} else if ($row['status'] == 1) {
		$order_status = "Доставена";
	}

	$date1 = new DateTime($row['created_at']);
	$weekday1 = $weekdays[$date1->format("l")]; 
	$day1 = $date1->format("j"); 
	$month1 = $months[(int)$date1->format("n")];
	$year1 = $date1->format("Y");
	$time1 = $date1->format("H:i");
	$ordered = "$weekday1, $day1 $month1 $year1, $time1";


	$delivered = $row['delivered_on'];

	if ($delivered == null) {
		$delivered = "-";
	} else {
		$date = new DateTime($delivered);

		$weekday = $weekdays[$date->format("l")]; //l -> извежда датата като ден на анг.
		$day = $date->format("j"); //j -> извежда датата като число (ден от месеца) без водеща 0
		$month = $months[(int)$date->format("n")]; //n -> извежда датата като число (месец от годината) без водеща 0
		$year = $date->format("Y");
		$time = $date->format("H:i");

		$delivered = "$weekday, $day $month $year, $time";

	}

	echo "
		<tr>
			<td class='white-bg'>{$row['id']}</td>";
	if ($is_admin) {
        echo "<td>{$row['email']}</td>";
    }
    echo "
			<td>{$row['name']}</td>
			<td>" . number_format($row['sum'], 2) . "лв.</td>
			<td class='status' data-status='{$row['status']}'>$order_status</td>
			<td>$ordered</td>
			<td>$delivered</td>
	";
	if ($is_admin) {
        echo "<td><input type='button' class='editOrder' data-id='{$row["id"]}' value='Редактирай'><br><input type='button' class='deleteOrder' data-id='{$row["id"]}' value='Изтрий'></td></tr>";
    }
}