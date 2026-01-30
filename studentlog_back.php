<?php
session_start();
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "db_connection.php"; // Ensure $conn is correctly set up

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    // print_r(value: $password);
    // print_r($email);
    //echo $pasword;

    $condition = "email='". $email ."' and password = '". $password ."'";

    $successdata = mysqli_get_array('students', $condition);

 if($successdata){
    // echo 'Success';
    session_start();

    $_SESSION['student'] = $successdata;
$_SESSION['message'] = "Registration Successful!";
header("Location: studentboxes.php");
exit();

 } else {
    echo 'failed';
    exit("❌ Something went wrong!");
    session_start();
$_SESSION['message'] = "Registration Successful!";
header("Location: studentlogin.php");
exit();
 

}


}


function mysqli_get_array($table, $condition)
{
    $con = mysqli_connect("localhost", "root", "", "project");

    if (!$con) {
        return array("mysql_error" => mysqli_connect_error());
    }

    $sql = "SELECT * FROM " . $table . " WHERE " . $condition;

    $result = mysqli_query($con, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        mysqli_close($con);
        return $row ? $row : null;
    } else {
        mysqli_close($con);
        return array("mysql_error" => mysqli_error($con));
    }
}

/*
    // Validate student ID format
    if (!ctype_alnum($student_id)) {
        echo json_encode(["success" => false, "message" => "Invalid Student ID format"]);
        exit();
    }

    $con = mysqli_connect("localhost", "root", "", "project");

    if (!$con) {
        echo json_encode(["success" => false, "message" => "Database connection failed: " . mysqli_connect_error()]);
        exit();
    }

    // Query to check student credentials
    $query = "SELECT student_id, password, room_number FROM student_accounts WHERE student_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result->num_rows > 0) {
        $student_data = $result->fetch_assoc();

        // Verify password (Use password_verify() if passwords are hashed)
        if ($password === $student_data["password"]) {
            $_SESSION["student_id"] = $student_data["student_id"];
            $_SESSION["room_number"] = $student_data["room_number"];

            echo json_encode([
                "success" => true,
                "message" => "Login successful",
                "student_id" => $student_data["student_id"],
                "room_number" => $student_data["room_number"]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid password"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Student ID not found"]);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}*/
