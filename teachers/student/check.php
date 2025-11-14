<?php 
include_once "../../assets/php/conn.php";
$sql = "SELECT `joinDate` FROM `student` WHERE 1";
$result = mysqli_query($conn, $sql);
if($result){
    while($row = mysqli_fetch_assoc($result)){
        echo date("n", strtotime($row['joinDate']))."<br>";
    }
}else{
    echo "No records found.";
}
?>