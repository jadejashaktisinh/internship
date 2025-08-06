<?php

    include_once "../classes/Admin.php";
    echo $_GET["id"];

    $admin = new Admin($_GET["id"]);

    $admin->deleteEmployee();
?>