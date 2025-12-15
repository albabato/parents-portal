<?php
header("Content-Type: application/json");
include "db.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $res = $conn->query("SELECT * FROM students");
    $rows = [];
    while ($row = $res->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows);
}

if ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data["name"];
    $semester = $data["semester"];
    $prelim = $data["prelim"];
    $midterm = $data["midterm"];
    $final = $data["final"];
    $tuition_amount = $data["tuition_amount"];
    $tuition_status = $data["tuition_status"];
    $due_date = $data["due_date"];

    $conn->query("INSERT INTO students (name, semester, prelim, midterm, final, tuition_amount, tuition_status, due_date)
    VALUES ('$name','$semester','$prelim','$midterm','$final','$tuition_amount','$tuition_status','$due_date')");

    echo json_encode(["success" => true]);
}

if ($method === "PUT") {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data["id"];

    $conn->query("UPDATE students SET
        name='{$data['name']}',
        semester='{$data['semester']}',
        prelim='{$data['prelim']}',
        midterm='{$data['midterm']}',
        final='{$data['final']}',
        tuition_amount='{$data['tuition_amount']}',
        tuition_status='{$data['tuition_status']}',
        due_date='{$data['due_date']}'
    WHERE id=$id");

    echo json_encode(["success" => true]);
}

if ($method === "DELETE") {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE["id"];

    $conn->query("DELETE FROM students WHERE id=$id");

    echo json_encode(["success" => true]);
}
?>
