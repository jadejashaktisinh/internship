<?php

        include_once "../classes/Employee.php";
        session_start();
        $id = $_SESSION["user_id"] ?? $_COOKIE["user_id"];
        $employee = new Employee($id);

        $employee->leaveApply($_POST["date"],$_POST["reason"]);

?>