<?php

require_once "../session_init.php";  

session_unset();
session_destroy();

if (isset($_COOKIE['rememberMe'])) {
	setcookie('rememberMe', '', time() - 3600, '/', false, true);
}

echo json_encode(['status' => 'success', 'message' => 'Успешен изход от системата!']);
exit;