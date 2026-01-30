<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 350px;
            background: rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: none;
        }
        .btn {
            background: #0f3460;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .btn:hover {
            background: #16213e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Login</h2>
        <form id="loginForm" method="POST" action="studentlog_back.php">
            <div class="form-group">
                <label>Email</label>
                <input type="text" id="loginID" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="loginPassword" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
            <p class="text-danger text-center mt-3" id="loginError"></p>
        </form>
    </div>
    <script>
     /*   fetch("studentlogin_back.php", {
    method: "POST",
    body: formData
})
.then(response => response.json())
.then(data => {
    console.log("Response Data:", data); // Add this line to debug response
    if (data.success) {
        alert("✅ Login successful! Redirecting...");
        window.location.href = "studentboxes.php";
    } else {
        document.getElementById("loginError").innerText = "❌ " + data.message;
    }
})
.catch(error => {
    console.error("Error:", error);
    document.getElementById("loginError").innerText = "❌ An error occurred.";
});*/
 </script>
</body>
</html>