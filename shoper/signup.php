<?php
session_start();

if(isset($_SESSION["user_id"])){
    header("Location:http://localhost:8000/products");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>

<script>
    function showPassword(e) {
        console.log(e.target.checked + "jk");
        document.getElementById("password").type = e.target.checked ? 'text' : 'password';

    }

    function handleSubmit(e) {

        e.preventDefault();

        const formInputs = document.getElementsByClassName("form-control");
        const erorrDisplay= document.getElementsByClassName("error");
        const erorrMsg = [
            "name shoud not contain special character",
            "enter valid email",
            "passord should be atleast six character long<br> password must contain  <br> one lowecase <br> one uppercase <br> one special character <br> one digit",
        ]
        let isError = false;
        let formData = new FormData();

        const regex = [
            /^[A-Za-z\s]{6,}/g,
             /^[a-z]{3,}[1-9]*@[a-z]{3,}\.[a-z]*/,
             /(?=.*[a-z]+)(?=.*[A-Z])(?=.*[\d])(?=.*[@!_-])[A-Za-z\d@!_-]{6,}/
        ]

        for (i = 0; i < formInputs.length; i++) {


            if (formInputs[i].value == '') {
                erorrDisplay[i].innerHTML = formInputs[i].name + ' is required';
                isError = true;
            } else {
                
                
                if(regex[i].test(formInputs[i].value)){
                     
                    formData.append(formInputs[i].name,formInputs[i].value)
                    erorrDisplay[i].innerHTML = '';
                }else{
                    erorrDisplay[i].innerHTML = erorrMsg[i];
                    isError = true;
                }
            }
            console.log(formData);
            
        };
           if(!isError){

            formData.append("remember",document.getElementById("check-input").checked);
            formData.append("type","signup");

            let xml =  new XMLHttpRequest();
            xml.onload = () =>{
               
                    let res = JSON.parse(xml.responseText);
                    console.log(res);
                    
                    if(!res.status){
                       document.getElementById(res.type).innerHTML = res.msg; 
                    }else{
                         window.location = "http://localhost:8000/products";
                    }
                
            }
            xml.open("post","./authentication.php");
            xml.send(formData);
        }


    }
</script>

<body>


    <div class="w-100 d-flex justify-content-center align-items-center" style="height: 80vh;">
        <form method="post" class="w-75 d-flex flex-column align-items-center" onsubmit="handleSubmit(event)">
            <h1>Sign up</h1>

            <div class="mb-3 w-75">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                <span class="error h5 text-danger" ></span>
            </div>
            <div class="mb-3 w-75">
                <label for="formGroupExampleInput" class="form-label">Email</label>
                <input type="text" class="form-control" id="formGroupExampleInput" name="email" placeholder="Email">
                <span class="error h5 text-danger" id="emailError"></span>
            </div>
            <div class="mb-3 w-75">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" class="mb-4">
                <span class="error h5 text-danger"></span>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" onchange="showPassword(event)">
                    <label class="form-check-label" for="defaultCheck1">
                        show password
                    </label>
                </div>
            </div>
            <div class="mb-3 w-75">
                <a href="/">already have account?</a>
            </div>
            <div class="mb-3 w-75">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="check-input">
                    <label class="form-check-label" for="check-input">
                        remember me
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">signup</button>
        </form>
    </div>
</body>

</html>