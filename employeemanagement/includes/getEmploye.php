<?php

        session_start();
        include_once "../classes/Employee.php";
        
        $id = $_GET["id"] ?? $_SESSION["user_id"] ?? $_COOKIE["user_id"];
        $type = $_GET["type"] ?? "";
        $employee = new Employee($id);

        if($type != "all"){
            
            $employee->getData();   
        }else{
            $employee->getAllEmployee();
        }   



?>