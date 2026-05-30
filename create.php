<?php
header('Content-Type: application/json');
include_once 'db.php';

$database = new Database();
$db = $database->getConnection();

// Fetch input
$data = json_decode(file_get_contents("php://input"), true);

// Check if data is received
if ($data) {
    $firstname = $data['firstname'] ?? null;
    $lastname = $data['lastname'] ?? null;
    $email = $data['email'] ?? null;
    $birthday = $data['birthday'] ?? null;

    $query = "INSERT INTO student (firstname, lastname, email, birthday)
              VALUES (:firstname, :lastname, :email, :birthday)";

    $stmt = $db->prepare($query);

    $stmt->bindParam(':firstname', $firstname);
    $stmt->bindParam(':lastname', $lastname); // corrected here
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':birthday', $birthday);

    if ($stmt->execute()) {
        echo json_encode(array("message" => "Student created successfully"));
    } else {
        echo json_encode(array("message" => "Failed to create student"));
    }

} else {
    echo json_encode(["message" => "No data received"]);
}
?>