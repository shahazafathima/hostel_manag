<?php
// Check if studentID and roomNumber are set in the URL
if (isset($_GET['studentID']) && isset($_GET['roomNumber'])) {
    $studentID = $_GET['studentID'];
    $roomNumber = $_GET['roomNumber'];
} else {
    // Redirect to home if details are missing
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg p-4">
            <h2 class="text-center text-success">Registration Successful!</h2>
            <p class="text-center">Thank you for registering. Below are your details:</p>

            <table class="table table-bordered">
                <tr>
                    <th>Student ID</th>
                    <td><?php echo htmlspecialchars($studentID); ?></td>
                </tr>
                <tr>
                    <th>Assigned Room</th>
                    <td><?php echo htmlspecialchars($roomNumber); ?></td>
                </tr>
            </table>

            <div class="text-center mt-4">
                <a href="login.php" class="btn btn-primary">Go to Homepage</a>
            </div>
        </div>
    </div>
</body>
</html>
