<?php
header("Content-Type: application/json");
require "db.php";

$res = $conn->query("SELECT * FROM students ORDER BY id DESC");
$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);



