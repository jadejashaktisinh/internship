<?php
session_start();


if(!isset($_SESSION["user_id"])){
    header("Location:http://localhost:8000/login.php");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>prodcuts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</head>

<body>

    <nav class="navbar navbar-expand-sm navbar-light bg-light ">
        <div class="container-fluid">
            <a class="navbar-brand" href="javascript:void(0)">Shoper</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mynavbar">
                <ul class="navbar-nav me-auto d-flex ">
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)">Produts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)">Category</a>
                    </li>
                    <?php
                    
                        if($_SESSION["role"] == "admin" || $_SESSION["role"] == "manager"){
                            echo "<li class='nav-item'>
                        <a class='nav-link' href='/dashboard/dashboard.php'>dashboard</a>
                    </li>";
                        }
                    ?>

                    <li>
                        <form class="d-flex" style="margin-left: 1rem;">
                            <input class="form-control ml-2" type="text" id="search" placeholder="Search" style="width: 25rem;" onkeyup="handleFilter(event)">
                        </form>
                    </li>
                </ul>
                <button type="button" class="btn btn-danger" onclick="handeLogout()">Logout</button>
            </div>
        </div>
    </nav>

    <main class="m-5">

        <div class="d-flex gap-3">
            <select class="form-select w-25" id="range" aria-label="Default select example" onchange="handleFilter(event)">
                <option selected value=" (SELECT MIN(price) FROM products) AND 
        (SELECT MAX(price) FROM products)">price filter</option>
                <option value="0 AND 200">below 200</option>
                <option value="200 AND 500">200-500</option>
                <option value="500 AND 1000">500-1000</option>
                <option value="1000 AND 2000">1000-2000</option>
                <option value="2000 AND 5000">2000-5000</option>
                <option value="5000 AND (SELECT MAX(price) FROM products)">above 5000</option>
            </select>
            <select class="form-select w-25" id="order" aria-label="Default select example" onchange="handleFilter(event,'order')">
                <option selected value="ASC">sort</option>
                <option value="ASC">a-z</option>
                <option value="DESC">z-a</option>
            </select>
           <div>
            <label for="">pagesize</label>
             <input type="number" name="number" id="limit" min="1" value="10" onchange="handleFilter(event)">
           </div>

        </div>
        <div id="container">

            <?php require "./productlist.php" ?>
        </div>
        
    </main>



    <script>

        let offest = 0;
        let limit = document.getElementById("limit").value;
        
        function handleFilter(e) {

           

            let range = document.getElementById("range").value;
            let order = document.getElementById("order").value;
            let search = document.getElementById("search").value;
            limit = document.getElementById("limit").value;

            let xml = new XMLHttpRequest();
            xml.onload = () => {
                document.getElementById("container").innerHTML = xml.responseText;
                offest = 0;
            }


            xml.open("GET", `/products/productlist.php/?range=${range}&&filter=${order}&&search=${search}&&limit=${limit}&&offset=${offest}`);

            xml.send();
        }

        function handlePagination(e){

                let li = document.getElementsByClassName("page-item ");
                
                for (let i = 0; i < li.length; i++) {
                    li[i].classList.remove("active");
                    
                }
                e.target.parentElement.classList.add("active");
                offest = limit * (e.target.textContent - 1);
                handleFilter();

        }
        function handeLogout(){

            let xml = new XMLHttpRequest();
            xml.onload = () => {
                let res = JSON.parse(xml.responseText);
                if(res.status){
                    window.location.href = "http://localhost:8000/login.php"
                }
            }
            xml.open("GET","/products/logout.php");
            xml.send();
        }
    </script>

</body>

</html>