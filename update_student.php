<?php
header("Content-Type: application/json");
require "db.php";

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["success"=>false,"message"=>"Missing ID"]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE students SET
    name=?, course=?, year_level=?, semester=?,
    prelim=?, midterm=?, final=?,
    tuition_amount=?, tuition_status=?, due_date=?
    WHERE id=?
");

$stmt->bind_param(
    "ssssddisssi",
    $_POST['name'],
    $_POST['course'],
    $_POST['year_level'],
    $_POST['semester'],
    $_POST['prelim'],
    $_POST['midterm'],
    $_POST['final'],
    $_POST['tuition_amount'],
    $_POST['tuition_status'],
    $_POST['due_date'],
    $id
);

if ($stmt->execute()) {
    echo json_encode(["success"=>true]);
} else {
    echo json_encode(["success"=>false,"message"=>$stmt->error]);
}







