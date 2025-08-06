<?php

        include_once "../classes/Employee.php";

        $employee = new employee();
        $result = $employee->getGender();
        $label = array();
        $data = array();

        while($row = $result->fetch_assoc()){
            
            $label[] = $row["gender"];
            $data[] = $row["total"];
        }
        echo json_encode(["data"=>$data,"label"=>$label]);

?>
