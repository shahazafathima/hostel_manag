<?php
header("Content-Type: application/json");
require "db_connection.php"; // Include database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $visitorData = $_POST; // Get all POST data

    // Insert visitor details
    $result = mysqli_insert_array('visitors', $visitorData);

    if ($result['mysql_error']) {
        echo json_encode(["success" => false, "message" => "Query Failed: " . $result['mysql_error']]);
        exit;
    }

    echo json_encode(["success" => true, "visitorID" => $result['mysql_insert_id']]);
}

// Function to insert data into MySQL
function mysqli_insert_array($table, $data) {
    $con = mysqli_connect("localhost", "root", "", "project");
    
    $fields = $values = [];
    foreach ($data as $key => $value) {
        $fields[] = "`$key`";
        $values[] = "'" . mysqli_real_escape_string($con, $value) . "'";
    }
    $fields = implode(",", $fields);
    $values = implode(",", $values);
    
    if (mysqli_query($con, "INSERT INTO `$table` ($fields) VALUES ($values)")) {
        return [
            "mysql_error" => false,
            "mysql_insert_id" => mysqli_insert_id($con),
            "mysql_affected_rows" => mysqli_affected_rows($con)
        ];
    } else {
        return ["mysql_error" => mysqli_error($con)];
    }
}
?>
