<?php
include 'db_connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST['year'];
    $month = $_POST['month'];
    $student_id = $_POST['student_id'];

    if (!isset($_FILES['receiptFile'])) {
        die(json_encode(["status" => "error", "message" => "File not received."]));
    }

    $file = $_FILES['receiptFile'];

    if ($file['error'] != 0) {
        die(json_encode(["status" => "error", "message" => "File upload error: " . $file['error']]));
    }

    $fileName = time() . "_" . basename($file['name']);
    $uploadDir = "uploads/";
    $filePath = $uploadDir . $fileName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($file["tmp_name"], $filePath)) {
        $stmt = $conn->prepare("INSERT INTO fee_receipts (student_id, year, month, receipt_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student_id, $year, $month, $filePath);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Receipt uploaded successfully!", "filePath" => $filePath]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "File move failed."]);
    }

    $conn->close();
}
?>
 