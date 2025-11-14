<?php 
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");
include_once "../checklogin.php";
if($_SERVER['REQUEST_METHOD'] != 'PUT') {
    echo json_encode(["status"=>"err","message"=>"Unknown Request"]);
    exit;
}
include_once "../../assets/php/conn.php";
$data = json_decode(file_get_contents("php://input"));
if(!$data){
    echo json_encode(["status"=>"err","message"=>"Invalid input."]);
    exit;
}
$name = trim($data->name);
$email = trim($data->email);
$phone = trim($data->phone);
if(empty($name) || empty($email) || empty($phone)){
    echo json_encode(["status"=>"err","message"=>"All fields are required!"]);
    exit;
}else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo json_encode(["status"=>"err","message"=>"Please enter a valid email address!"]);
    exit;
}else if(strlen($name) < 3){
    echo json_encode(["status"=>"err","message"=>"Name should be at least 3 characters long!"]);
    exit;
}else if(strlen($phone) < 10 || strlen($phone) > 10){
    echo json_encode(["status"=>"err","message"=>"Please enter a valid phone number!"]);
    exit;
}else{
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phone = mysqli_real_escape_string($conn, $phone);
    $teacherId = $_SESSION['admin_id'];
    $sql = mysqli_query($conn, "UPDATE admin SET name='$name', email='$email', phoneNo='$phone' WHERE id='$teacherId'");
    if($sql){
        echo json_encode(["status"=>"success","message"=>"Profile updated successfully!"]);
        exit;
    }else{
        echo json_encode(["status"=>"err","message"=>"Failed to update profile. Please try again."]);
        exit;
    }
}
?>