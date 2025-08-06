<?php

$conn = mysqli_connect("localhost", "root", "", "shoper");
$sql = "SELECT * FROM products";

$result = $conn->execute_query($sql);
$filename = "../../exports/export_" . time() . ".csv";

$file = fopen($filename, "w");


$headers = array_keys($result->fetch_assoc());
fputcsv($file, $headers, ",", '"', "\\");

$result->data_seek(0);


while ($row = $result->fetch_assoc()) {
fputcsv($file, $row, ",", '"', "\\");
}

echo "done";

?>
