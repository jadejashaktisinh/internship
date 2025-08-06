<?php

    $catid = $_GET["id"];

    $con = mysqli_connect("localhost","root","","shoper");

    if(!$con){
        die("connetion error");
    }

    $sql = "SELECT * FROM subcategory where category_id = '$catid'";

    $result = $con->execute_query($sql);

    


    echo "<option>select subcategory</option>";
    while($row = $result->fetch_assoc()){
             echo "<option value='$row[subcategory_id]'>$row[subcategory_name]</option>";
    }





?>


