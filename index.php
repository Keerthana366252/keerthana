<?php
session_start();

// If user already logged in → go directly dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AroMi AI Agent</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background-color: #0077b6;
            color: white;
        }

        nav a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
        }

        .hero {
            text-align: center;
            padding: 60px;
            background-color: #caf0f8;
        }

        .hero button {
            padding: 10px 20px;
            background-color: #0077b6;
            color: white;
            border: none;
            cursor: pointer;
        }

        .features {
            text-align: center;
            padding: 40px;
        }

        .card {
            background: #f1f1f1;
            margin: 15px;
            padding: 20px;
            display: inline-block;
            width: 250px;
            border-radius: 10px;
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: #0077b6;
            color: white;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav>
        <h2>AroMi AI</h2>
        <div>
            <a href="index.php">Home</a>
            <a href="#features">Features</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Your Personal AI Health Companion</h1>
        <p>Adaptive AI that guides your wellness journey.</p>

        <!-- ✅ Connected to welcome.php -->
        <a href="welcome.php">
            <button>Get Started</button>
        </a>
    </section>

    <!-- Features -->
    <section class="features" id="features">
        <h2>Our Features</h2>

        <div class="card">
            <h3>Personalized Advice</h3>
            <p>AI gives health suggestions based on your lifestyle.</p>
        </div>

        <div class="card">
            <h3>Habit Tracking</h3>
            <p>Track sleep, exercise and daily habits.</p>
        </div>

        <div class="card">
            <h3>Smart Adaptation</h3>
            <p>System improves recommendations over time.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2026 AroMi AI Hackathon Project</p>
    </footer>

</body>
</html>