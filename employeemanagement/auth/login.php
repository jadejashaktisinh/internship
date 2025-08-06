<?php
session_start();


if(isset($_SESSION["user_id"])){
     header("Location:http://localhost:8000/employee/clock");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="../assets/js/auth.js" type="module"></script>

</head>
<body>


    <div class="w-100 d-flex justify-content-center align-items-center" style="height: 80vh;">
        <form method="post" class="w-75 d-flex flex-column align-items-center"  id="form">
            
            <h1 >Log in as <span id="heading">employee</span></h1>
            <div class="flex">
                <button id="manager" type="button" class="btn btn-secondary ">Manager</button>
                <button id="employee" type="button" class=" btn btn-secondary">Employee</button>
            </div>
            <div class="mb-3 w-75">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Email">
                <span class="error h5 text-danger" id="emailError"></span>
            </div>
            
            <div class="mb-3 w-75">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" class="mb-4">
                <span class="error h5 text-danger" id="passwordError"></span>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1"  >
                    <label class="form-check-label" for="defaultCheck1" >
                        show password
                    </label>
                </div>
            </div>
            <div class="mb-3 w-75">
            <a href="./signup.php">dont have account?</a>
            </div>
             <div class="mb-3 w-75">
                 <div class="form-check">
                    <input class="form-check-input " type="checkbox" value="" id="check-input">
                    <label class="form-check-label" for="check-input" >
                    remember me
                </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">login</button>
        </form>
    </div>

    <script>
        $(document).ready(function () {
                $("#manager").on("click",function(){
                        $("#heading").text("manager")
                        $("#email").attr("placeholder","username")
                        $("#email").prev("label").text("username")
                        $("#type").attr("value","manager")
                })
                $("#employee").on("click",function(){
                        $("#heading").text("employee")
                        $("#email").attr("placeholder","Email")
                        $("#email").prev("label").text("Email")
                        $("#type").attr("value","employee")
                })
        });
    </script>
</body>

</html>