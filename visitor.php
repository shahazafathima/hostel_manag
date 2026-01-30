<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .container {
            width: 60%;
            background: rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 85%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            display: block;
            margin: 0 auto;
        }
        .btn {
            background: #0f3460;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .btn:hover {
            background: #16213e;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
            justify-content: space-between;
        }
        .col {
            flex: 1;
            min-width: 48%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Visitor Registration</h2>
        <form id="visitorForm" action="visitor_submit.php" method="POST">
            <h4>Visitor Details</h4>
            <div class="row">
                <div class="col form-group">
                    <label>Visitor Name</label>
                    <input type="text" name="visitor_name" required>
                </div>
                <div class="col form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" required>
                </div>
            </div>
            <div class="row">
                <div class="col form-group">
                    <label>Relationship with Student</label>
                    <input type="text" name="relationship" required>
                </div>
            </div>
            <h4>Student Details</h4>
            <div class="row">
                <div class="col form-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" required>
                </div>
                <div class="col form-group">
                    <label>Class</label>
                    <input type="text" name="class" required>
                </div>
            </div>
            <h4>Visit Details</h4>
            <div class="row">
                <div class="col form-group">
                    <label>Check-In Time</label>
                    <input type="datetime-local" name="checkin_time" required>
                </div>
                <div class="col form-group">
                    <label>Check-Out Time</label>
                    <input type="datetime-local" name="checkout_time" required>
                </div>
            </div>
            
            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <script>
        document.getElementById("visitorForm").addEventListener("submit", function(event) {
            let checkin = document.querySelector('input[name="checkin_time"]').value;
            let checkout = document.querySelector('input[name="checkout_time"]').value;

            if (new Date(checkin) >= new Date(checkout)) {
                event.preventDefault();
                alert("Check-out time must be after check-in time.");
            }
        });
    </script>
</body>
</html>
