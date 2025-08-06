<?php


$id = $_GET["id"] ?? '';

$conn = mysqli_connect("localhost", "root", "", "shoper");

if (!$conn) {
    die("connection error");
}

if (!empty($id)) {
    $sql = "delete from products where product_id = ?";

    $st = $conn->prepare($sql);
    $st->bind_param("s", $id);

    if ($st->execute()) {
        echo json_encode(["status" => 1, "msg" => "product deleted"]);
        die();
    }
}
if ($_POST["items"]) {


    $item = json_decode($_POST['items']);

    $array = array();
    foreach ($item as $val) {
        $array[] = "'" . $conn->real_escape_string($val) . "'";
    }
    $item = implode(",", $array);

    $sql = "delete from products where product_id in ($item)";
  
    if ($conn->execute_query($sql)) {
        echo json_encode(["status" => 1, "msg" => "product deleted"]);
    }
}
?>