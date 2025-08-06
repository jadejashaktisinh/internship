<?php

session_start();
$uid = $_SESSION["user_id"];
$product_id = $_POST["id"];
$name = $_POST['updatename'];
$description = $_POST['updatedescription'];
$price = $_POST['updateprice'];
$stock = $_POST['updatestock'];
$category = $_POST['updatecategory'];
$subcategory =  $_POST['updatesubcategory'] ?? '';
$status = "active";
$color = $_POST['updatecolor'] ?? '';
$weight = $_POST['updateweight'] ?? '';
$fabric = $_POST['updatefabric'] ?? '';



$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}




$sql = "SELECT * FROM products,product_meta where products.product_id = '$product_id'";
$result = $conn->execute_query($sql);
$row = $result->fetch_assoc();


$old_thumbnail = $row["thumbnail_image"];
$old_other_img = unserialize($row["details"])[3];

if (isset($_FILES["updatethumbnail"])) {
    $ufilename = time() . uniqid("thumbnail") . "." . pathinfo($_FILES["updatethumbnail"]["name"], PATHINFO_EXTENSION);

    move_uploaded_file($_FILES["updatethumbnail"]["tmp_name"], dirname(dirname(__DIR__)) . '/upload' . "/$ufilename");
    $old_thumbnail = $ufilename;
}
if(isset($_FILES["updateother-image"])){
        $files = $_FILES["updateother-image"];
            $ufiles = array();
            for ($i = 0; $i < count($files["name"]); $i++) {

                $ufile = time() . uniqid("meta_img") . "." . pathinfo($files["name"][$i], PATHINFO_EXTENSION);

                move_uploaded_file($files["tmp_name"][$i], dirname(dirname(__DIR__)) . '/upload' . "/$ufile");
                $ufiles[] = $ufile;
            }
            $old_other_img = $ufiles;
       
}

$getuser = "SELECT * From users where user_id = '$uid'";
$uname = $conn->execute_query($getuser)->fetch_assoc()["name"];


date_default_timezone_set("Asia/kolkata");
$history = "product was updated by $uname at ".date("d-M-Y h:i:sa");
$sql = "UPDATE products SET 
        product_name = ?,
        product_description=?,
        price=?,
        stock=?,
        category_id=?,
        subcategory_id=?,
        history=?,
        thumbnail_image=? WHERE product_id = ?";

$st = $conn->prepare($sql);

$st->bind_param("ssiisssss",$name,$description,$price,$stock,$category,$subcategory,$history,$old_thumbnail,$product_id);

if($st->execute()){
  
       $details = serialize([$color, $weight, $fabric, $old_other_img]);

        $sql = "UPDATE product_meta SET details = ? where product_id = ?";
        $st = $conn->prepare($sql);
        $st->bind_param("ss", $details, $product_id);
        if ($st->execute()) {
            echo json_encode(["status"=>1,"msg"=>"product updated"]);
        } else {
            echo $st->error;
            die($st->error);
        }
   
}

?>
