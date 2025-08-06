<?php

session_start();
$uid = $_SESSION["user_id"];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$category = $_POST['category'];
$subcategory =  $_POST['subcategory'] ?? '';
$status = "active";
$color = $_POST['color'] ?? '';
$weight = $_POST['weight'] ?? '';
$fabric = $_POST['fabric'] ?? '';



$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}



$sql = "INSERT INTO products(product_id,product_name,product_description,price,stock,product_meta_id,user_id,thumbnail_image,product_status,category_id,subcategory_id,history) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)";

$uniqueProdId = time() . uniqid("prod");
$uniqueProdMetaId = time() . uniqid("prod_meta");
$ufilename = time() . uniqid("thumbnail") . "." . pathinfo($_FILES["thumbnail"]["name"], PATHINFO_EXTENSION);
$getuser = "SELECT * From users where user_id = '$uid'";
$uname = $conn->execute_query($getuser)->fetch_assoc()["name"];


date_default_timezone_set("Asia/kolkata");
$history = "product was created by $uname at " . date("d-M-Y h:i:sa");
move_uploaded_file($_FILES["thumbnail"]["tmp_name"], dirname(dirname(__DIR__)) . '/upload' . "/$ufilename");
$st = $conn->prepare($sql);
$st->bind_param("sssiisssssss", $uniqueProdId, $name, $description, $price, $stock, $uniqueProdMetaId, $uid, $ufilename, $status, $category,$subcategory,$history);

if ($st->execute()) {


    $files = $_FILES["other-image"] ?? '';
    $ufiles = array();
    if (!empty($files)) {
        for ($i = 0; $i < count($files["name"]); $i++) {

            $ufile = time() . uniqid("meta_img") . "." . pathinfo($files["name"][$i], PATHINFO_EXTENSION);

            move_uploaded_file($files["tmp_name"][$i], dirname(dirname(__DIR__)) . '/upload' . "/$ufile");
            $ufiles[] = $ufile;
        }
    }




    $details = serialize([$color, $weight, $fabric, $ufiles]);

    $sql = "INSERT INTO product_meta(product_meta_id,details,product_id) VALUES(?,?,?)";
    $st = $conn->prepare($sql);
    $st->bind_param("sss", $uniqueProdMetaId, $details, $uniqueProdId);
    if ($st->execute()) {
        echo json_encode(["status" => 1, "msg" => "product added"]);
    } else {
        echo $st->error;
        die($st->error);
    }
} else {
    echo $st->error;
    die($st->error);
}
