<?php
header("Content-Type: application/json");
require "db.php";

$name = $_POST['name'] ?? '';
$course = $_POST['course'] ?? '';
$year_level = $_POST['year_level'] ?? '';
$semester = $_POST['semester'] ?? '';
$prelim = $_POST['prelim'] ?? null;
$midterm = $_POST['midterm'] ?? null;
$final = $_POST['final'] ?? null;
$tuition_amount = $_POST['tuition_amount'] ?? '';
$tuition_status = $_POST['tuition_status'] ?? '';
$due_date = $_POST['due_date'] ?? '';

if ($name === '' || $course === '' || $year_level === '') {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$sql = "INSERT INTO students 
(name, course, year_level, semester, prelim, midterm, final, tuition_amount, tuition_status, due_date)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param(
    "ssssdddsss",
    $name,
    $course,
    $year_level,
    $semester,
    $prelim,
    $midterm,
    $final,
    $tuition_amount,
    $tuition_status,
    $due_date
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "id" => $conn->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $stmt->error
    ]);
}





