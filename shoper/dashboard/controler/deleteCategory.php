<?php

$id = $_GET['id'] ?? '';
$type = $_GET['type'] ?? '';

$conn = mysqli_connect("localhost", "root", "", "shoper");



if (!$conn) {
    die("connetion error");
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if ($type == "category") {

        $sql = "DELETE FROM category where category_id = ?";
        $sql2 = "DELETE FROM subcategory where category_id = ?";
        $st =  $conn->prepare($sql);
        $st2 =  $conn->prepare($sql2);
        $st->bind_param("s", $id);
        $st2->bind_param("s", $id);

        if ($st->execute() && $st2->execute()) {
            echo json_encode(["status" => 1, "msg" => "category deleted"]);
        }
    } else {
        $sql = "DELETE FROM subcategory where subcategory_id = ?";
        $st =  $conn->prepare($sql);
        $st->bind_param("s", $id);

        if ($st->execute()) {
            echo json_encode(["status" => 1, "msg" => "category deleted"]);
        }
    }
} else {

    $item = json_decode($_POST['items']);

    $array = array();
    foreach ($item as $val) {
        $array[] = "'" . $conn->real_escape_string($val) . "'";
    }
    $item = implode(",", $array);


    $sql = "delete from category where category_id in ($item)";
    $sql2 = "delete from subcategory where category_id in ($item)";
   
    if ($conn->execute_query($sql) && $conn->execute_query($sql2)) {
        echo json_encode(["status" => 1, "msg" => "category deleted"]);
    }
}

?>