<?php



    $id = $_GET["id"];
    $value =$_GET["value"];
    $type =  $_GET["type"];

    $conn = mysqli_connect("localhost","root","","shoper");

    if(!$conn){

        die("connection error");
    }


    if($type == "category"){

        $sql  = "update category set category_name = ? where category_id = ?";
    }else{
        $sql  = "update subcategory set subcategory_name = ? where subcategory_id = ?";

    }
    $st = $conn->prepare($sql);
    $st->bind_param("ss",$value,$id);
    if($st->execute()){
        echo json_encode(["status"=>1,"msg"=>"category updated"]);
    }


?>



