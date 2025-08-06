<?php

        include_once "../classes/Admin.php";
        $id = $_POST["id"];
        $type = $_POST["type"];

        $admin = new Admin();
        $result = $admin->handleLevae($id,$type);

        echo json_encode($result);
        


?>