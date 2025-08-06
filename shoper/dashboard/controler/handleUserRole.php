<?php

        
$id = $_GET['id'] ?? '';
$type = $_GET['type'] ?? '';

$conn = mysqli_connect("localhost", "root", "", "shoper");



if (!$conn) {
    die("connetion error");
}

if($type == "assign"){

    $sql = "UPDATE users SET role = 'manager' WHERE user_id = '$id'";

    if($conn->execute_query($sql)){
        echo json_encode(["status"=>1,"msg"=>"asssigned"]);
    }
}else{
    
    $sql = "DELETE FROM users WHERE user_id = '$id'";

    if($conn->execute_query($sql)){
        echo json_encode(["status"=>1,"msg"=>"deleted"]);
    }
}

?>