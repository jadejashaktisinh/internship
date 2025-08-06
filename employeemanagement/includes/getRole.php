<?php

        session_start();

        echo $_SESSION["role"] ?? $_COOKIE["role"];
?>