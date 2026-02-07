<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Get user's first name from session (set during login/signup)
$user_name = isset($_SESSION["first_name"]) ? $_SESSION["first_name"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AroMi BMI Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #0077b6;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 20px;
            background: lightblue;
        }

        .container {
            display: flex;
            gap: 20px;
            padding: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 20px;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 280px;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            font-size: 14px;
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background: #2980b9;
        }

        .bmi-category {
            margin-top: 15px;
            font-weight: bold;
        }

        .bmi-underweight { color: orange; }
        .bmi-normal { color: green; }
        .bmi-overweight { color: darkorange; }
        .bmi-obese { color: red; }

        .suggestions {
            margin-top: 10px;
            font-size: 14px;
        }

        ul { margin: 5px 0; padding-left: 20px; }

        @media(max-width: 960px) {
            .container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>BMI Calculator</h2>
    <a href="dashboard.php">⬅ Back</a>
</nav>

<section class="hero">
    <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
    <p>Calculate your BMI and get personalized advice.</p>
</section>

<section class="container">

    <!-- 1️⃣ BMI Categories -->
    <div class="card">
        <h3>BMI Categories</h3>
        <ul>
            <li class="bmi-underweight">Underweight: &lt; 18.5</li>
            <li class="bmi-normal">Normal weight: 18.5 – 24.9</li>
            <li class="bmi-overweight">Overweight: 25 – 29.9</li>
            <li class="bmi-obese">Obese: ≥ 30</li>
        </ul>
    </div>

    <!-- 2️⃣ BMI Calculator -->
    <div class="card">
        <h3>Calculate Your BMI</h3>
        <form onsubmit="calculateBMI(event)">
            <input type="number" id="weight" placeholder="Weight (kg)" required>
            <input type="number" id="height" placeholder="Height (cm)" required>
            <button type="submit">Calculate BMI</button>
        </form>

        <div id="bmiResult" class="bmi-category"></div>
    </div>

    <!-- 3️⃣ Diet & Exercise -->
    <div class="card">
        <h3>Diet & Exercise</h3>
        <div id="bmiSuggestions" class="suggestions">
            <p>After calculating your BMI, personalized diet and exercise plans will appear here.</p>
        </div>
    </div>

</section>

<script>
function calculateBMI(e) {
    e.preventDefault();

    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value) / 100;

    if (!weight || !height) return;

    const bmi = (weight / (height * height)).toFixed(1);
    let category = "";
    let colorClass = "";
    let suggestions = "";

    if (bmi < 18.5) {
        category = "Underweight";
        colorClass = "bmi-underweight";
        suggestions = `
            <strong>Suggested Diet & Nutrients:</strong>
            <ul>
                <li>Eat more calorie-dense foods like nuts, avocado, and olive oil</li>
                <li>Include lean proteins like chicken, eggs, and dairy</li>
                <li>Complex carbs: whole grains, oats, sweet potatoes</li>
            </ul>
            <strong>Exercise:</strong>
            <ul>
                <li>Strength training to build muscle mass</li>
                <li>Avoid excessive cardio</li>
            </ul>
        `;
    } else if (bmi < 25) {
        category = "Normal weight";
        colorClass = "bmi-normal";
        suggestions = `
            <strong>Maintain your weight:</strong>
            <ul>
                <li>Balanced diet with proteins, carbs, and healthy fats</li>
                <li>Regular physical activity: 150 min/week</li>
                <li>Stay hydrated and sleep well</li>
            </ul>
        `;
    } else if (bmi < 30) {
        category = "Overweight";
        colorClass = "bmi-overweight";
        suggestions = `
            <strong>Suggested Diet & Lifestyle:</strong>
            <ul>
                <li>Reduce sugar and processed foods</li>
                <li>Eat more vegetables, fruits, lean protein</li>
                <li>Smaller frequent meals</li>
            </ul>
            <strong>Exercise:</strong>
            <ul>
                <li>Cardio: brisk walking, jogging, cycling 3-5 times/week</li>
                <li>Strength training 2-3 times/week</li>
            </ul>
        `;
    } else {
        category = "Obese";
        colorClass = "bmi-obese";
        suggestions = `
            <strong>Suggested Diet & Lifestyle:</strong>
            <ul>
                <li>Strictly reduce refined carbs and sugar</li>
                <li>High protein, high fiber diet</li>
                <li>Smaller, frequent meals</li>
            </ul>
            <strong>Exercise:</strong>
            <ul>
                <li>Start with low-impact cardio: swimming, walking</li>
                <li>Strength training to increase metabolism</li>
                <li>Consult a doctor before starting intense workouts</li>
            </ul>
        `;
    }

    const resultDiv = document.getElementById('bmiResult');
    resultDiv.innerText = `Your BMI: ${bmi} (${category})`;
    resultDiv.className = `bmi-category ${colorClass}`;

    document.getElementById('bmiSuggestions').innerHTML = suggestions;
}
</script>

</body>
</html>
