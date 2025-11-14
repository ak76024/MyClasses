<?php
include_once "assets/php/conn.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
$data = json_decode(file_get_contents("php://input"), true);
$studentEmail = $data['email'];
$password = $data['password'];


?>