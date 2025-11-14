<?php 
header('Content-Type: application/json');
header(("Access-Control-Allow-Methods: POST"));
header(("Access-Control-Allow-Origin: *"));
header(("Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With"));
include_once "../checklogin.php";
if($_SERVER['REQUEST_METHOD'] != 'POST') {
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
$phNo = trim($data->phNo);
$class = trim($data->class);
$medium = trim($data->medium);
$gender = trim($data->gender);
$password = trim($data->password);
if(empty($name) || empty($email) || empty($phNo) || empty($class) || empty($medium) || empty($gender) || empty($password)){
    echo json_encode(["status"=>"err","message"=>"All fields are required!"]);
    exit;
}else if($medium != "Eng" && $medium != "Hin"){
    echo json_encode(["status"=>"err","message"=>"Invalid medium selected!"]);
    exit;
}else if(strlen($name) < 3){
    echo json_encode(["status"=>"err","message"=>"Name should be at least 3 characters long!"]);
    exit;
}else if(strlen($phNo) < 10){
    echo json_encode(["status"=>"err","message"=>"Please enter a valid phone number!"]);
    exit;
}else if($gender != "Male" && $gender != "Female" && $gender != "Other"){
    echo json_encode(["status"=>"err","message"=>"Invalid gender selected!"]);
    exit;
}else{
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phNo = mysqli_real_escape_string($conn, $phNo);
    $class = mysqli_real_escape_string($conn, $class);
    $medium = mysqli_real_escape_string($conn, $medium);
    $gender = mysqli_real_escape_string($conn, $gender);
    $password = mysqli_real_escape_string($conn, $password);
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = mysqli_query($conn, "INSERT INTO `student`(`name`, `email`, `phoneNo`, `class`, `medium`, `gender`, `joinDate`, `password`, `status`) VALUES ('$name','$email','$phNo','$class','$medium','$gender',NOW(),'$password','active')");
    if($sql){
        echo json_encode(["status"=>"success","message"=>"Student added successfully!"]);
        exit;
    }else{
        echo json_encode(["status"=>"err","message"=>"Failed to add student. Please try again."]);
        exit;
    }
}
?>