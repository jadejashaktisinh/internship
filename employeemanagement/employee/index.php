<?php

session_start();
$user_id = $_COOKIE["user_id"] ?? $_SESSION["user_id"] ?? "";
$role = $_COOKIE["role"] ?? $_SESSION["role"] ?? "";

if(empty($user_id)){

            header("Location: http://localhost:8000/auth/login.php");
            die();
       
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Clock In/Out</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="/assets/js/auth.js" type="module"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            color: #fff;
            width: 240px;
            padding: 20px;
        }

        .sidebar a {
            color: #adb5bd;
            display: block;
            margin: 15px 0;
            text-decoration: none;
        }

        .sidebar a:hover {
            color: #fff;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px 20px;
        }

        #clock {
            font-family: monospace;
            font-size: 1.5rem;
        }

        .status {
            font-size: 1.2rem;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4 class="mb-4">Home</h4>
        <a href="/employee/clock" data-target="clock">Clock In/Out</a>
        <a href="/employee/leave" data-target="leaveApplication">Leave</a>
        <a href="/employee/myleave" data-target="myleave">My Leave</a>
        <a href="/employee/salary" data-target="salary">salary</a>
        <button type="button" class="btn btn-danger" id="logout-btn">Logout</button>
    </div>

    <div class="container">
        <?php require_once "../employee/clock.php" ?>
    </div>

    <script src="../assets/js/handleClock.js" type="module"> </script>
    <script type="module">
        import handleClock from "../assets/js/handleClock.js";
        $(document).ready(function() {
            $("a").on("click", function(e) {
                e.preventDefault()
                window.history.pushState({}, $(this).data("target"), `/employee/${$(this).data("target")}`);
                console.log($(this).data("target"));
                let target = $(this).data("target");
                let url = `../employee/${target}.php`;

                $.get(url, function(data) {
                    $(".container").html(data);
                    target == "clock" && handleClock();
                    target == "myleave" && loadTable(); 
                    target == "salary" &&  getSalary();; 
                    

                    $("#date").datepicker({
                        dateFormat: "yy-mm-dd",
                        minDate: 0
                    });
                })
            })

            function loadTable() {
                $("#myleave").DataTable({
                    searching: false,
                    paging: false,
                    info: false,
                    ajax: "../includes/getLeave.php/?type=all",
                    columns: [{
                            data: "id"
                        },
                        {
                            data: "name"
                        },
                        {
                            data: "date"
                        },
                        {
                            data: "reason"
                        },
                        {
                            data: "leave_status"
                        },
                    ],
                })
            }

            function loadChart(totals) {
                
                const ctx = document.getElementById("salaryChart").getContext("2d");

                const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Now", "Dec"];

                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Total Salary Paid (₹)',
                            data: totals,
                            fill: false,
                            borderColor: 'rgb(75, 192, 192)',
                            tension: 0.3,
                            pointBackgroundColor: '#0d6efd'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return "₹" + value;
                                    }
                                }
                            }
                        }
                    }
                });

            }


            function getSalary() {

                $.ajax({
                    method: "GET",
                    url: "../../includes/getEmploye.php",
                    success: function(res) {


                        let salaryData = JSON.parse(res).salary_data;
                        console.log(salaryData);
                        
                        


                        let totals = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
                        
                        for (const month in salaryData) {
                            const [m, y] = month.split('/');
                            const monthIndex = parseInt(m) - 1; 

                            const types = salaryData[month];
                            const monthly = parseFloat(types.Monthly?.total || 0);
                            const bonus = parseFloat(types.Bonus?.total || 0);
                            const adjustment = parseFloat(types.Adjustment?.total || 0);
                            const total = monthly + bonus - adjustment;

                            totals[monthIndex] = parseFloat(total.toFixed(2)); 
                        }
                        console.log(totals);

                        loadChart(totals)
                        $("#salary").text(JSON.parse(res).data[0].salary)

                    }
                });
            }
        });
    </script>
</body>

</html>