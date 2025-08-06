<?php

    session_start();
    include_once "../classes/Employee.php";

    $id = $_SESSION["user_id"] ?? $_COOKIE["user_id"];
    $type = $_GET["type"] ?? "";
    $employee = new Employee();

    $result = $employee->getLeave($type,$id);

    $data = array();
    while($row = $result->fetch_assoc()){
        $data[] =$row;
    }
    echo json_encode(["data"=>$data]);

?>