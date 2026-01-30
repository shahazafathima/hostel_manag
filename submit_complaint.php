<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$student_id = $_POST['student_id'];
$category = $_POST['category'];
$subcategory = $_POST['subcategory'];
$description = $_POST['description'];

// Insert complaint into database
$sql = "INSERT INTO complaints (student_id, category, subcategory, description) 
        VALUES ('$student_id', '$category', '$subcategory', '$description')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Complaint submitted successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
}

$conn->close();
?>
