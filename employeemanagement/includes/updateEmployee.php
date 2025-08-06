<?php

     include_once "../classes/Admin.php";

        $name = $_POST["name"]; 
        $id = $_POST["id"]; 
        $email = $_POST["email"]; 
       
        $gender = $_POST["gender"]; 
        $department_id  = $_POST["department"]; 
        $designation_id   = $_POST["designation"]; 
        
        $salary  = $_POST["salary"]; 


        $admin = new Admin($id);
        $admin->updateEmployee($name,$email,$gender,$department_id,$designation_id,$salary);
?>