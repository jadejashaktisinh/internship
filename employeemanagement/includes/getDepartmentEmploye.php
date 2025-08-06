<?php

        include_once "../classes/Department.php";

        $department = new Department();
        $result = $department->getEmloyee();
        $label = array();
        $data = array();

        while($row = $result->fetch_assoc()){
            
            $label[] = $row["name"];
            $data[] = $row["total"];
        }
        echo json_encode(["data"=>$data,"label"=>$label]);

?>
