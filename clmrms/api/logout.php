<?php
require_once __DIR__ . '/../includes/bootstrap.php';

logout_user();

// Redirect based on optional query, default to user login
$to = $_GET['to'] ?? '../user/login.php';
header('Location: ' . $to);
exit;
