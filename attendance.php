<?php
$servername = "localhost";  // Change to your server's name if needed
$username = "root";         // Database username
$password = "";             // Database password (leave empty if using XAMPP)
$dbname = "project";   // Change to your actual database name

// Create a connection to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if data is received
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fingerprint_id = $_POST['fingerprint_id'];

    if (!empty($fingerprint_id)) {
        // Insert fingerprint ID into database
        $sql = "INSERT INTO attendance (fingerprint_id) VALUES ('$fingerprint_id')";

        if ($conn->query($sql) === TRUE) {
            echo "Attendance recorded successfully";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "No fingerprint ID received";
    }
} else {
    echo "Invalid request";
}

$conn->close();
?>