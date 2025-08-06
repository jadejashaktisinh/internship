<?php
    session_start();

    setcookie("user_id"," ",time() - 86400,"/");
     $_SESSION["user_id"] = "";
     $_SESSION["role"] = "";


     session_unset();

     echo json_encode(["status"=>1]);
?>