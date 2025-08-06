<?php

    include_once "../classes/Admin.php";

    $id =  $_POST["id"];
    $type = $_POST["type"];
    $amount = $_POST["amount"];
    $date = date("Y-m-d");
    
    $admin = new Admin();

    $admin->paySalary($id,$amount,$date,$type);

?>