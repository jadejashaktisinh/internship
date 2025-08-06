<?php

        include_once "../classes/Department.php";
        include_once "../classes/Designation.php";
  
        $department = new Department();
        $designation = new Designation();
        $departments = $department->getDepartments();
        $designations = $designation->getDesignation();

        echo json_encode(["department"=>$departments,"designation"=>$designations]);
?>