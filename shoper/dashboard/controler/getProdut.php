<?php

$id = $_GET["id"];


$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}

$sql = "SELECT *  FROM products LEFT JOIN product_meta ON products.product_meta_id = product_meta.product_meta_id  where products.product_id = '$id'";

$result = $conn->execute_query($sql)->fetch_assoc();

$details = unserialize($result["details"]);


$data = [
    "product-id"=> $result["product_id"],
    "name"=>$result["product_name"],
    "description" => $result["product_description"] ,
    "price"=> $result["price"],
    "stock"=> $result["stock"],
    "category"=> $result["category_id"],
    "subcategory"=> $result["subcategory_id"],
    "thumbnail"=> $result["thumbnail_image"],
    "color"=>$details[0],
    "weight"=>$details[1],
    "fabric"=>$details[2],
    "other-image"=>$details[3],

];
echo json_encode($data);




?>