<?php

    session_start();
    require_once "./db.php";
    require_once "../classes/Employee.php";
    require_once "../classes/Admin.php";

    if($_POST["type"] == "employee"){
            $employee = new Employee();

            $employee->login($_POST["email"],$_POST["password"]);
            die();
    }else{
            $admin = new Admin();
            $admin->login($_POST["email"],$_POST["password"]);
    }
   
 ?>

