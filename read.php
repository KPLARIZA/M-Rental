<?php
header('Content-Type: application/json');
include_once 'db.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM student";
$stmt = $db->prepare($query);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($students) {
    echo json_encode($students);
} else {
    echo json_encode(array("message" => "No students found"));
}

$db = null;
?>