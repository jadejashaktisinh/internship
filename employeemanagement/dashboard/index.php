<?php

session_start();
$user_id = $_COOKIE["user_id"] ?? $_SESSION["user_id"] ?? " ";
$role = $_COOKIE["role"] ?? $_SESSION["role"] ?? " ";

if(empty($user_id)){

            header("Location: http://localhost:8000/auth/login.php/");
            die();
       
}
 if ($role != "Admin" && $role != "HR") {
        
                 header("Location: http://localhost:8000/auth/login.php");
                 die();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="../assets/js/auth.js" type="module"></script>
    <style>
        .chart-card {
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      border-radius: 1rem;
      padding: 1rem;
      background: #fff;
    }

    .chart-container {
      max-width: 600px;
      margin: auto;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-sm navbar-light bg-light ">
        <div class="container-fluid flex justify-content-between">
            <a class="navbar-brand" href="javascript:void(0)">Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
             <div class="collapse navbar-collapse" id="mynavbar">
                 <ul class="navbar-nav me-auto d-flex ">
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/home" data-target="home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard/employees" data-target="employees">Employee</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="/dashboard/leave" data-target="leave">Leave</a>
                    </li>
                   

                </ul>
            </div>
            <div>

               <?php echo $role == "Admin" ?   "<button type='button' class='btn btn-secondary' id='add-employe'>Add Employee</button>" : ""?>
                <button type="button" class="btn btn-danger" id="logout-btn">Logout</button>
            </div>
        </div>
    </nav>

    <div class="conatiner">
        <?php require "./home.php"?>
    </div>

    <script src="../assets/js/employeecrud.js" type="module"></script>
    <script src="../assets/js/employeAnalytics.js" type="module"></script>
    
    <script type="module">
        import foo from "../assets/js/employeecrud.js";
        import Analytoics from "../assets/js/employeAnalytics.js";
        import loadLeave from "../assets/js/leave.js";
        $(document).ready(function() {

            $("#leave").DataTable();
            $(".nav-link").on("click",function(e){
                e.preventDefault();
                let target = $(this).data("target");
                window.history.pushState({}, target, `/dashboard/${target}`);
                let url =  `./${target}.php` ;
                $.get(url,function(res){
                        $(".conatiner").html(res);
                        target == "home" &&  Analytoics();
                        target == "employees" &&  foo();
                        target == "leave" &&  loadLeave();
                        
                       
                })

            })
          

           
        });
    </script>
    
</body>

</html>