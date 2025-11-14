<?php
include_once "assets/php/conn.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];
$password = $data['password'];
session_start();

if(isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 5) {
    echo json_encode(["status" => "error", "message" => "Too many login attempts. Please try again after 10 minutes."]);
    exit;
}
if(empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Please fill all fields."]);
    exit;
}else{
    if(!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
    }
    $email = mysqli_real_escape_string($conn, trim($email));
    $password = mysqli_real_escape_string($conn, trim($password));

    $sql = mysqli_query($conn,"SELECT * FROM `admin` WHERE email='$email'");
    if(mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        $dbPassword = $row['password'];
        if(password_verify($password, $dbPassword)) {
            if(password_needs_rehash($dbPassword, PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE `admin` SET password='$newHash' WHERE email='$email'");
            }
            $_SESSION['admin_id'] = $row['id'];
            unset($_SESSION['login_attempts']);
            echo json_encode(["status" => "success", "message" => "Login successful."]);
        } else {
            $_SESSION['login_attempts']++;
            echo json_encode(["status" => "error", "message" => "Incorrect password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email."]);
    }
}
?>