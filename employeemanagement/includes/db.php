<?php

class Database
{

    public  $db;


    function __construct()
    {
        $this->db = mysqli_connect("localhost","root","","employee_dashboard");

        if (!$this->db) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }
}

?>
