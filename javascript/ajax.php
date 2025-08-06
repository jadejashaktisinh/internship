<?php


    if((int)$_GET["id"] < 100){

        echo json_encode(["msg"=>"ajax caaled with jquery with" . " ". $_GET["id"],"status"=>1]);
    }else{
        echo json_encode(["msg"=>"error came" . " ". $_GET["id"],"status"=>0]);
        
    }


?>