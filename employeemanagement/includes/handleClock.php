<?php

    session_start();
    include_once "../classes/Employee.php";
    $clockin =  $_POST["clockin"] ?? "";
    $clockout =  $_POST["clockout"] ?? "";
    $id =  $_POST["id"] ?? "";

    $employee = new Employee($_SESSION["user_id"]);


    if(!empty($clockin)){
           

                $employee->clockIn($clockin,$id);
          
    }else{
        $employee->clockOut($clockout,$id);

    }



?>