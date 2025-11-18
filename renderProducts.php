<?php
header("Content-Type:application/json");
header("Access-Control-Allow-Origin:*");
$connect = mysqli_connect("localhost", "root", "", "market");

$query = "SELECT * FROM urunler";

$result = mysqli_query($connect, $query);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data,1);

?>