<?php
session_start();
require "db_connection.php"; // Include your database connection

// Check if student session exists
if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION['student'];
$student_id = $student['student_id']; // Get student ID from session

// Check if request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['selectedDays']) || empty($_POST['selectedDays'])) {
        echo json_encode(["success" => false, "message" => "No data received"]);
        exit();
    }

    // Decode JSON data from POST request
    $selected_days = $_POST['selectedDays'];
    $selected_days_array = json_decode($selected_days, true);

    if (!is_array($selected_days_array)) {
        echo json_encode(["success" => false, "message" => "Invalid data format"]);
        exit();
    }

    // Count total mess cut days
    $total_cut_days = count($selected_days_array);

    // Connect to database
    $conn = mysqli_connect("localhost", "root", "", "project");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Check if student already has a record in mess_selection
    $check_sql = "SELECT * FROM mess_selection WHERE student_id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("i", $student_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        // Update existing record
        $update_sql = "UPDATE mess_selection SET selected_days = ?, total_cut_days = ? WHERE student_id = ?";
        $stmt_update = $conn->prepare($update_sql);
        $selected_days_json = json_encode($selected_days_array);
        $stmt_update->bind_param("sii", $selected_days_json, $total_cut_days, $student_id);

        if ($stmt_update->execute()) {
            $stmt_update->close();
            $conn->close();
            header("Location: mess_summary.php?success=1"); // Redirect to summary page
            exit();
        } else {
            echo json_encode(["success" => false, "message" => "Error updating record: " . $stmt_update->error]);
        }
    } else {
        // Insert new record
        $insert_sql = "INSERT INTO mess_selection (student_id, selected_days, total_cut_days) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($insert_sql);
        $selected_days_json = json_encode($selected_days_array);
        $stmt_insert->bind_param("isi", $student_id, $selected_days_json, $total_cut_days);

        if ($stmt_insert->execute()) {
            $stmt_insert->close();
            $conn->close();
            header("Location: mess_summary.php?success=1"); // Redirect to summary page
            exit();
        } else {
            echo json_encode(["success" => false, "message" => "Error inserting record: " . $stmt_insert->error]);
        }
    }
}
?>
