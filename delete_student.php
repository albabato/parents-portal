<?php
header('Content-Type: application/json');
require 'db.php';

$id = $_POST['id'] ?? '';
if (!$id) { echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$ok = $stmt->execute();

if ($ok) echo json_encode(['success'=>true,'deleted'=>$stmt->affected_rows]);
else echo json_encode(['success'=>false,'message'=>'DB error']);
