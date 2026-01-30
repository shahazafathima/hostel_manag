<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration & Login</title>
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
    </script>
</head>
<body>
    <div class="container">
        <div class="box" onclick="navigate('student_regis.php')">
            <h2>Register</h2>
            <p>Create a new account.</p>
        </div>
        <div class="box" onclick="navigate('studentlogin.php')">
            <h2>Login</h2>
            <p>Access your account.</p>
        </div>
    </div>
</body>
</html>
