<?php

        include_once "../classes/Designation.php";

        $desg = new Designation();
        $result = $desg->getEmloyee();
        $label = array();
        $data = array();

        while($row = $result->fetch_assoc()){
            $label[] = $row["title"];
            $data[] = $row["total"];
        }
        echo json_encode(["data"=>$data,"label"=>$label]);

?>
