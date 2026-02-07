<?php
session_start();

// If already logged in → dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #bbdefb, #0d47a1);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background-color: #e3f2fd;
            padding: 40px;
            width: 350px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }

        h1 {
            color: #0d47a1;
            margin-bottom: 30px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            background-color: #0d47a1;
        }

        button:hover {
            background-color: #1565c0;
        }

        .signup {
            background-color: #1976d2;
        }

        .signup:hover {
            background-color: #1e88e5;
        }
    </style>
</head>

<body>

    <div class="box">
        <h1>Welcome</h1>

        <!-- ✅ Connected to login.php -->
        <a href="login.php">
            <button>Log In</button>
        </a>

        <!-- ✅ Connected to signup.php -->
        <a href="signup.php">
            <button class="signup">Sign Up</button>
        </a>
    </div>

</body>
</html>