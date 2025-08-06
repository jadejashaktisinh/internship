<?php

        include_once "../classes/Admin.php";
        include_once "../classes/Department.php";
        include_once "../classes/Designation.php";
        include_once "../includes/mailer.php";

        $name = $_POST["name"]; 
        $email = $_POST["email"]; 
        $password = $_POST["password"]; 
        $gender = $_POST["gender"]; 
        $department_id  = $_POST["department"]; 
        $designation_id   = $_POST["designation"]; 
        $joining_date  = $_POST["date"]; 
        $salary  = $_POST["salary"]; 


        $admin = new Admin();
        $result = $admin->addEmploye($name,$email,$password,$gender,$department_id,$designation_id,$joining_date,$salary);
        if(!json_decode($result)->status){
                echo $result;
                die();
        }
        echo $result;
        $dept =  new Department();
        $desg =  new Designation();

        $deparment_name = $dept->getDepartment($department_id);
        $designation_name = $dept->getDepartment($designation_id);
        
        sendMail($name,$email,$deparment_name,$designation_name,$joining_date,$salary);
?>