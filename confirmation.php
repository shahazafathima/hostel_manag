<?php
session_start();

if (!isset($_SESSION['studentID']) || !isset($_SESSION['room']) || !isset($_SESSION['password'])) {
    die("No data available. Please register first.");
}

$studentID = $_SESSION['studentID'];
$roomNumber = $_SESSION['room'];
$password = $_SESSION['password'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 50px;
        }
        .container {
            background: rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 10px;
            width: 50%;
            margin: auto;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        }
        .btn {
            background: #0f3460;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background: #16213e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🎉 Registration Successful!</h2>
        <p><strong>Student ID:</strong> <?= $studentID; ?></p>
        <p><strong>Room Number:</strong> <?= $roomNumber; ?></p>
        <p><strong>Password:</strong> <?= $password; ?></p>
        <button class="btn" onclick="window.location.href='login.php'">Proceed to Login</button>
    </div>
</body>
</html>
