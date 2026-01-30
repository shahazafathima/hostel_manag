
<?php
header("Content-Type: application/json"); // Ensure JSON response
require "db_connection.php"; // Include your database connection



//print_r($_POST['data']);

//die;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    /*$inputdata = $_POST['inputdata'];
    $full_name = $inputdata["full_name"];
    $email = $inputdata["email"];
    $phone = $inputdata["phone"];
    $dob = $inputdata["dob"];
    $department = $inputdata["department"];
    $guardian_name = $inputdata["guardian_name"];
    $guardian_phone = $inputdata["guardian_phone"];
    $guardian_relationship = $inputdata["guardian_relationship"];*/


    $students = $_POST['inputdata'];
    echo '<pre>';
    print_r($students);

    $result = mysqli_insert_array('fee_receipts', $students);
    if ($result['mysql_error']) {
        echo "Query Failed: " . $result['mysql_error'];
    } else {
        
        echo "Query Succeeded! <br />";
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    }

    /*

Query Succeeded! <br /><pre>Array
(
    [mysql_error] => 
    [mysql_insert_id] => 5
    [mysql_affected_rows] => 1
    [mysql_info] => 
)


    */

    //     $sql = 'insert into students (full_name, email, phone, dob, department, guardian_name, guardian_phone, guardian_relationship) VALUES ("'.$students[full_name].'", "'.$students[email].'", "'.$students[phone] .'", "'. $students[dob] .'", "'. $students[department] .'", "'. $students[guardian_name] .'", "'. $students[guardian_phone] .'", "'. $students[guardian_relationship]. ')';

    // echo $sql;

    //     if ($conn->query($sql) === TRUE) {
    //         echo "New record created successfully";
    //     } else {
    //         echo "Error: " . $sql . "<br>" . $conn->error;
    //     }


    //$stmt = $conn->prepare($sql);

    //$stmt->execute();
    //echo $sql;
    //$stmt->bind_param("sssssssss", $studentID, $full_name, $email, $phone, $dob, $department, $guardian_name, $guardian_phone, $guardian_relationship);


    //$anis= '02-05-2025';


    //$student['dob']= implode('-',array_reverse(explode('-', $student['dob'])));
}


function mysqli_insert_array($table, $data)
{
    $con =  mysqli_connect("localhost", "root", "", "project");
    $fields = $values = array();
    //if (!is_array($exclude)) $exclude = array($exclude);
    foreach (array_keys($data) as $key) {
        
            $fields[] = "`$key`";
            $values[] = "'" . $data[$key] . "'";
    
    }
    //}
    $fields = implode(",", $fields);
    $values = implode(",", $values);
    if (mysqli_query($con, "INSERT INTO `$table` ($fields) VALUES ($values)")) {
        return array(
            "mysql_error" => false,
            "mysql_insert_id" => mysqli_insert_id($con),
            "mysql_affected_rows" => mysqli_affected_rows($con),
            "mysql_info" => mysqli_info($con)
        );
    } else {
        return array("mysql_error" => mysqli_error($con));
    }
}


/*
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
    $department = $_POST["department"];
    $guardian_name = $_POST["guardian_name"];
    $guardian_phone = $_POST["guardian_phone"];
    $guardian_relationship = $_POST["guardian_relationship"];

    // Generate a unique student ID
    $studentID = "STU" . date("Y") . rand(100, 999);//

    //Insert into student table
    $sql = "INSERT INTO student (student_id, full_name, email, phone, dob, department, guardian_name, guardian_phone, guardian_relationship) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $studentID, $full_name, $email, $phone, $dob, $department, $guardian_name, $guardian_phone, $guardian_relationship);

    if ($stmt->execute()) {
        // Assign a room
        $roomType = "Single"; // Change logic if needed
        $roomNumber = "R" . rand(100, 999);

        $sql2 = "INSERT INTO assignment (student_id, room_type, room_number) VALUES (?, ?, ?)";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("sss", $studentID, $roomType, $roomNumber);

        if ($stmt2->execute()) {
            echo json_encode(["success" => true, "studentID" => $studentID, "room" => $roomNumber]);
        } else {
            echo json_encode(["success" => false, "message" => "Error assigning room: " . $stmt2->error]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Error inserting student: " . $stmt->error]);
    }

    $stmt->close();
    $stmt2->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}*/
