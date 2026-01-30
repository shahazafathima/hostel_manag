<?php
header("Content-Type: application/json");
require "db_connection.php";

$response = ["success" => false, "message" => "An error occurred."];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $students = $_POST['inputdata'];

    // Check if email already exists
    $emailCheckQuery = "SELECT student_id FROM students WHERE email = ?";
    $emailCheckStmt = $conn->prepare($emailCheckQuery);
    $emailCheckStmt->bind_param("s", $students["email"]);
    $emailCheckStmt->execute();
    $emailCheckStmt->store_result();

    if ($emailCheckStmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Email already registered."]);
        exit;
    }
    $emailCheckStmt->close();

    // Insert student details
    $query = "INSERT INTO students (full_name, email, phone, dob, department, guardian_name, guardian_phone, guardian_relationship) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssssss", 
        $students["full_name"], $students["email"], $students["phone"], $students["dob"],
        $students["department"], $students["guardian_name"], $students["guardian_phone"],
        $students["guardian_relationship"]
    );

    if (!$stmt->execute()) {
        echo json_encode(["success" => false, "message" => "Error inserting student: " . $stmt->error]);
        exit;
    }

    $studentID = $stmt->insert_id; 
    $stmt->close();

    // Find a room with available space
    $roomQuery = "SELECT room_number FROM rooms WHERE current_occupants < capacity ORDER BY room_number ASC LIMIT 1";
    $roomResult = $conn->query($roomQuery);

    if ($roomResult->num_rows > 0) {
        $room = $roomResult->fetch_assoc();
        $roomNumber = $room['room_number'];

        // Assign the student to the room
        $assignQuery = "INSERT INTO room_assignments (student_id, room_number) VALUES (?, ?)";
        $assignStmt = $conn->prepare($assignQuery);
        $assignStmt->bind_param("is", $studentID, $roomNumber);

        if (!$assignStmt->execute()) {
            echo json_encode(["success" => false, "message" => "Error assigning room: " . $assignStmt->error]);
            exit;
        }

        $assignStmt->close();

        // Update room occupancy
        $updateRoomQuery = "UPDATE rooms SET current_occupants = current_occupants + 1 WHERE room_number = ?";
        $updateRoomStmt = $conn->prepare($updateRoomQuery);
        $updateRoomStmt->bind_param("s", $roomNumber);

        if (!$updateRoomStmt->execute()) {
            echo json_encode(["success" => false, "message" => "Error updating room occupancy: " . $updateRoomStmt->error]);
            exit;
        }

        $updateRoomStmt->close();

        // Send success response
        echo json_encode(["success" => true, "studentID" => $studentID, "room" => $roomNumber]);
        exit;
    } else {
        echo json_encode(["success" => false, "message" => "No available rooms. Please try later."]);
        exit;
    }
}

// If something goes wrong, return a generic error response
echo json_encode($response);
exit;
?>
