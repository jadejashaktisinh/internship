<?php

$title = $_POST["title"];
$type = $_POST["type"];

$conn = mysqli_connect("localhost", "root", "", "shoper");


if (!$conn) {
    die("connection error");
}

if ($type == "category") {
    $sql = "INSERT INTO category(category_id,category_name) VALUES(?,?)";
    $catId = time() . uniqid("category");

    $st = $conn->prepare($sql);
    $st->bind_param("ss", $catId, $title);
    if ($st->execute()) {
          echo json_encode(["status"=>1,"msg"=>"category added"]);
    } else {
        die($st->error);
    }
} else {

    $categoyId =  $_POST["categoryid"];
    $sql = "INSERT INTO subcategory(subcategory_id,subcategory_name,category_id) VALUES(?,?,?)";
    $subCatId = time() . uniqid("sub_category");
    $st = $conn->prepare($sql);
    $st->bind_param("sss",$subCatId,$title,$categoyId);
     if ($st->execute()) {
          echo json_encode(["status"=>1,"msg"=>"category added"]);

    } else {
        die($st->error);
    }

}
