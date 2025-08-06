<?php

session_start();

$conn = mysqli_connect("localhost","root","","shoper");
if($conn->error){
    die("something went wrong");
}
$cipher = "aes-128-cbc";
$pass = "somepass";
$iv = "someivforthe16bt";
$sql = "SELECT user_id,email,password,role from users where email = ?";
$st = $conn->prepare($sql);
$st->bind_param("s",$_POST["email"]);

$st->execute();
$result = $st->get_result();


if($_POST["type"] == "login"){


        if($result->num_rows == 0){
                echo json_encode(["status"=>false,"msg"=>'email does not exist',"type"=>'emailError']);
                die();
            }else{
                
                $row = $result->fetch_assoc();
                if($_POST["password"] ==  openssl_decrypt($row["password"],$cipher,$pass,0,$iv)){
                    $_SESSION["user_id"] = $row["user_id"];
                    $_SESSION["role"] = $row["role"];
                    if($_POST["remember"] == "true"){
                           
                            setcookie("user_id",$row["user_id"],time() + 86400,"/");
                    }
                    echo json_encode(["status"=>true,"msg"=>'logiin']);
                }else{
                echo json_encode(["status"=>false,"msg"=>'password is wrong',"type"=>'passwordError']);
                die();
            }
        }


}else{

    
        if($result->num_rows > 0){
                
                echo json_encode(["status"=>false,"msg"=>'email already exist',"type"=>'emailError']);
                die();
        }else{
            
            $uniqueid = time().uniqid("user");
            $role = "user";
            $encryptedPassword = openssl_encrypt($_POST["password"],$cipher,$pass,0,$iv);

            $sql = "INSERT INTO users(user_id,name,email,password,role) VALUES(?,?,?,?,?)";
            $st = $conn->prepare($sql);
            $st->bind_param("sssss",$uniqueid,$_POST["name"],$_POST["email"],$encryptedPassword,$role);
          
            $inserted =  $st->execute();

            if($inserted){
                    $_SESSION["user_id"] = $uniqueid;
                    $_SESSION["role"] = "user";
                    if($_POST["remember"] == "true"){
                            setcookie("user_id",$uniqueid,time() + 86400,"/");
                    }
                    echo json_encode(["status"=>true,"msg"=>'singup']);
                    
            }else{
                
                echo json_encode(["status"=>false,"msg"=>'something went wrong',"type"=>'emailError']);
               
            }
        }
    
}

?>