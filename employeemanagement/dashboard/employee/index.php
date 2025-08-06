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
    <title>Employee Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.css" />

    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>

</head>

<body class="bg-light">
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
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title mb-4">Employee Details</h3>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p id="name"><strong>Name:</strong> <span class="data" data-name="name"></span></p>
                        <p><strong>Email:</strong> <span class="data" data-name="email"></span></p>
                        <!-- <p><strong>Address:</strong> <span class="data" data-name="address"></span></p> -->
                    </div>
                    <div class="col-md-6">
                        <p><strong>Gender:</strong> <span class="data" data-name="gender"></span></p>
                        <p><strong>Department:</strong> <span class="data" data-name="department_name"></span></p>
                        <p><strong>Designation:</strong> <span class="data" data-name="title"></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Attendance Overview</h5>
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class=" mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Attendance History</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-striped" id="attendance">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>status</th>
                                        <th>clock in</th>
                                        <th>clock out</th>
                                        <th>hours</th>
                                        <th>reason</th>
                                    </tr>
                                </thead>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php require "./salary.php" ?>
    </div>

    <script src="/assets/js/employeeAttandance.js"></script>

    

</body>

</html>