<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
        /* Updated Button Style */
        .next-button {
            margin-top: 20px;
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
            background-color: #16213e; /* Slightly darker blue */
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
        <div class="box" onclick="location.href='../hms/ManageUsers.php';">
            <h2>Attendance Record</h2>
            <p>View student attendance records.</p>
        </div>
        <div class="box" onclick="location.href='admin_mess.php';">
            <h2>Mess Record</h2>
            <p>Check student meal preferences and records.</p>
        </div>
        <div class="box" onclick="location.href='admin_fee_status.php';">
            <h2>Fee Records</h2>
            <p>Manage student fee payment details.</p>
        </div>
        <div class="box" onclick="location.href='admin_visitors.php';">
            <h2>Visitors Record</h2>
            <p>Track visitor logs and details.</p>
        </div>
        <div class="box" onclick="location.href='complaints.php';">
            <h2>Complaints</h2>
            <p>Review and respond to student complaints.</p>
        </div>
        <div class="box" onclick="location.href='room_allocation.php';">
            <h2>Room Allocation</h2>
            <p>Manage hostel room allocations.</p>
        </div>
    </div>

    <!-- Updated Back Button -->
    <button class="next-button" onclick="goToNextPage()">Back</button>

    <script>
        function goToNextPage() {
            window.location.href = 'login.php'; // Change 'nextpage.php' to your target page
        }
    </script>

</body>
</html>
