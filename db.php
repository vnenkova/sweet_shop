<?php

$servername = "sql206.byethost10.com";
$username = "b10_40597055";
$password = "azimam5STINKI";
$dbname = "b10_40597055_sweet_shop_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
	die("Грешка при свързване!");
}

$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+02:00'");
