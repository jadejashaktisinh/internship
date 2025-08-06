<?php

     include_once "../classes/Admin.php";
        $id = $_GET["id"] ?? 0;
        $type = $_GET["type"] ?? 0;


        $admin = new Admin($id);

        $admin->getAttendance($type);

?>