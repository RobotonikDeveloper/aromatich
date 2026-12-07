<?php
require_once __DIR__ . "/../models/User.php";

header('Content-Type: application/json; charset=utf-8');

$email = $_POST['mail'];
$password = $_POST['pass'];

$result = loginUser($email, $password);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => 'Неверная почта или пароль!'
    ]);
} else {
    echo json_encode([
        'success' => true,
        'message' => 'Авторизация успешна!'
    ]);
}