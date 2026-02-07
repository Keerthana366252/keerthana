<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>


<!DOCTYPE html>
<html>
<head>
    <title>AroMi AI | Home</title>

    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f5faff;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
        background-color: #0077b6;
        color: white;
    }

    .nav-links a {
        color: white;
        margin-left: 20px;
        text-decoration: none;
        font-weight: bold;
    }

    .welcome {
        text-align: center;
        padding: 40px 20px;
    }

    .dashboard {
        display: flex;
        justify-content: center;
        gap: 25px;
        padding: 20px;
        flex-wrap: wrap;
    }

    .card {
        background: white;
        width: 250px;
        padding: 25px;
        text-align: center;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .card button {
        margin-top: 15px;
        padding: 10px 20px;
        background-color: #0077b6;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .card button:hover {
        background-color: #023e8a;
    }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav>
        <h2>AroMi AI</h2>

        <div class="nav-links">
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <!-- Welcome Section -->
    <section class="welcome">
        <h1>Welcome, <?php echo $user["first_name"]; ?> 👋</h1>
        <p>Your personal AI health companion</p>
    </section>

    <!-- Dashboard Cards -->
    <section class="dashboard">

        <div class="card">
            <h3>BMI Calculator</h3>
            <p>Check your Body Mass Index</p>
            <button onclick="location.href='bmi.php'">Open</button>
        </div>

        <div class="card">
            <h3>AI Chat Bot</h3>
            <p>Ask health related questions</p>
            <button onclick="location.href='chatbox.php'">Chat</button>
        </div>

        <div class="card">
            <h3>Health Tracker</h3>
            <p>Track sleep, water & habits</p>
            <button onclick="location.href='health.php'">Track</button>
        </div>

    </section>

</body>
</html>