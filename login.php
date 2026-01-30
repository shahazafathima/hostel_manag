<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Management - Login</title>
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
            display: flex;
            justify-content: center;
            gap: 30px;
            width: 80%;
        }
        .box {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 40px;
            width: 30%;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s, background 0.3s;
            cursor: pointer;
        }
        .box:hover {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }
        h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        /* Updated Button Style */
        .next-button {
            margin-top: 30px;
            padding: 12px 25px;
            font-size: 18px;
            background-color: #0f3460; /* Dark blue */
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }
        .next-button:hover {
            background-color: #16213e; /* Lighter blue */
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
            }
            .box {
                width: 80%;
            }
        }
    </style>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
        function goToNextPage() {
            window.location.href = 'inDex.php'; // Change this to your target page
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="box" id="admin" onclick="navigate('admin.php')">
            <h2>Admin</h2>
        </div>
        <div class="box" id="student" onclick="navigate('student_regis_log.php')">
            <h2>Student</h2>
        </div>
        <div class="box" id="visitor" onclick="navigate('visitor.php')">
            <h2>Visitor</h2>
        </div>
    </div>

    <!-- Updated Back Button -->
    <button class="next-button" onclick="goToNextPage()">Back</button>

</body>
</html>
