<?php 

    session_start();

    setcookie("user_id","",time() - 3600,"/");
    setcookie("role","",time() - 3600,"/");

    session_unset();
    session_destroy();

    header("Location:http://localhost:8000/auth/login.php");
    die();
?>