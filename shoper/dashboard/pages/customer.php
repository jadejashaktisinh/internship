 <?php
    $conn = mysqli_connect("localhost", "root", "", "shoper");

    if (!$conn) {
        die("connection error");
    }

    $sql = "SELECT users.* , COUNT(products.product_id) as total from users LEFT JOIN  products ON users.user_id = products.user_id GROUP BY  users.user_id  ";


    $result = $conn->execute_query($sql); 


?>
 
 <div id="page-content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Customer</h1>

                        <div class="container py-5">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class='row cart-item mb-3'>

                                                <div class='col-md-8'>
                                                    <h5 class='card-title'>Name</h5>
                                                </div>

                                                <div class='col-md-4 text-end d-flex justify-content-between align-items-center'>
                                                    <p class='mb-0 fw-bold'>products</p>
                                                    <p class='mb-0 fw-bold'>role</p>
                                                    <p class='mb-0 fw-bold'>Delete</p>
                        
                                              </div>
                                            </div>
                                            <hr>

                                <?php 

                                    while($row = $result->fetch_assoc()){
                                            
                                            echo "<div class='row cart-item mb-3'>

                                                <div class='col-md-8'>
                                                    <h5 class='card-title'>$row[name]</h5>
                                                </div>

                                                <div class='col-md-4 text-end d-flex justify-content-between align-items-center'>
                                                    <p class='mb-0 fw-bold'>$row[total]</p>";
                                                echo ($row["role"] == "admin" || $row["role"] == "manager")? $row["role"] :  "<button class='btn btn-sm btn-outline-secondary' ' onclick=\"assignManagerPopUp('$row[user_id]','$row[name]','assign')\">
                                                        Assign manager 
                                                    </button>" ;
                                                echo "<button class='btn btn-sm btn-outline-danger' onclick=\"assignManagerPopUp('$row[user_id]','$row[name]','delete')\">
                                                        <i class='bi bi-trash'></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <hr>";
                                    }
                                
                                ?>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

       