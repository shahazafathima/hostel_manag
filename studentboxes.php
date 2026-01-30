<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            width: 80%;
            max-width: 1000px;
        }
        .box {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s, background 0.3s;
            cursor: pointer;
        }
        .box:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.3);
        }
        h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }
        p {
            font-size: 16px;
        }
        .back-btn {
            margin-top: 20px;
            padding: 12px 24px;
            font-size: 18px;
            font-weight: bold;
            background-color: #007bff; /* Changed to blue */
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }
        .back-btn:hover {
            background-color: #0056b3; /* Darker blue on hover */
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="box" onclick="location.href='student_details.php';">
            <h2>Student Details</h2>
            <p>View your personal details and profile information.</p>
        </div>
        <div class="box" onclick="location.href='../hms/UsersLog.php';">
            <h2>Attendance Details</h2>
            <p>Check your attendance records.</p>
        </div>
        <div class="box" onclick="location.href='mess_selection.php';">
            <h2>Mess Food Choices</h2>
            <p>Update your food preferences and meal plans.</p>
        </div>
        <div class="box" onclick="location.href='s_fee_upload.php';">
            <h2>Upload Fees</h2>
            <p>Upload proof of fee payment.</p>
        </div>
        <div class="box" onclick="location.href='s_complaint.php';">
            <h2>Upload Complaints</h2>
            <p>Report any complaints or issues.</p>
        </div>
    </div>

    <!-- Back to Home Button -->
    <button class="back-btn" onclick="goBack()">Back to Home</button>

    <script>
        function goBack() {
            window.location.href = "login.php"; // Change this if your homepage has a different filename
        }
    </script>
</body>
</html>
