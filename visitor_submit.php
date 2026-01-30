<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost"; 
$username = "root";  
$password = "";  
$database = "project";  

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate if all fields are received
    if (!isset($_POST["visitor_name"], $_POST["phone"], $_POST["relationship"], $_POST["student_name"], $_POST["class"], $_POST["checkin_time"], $_POST["checkout_time"])) {
        die("Missing form fields.");
    }

    // Get form data
    $visitor_name = trim($_POST["visitor_name"]);
    $phone = trim($_POST["phone"]);
    $relationship = trim($_POST["relationship"]);
    $student_name = trim($_POST["student_name"]);
    $class = trim($_POST["class"]);
    $checkin_time = $_POST["checkin_time"];
    $checkout_time = $_POST["checkout_time"];

    // Validate check-in and check-out time
    if (strtotime($checkin_time) >= strtotime($checkout_time)) {
        die("Check-out time must be after check-in time.");
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO visitors (visitor_name, phone, relationship, student_name, class, checkin_time, checkout_time) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $visitor_name, $phone, $relationship, $student_name, $class, $checkin_time, $checkout_time);

    if ($stmt->execute()) {
        header("Location: thankyou.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
