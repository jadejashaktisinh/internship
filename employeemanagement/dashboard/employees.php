<?php

        include_once "../classes/Department.php";
        include_once "../classes/Designation.php";
  
        $department = new Department();
        $designation = new Designation();
        $departments = $department->getDepartments();
        $designations = $designation->getDesignation();
        
?>


<div>
    <div id="selection">
        <label for="">select department</label>
         <select name="department" id="deparment-select">
        <option value="">All</option>
            <?php
                    
                    foreach($departments as $d){
                        echo "<option value='$d[id]'>$d[name]</option>";

                    }
            ?>
    </select>
    <label for="">select designation</label>
         <select name="designation" id="designation-select">
        <option value="">All</option>
            <?php
                    foreach($designations as $d){
                        echo "<option value='$d[id]'>$d[title]</option>";

                    }
            ?>
    </select>
    </div>
    <table id="myTable" class="display responsive nowrap" style="width:100%">
       
        <thead>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>email</th>
                <th>department</th>
                <th>designation</th>
                <th>salary</th>  
            </tr>
        </thead>
      
    </table>
<div>