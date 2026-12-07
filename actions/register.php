<?php
require_once __DIR__ . "/../models/User.php";

$email = $_POST['mail'];
$password = $_POST['pass'];
$fio = $_POST['fio'];

createUser($email, $password, $fio);