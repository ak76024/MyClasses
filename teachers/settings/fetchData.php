<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");
include_once "../checklogin.php";
if($_SERVER['REQUEST_METHOD'] != 'GET') {
    echo json_encode(["status"=>"err","message"=>"Unknown Request"]);
    exit;
}
include_once "../../assets/php/conn.php";
$teacherId = $_SESSION['admin_id'];
$sql = mysqli_query($conn, "SELECT * FROM admin WHERE id='$teacherId'");
if($sql && mysqli_num_rows($sql) > 0) {
    $profile = mysqli_fetch_assoc($sql);
    echo json_encode(["status"=>"success","profile"=>$profile]);
} else {
    echo json_encode(["status"=>"err","message"=>"Failed to load profile data."]);
}
?>