<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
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
            margin-bottom: 25px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            display: block;
        }
        .btn {
            background: #0f3460;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        .btn:hover {
            background: #16213e;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }
        .col {
            flex: 1;
            min-width: 45%;
        }
        #registerSuccess {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
            color: #21e621;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form id="registerForm" method="POST" action="register.php">
            <div class="row">
                <div class="col form-group">
                    <label>Full Name</label>
                    <input type="text" name="inputdata[full_name]" required>
                </div>
                <div class="col form-group">
                    <label>Email</label>
                    <input type="email" name="inputdata[email]" required>
                </div>
            </div>
            <div class="row">
                <div class="col form-group">
                    <label>Phone</label>
                    <input type="tel" name="inputdata[phone]" required>
                </div>
                <div class="col form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="inputdata[dob]" required>
                </div>
            </div>
            <div class="row">
                <div class="col form-group">
                    <label>Department</label>
                    <input type="text" name="inputdata[department]" required>
                </div>
            </div>
            <h4>Emergency Contact Details</h4>
            <div class="row">
                <div class="col form-group">
                    <label>Guardian Name</label>
                    <input type="text" name="inputdata[guardian_name]" required>
                </div>
                <div class="col form-group">
                    <label>Guardian Contact Number</label>
                    <input type="tel" name="inputdata[guardian_phone]" required>
                </div>
            </div>
            <div class="row">
                <div class="col form-group">
                    <label>Relationship with Guardian</label>
                    <select name="inputdata[guardian_relationship]" required>
                        <option value="">Select</option>
                        <option value="Father">Father</option>
                        <option value="Mother">Mother</option>
                        <option value="Brother">Brother</option>
                        <option value="Sister">Sister</option>
                        <option value="Uncle">Uncle</option>
                        <option value="Aunt">Aunt</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn">Register</button>
            <p id="registerSuccess"></p>
        </form>
    </div>

    <script>
     document.getElementById("registerForm").addEventListener("submit", function(event) {
    event.preventDefault();
    
    let formData = new FormData(this);

    fetch("register.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())  // Get raw response first
    .then(text => {
        try {
            return JSON.parse(text);  // Try to parse JSON
        } catch (error) {
            console.error("JSON Parsing Error:", error, "\nServer Response:", text);
            throw new Error("Invalid JSON response from server.");
        }
    })
    .then(data => {
        if (data.success) {
            document.getElementById("registerSuccess").innerText = 
                `✅ Registration Successful! Assigned Student ID: ${data.studentID}, Room: ${data.room}`;
            alert(`✅ Registration Successful!\nStudent ID: ${data.studentID}\nRoom: ${data.room}`);
            document.getElementById("registerForm").reset();
        } else {
            alert(`❌ Registration failed: ${data.message}`);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("❌ An error occurred while processing the registration.");
    });
});

    </script>
</body>
</html>
