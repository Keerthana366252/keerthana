
<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aromi AI - Adaptive Healthcare & Wellness</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #7209b7;
            --dark: #1d3557;
            --light: #f8f9fa;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --radius: 12px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--dark), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        
        .subtitle {
            font-size: 1.25rem;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto 25px;
        }
        
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 25px;
            transition: var(--transition);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }
        
        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--dark);
            padding-bottom: 12px;
            border-bottom: 2px solid var(--light-gray);
        }
        
        .card-title i {
            color: var(--primary);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: var(--transition);
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .symptoms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }
        
        .symptom-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--light);
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .symptom-item:hover {
            background: #eef2ff;
        }
        
        .symptom-item input {
            width: auto;
            margin: 0;
        }
        
        .btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 14px 28px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.55);
        }
        
        .btn:active {
            transform: translateY(1px);
        }
        
        .btn-block {
            display: block;
            width: 100%;
            margin-top: 10px;
        }
        
        .results-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .score-display {
            text-align: center;
            padding: 25px;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            margin-bottom: 25px;
            box-shadow: var(--shadow);
        }
        
        .score-number {
            font-size: 4.5rem;
            font-weight: 800;
            margin: 10px 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .score-label {
            font-size: 1.5rem;
            opacity: 0.9;
        }
        
        .score-status {
            font-size: 1.3rem;
            margin-top: 8px;
            font-weight: 500;
        }
        
        .improved {
            color: #4ade80;
        }
        
        .worsened {
            color: var(--warning);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }
        
        .recommendations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .recommendation-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            border-top: 4px solid var(--success);
        }
        
        .recommendation-card.danger {
            border-top-color: var(--danger);
        }
        
        .recommendation-card.warning {
            border-top-color: var(--warning);
        }
        
        .recommendation-title {
            font-size: 1.3rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .risk-level {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .risk-low {
            background: #dcfce7;
            color: #166534;
        }
        
        .risk-medium {
            background: #fef3c7;
            color: #92400e;
        }
        
        .risk-high {
            background: #fee2e2;
            color: #b91c1c;
        }
        
        .comparison-section {
            background: linear-gradient(135deg, #f0f4ff, #e6e9ff);
            border-left: 4px solid var(--accent);
            padding: 20px;
            border-radius: 0 var(--radius) var(--radius) 0;
            margin: 25px 0;
        }
        
        .comparison-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }
        
        .metric-comparison {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed var(--light-gray);
        }
        
        .metric-comparison:last-child {
            border-bottom: none;
        }
        
        .metric-name {
            font-weight: 500;
        }
        
        .metric-value {
            font-weight: 600;
        }
        
        .metric-improved {
            color: #16a34a;
        }
        
        .metric-worsened {
            color: var(--warning);
        }
        
        .history-section {
            margin-top: 30px;
        }
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            overflow: hidden;
        }
        
        .history-table th, .history-table td {
            padding: 14px 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .history-table th {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }
        
        .history-table tr:hover {
            background: #f0f4ff;
        }
        
        .history-table tr:last-child td {
            border-bottom: none;
        }
        
        .history-table td:nth-child(1) {
            font-weight: 500;
            color: var(--dark);
        }
        
        .disclaimer {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 15px 20px;
            border-radius: 0 var(--radius) var(--radius) 0;
            margin: 25px 0;
            font-size: 0.9rem;
            color: #854d0e;
        }
        
        footer {
            text-align: center;
            padding: 25px;
            margin-top: 20px;
            color: var(--gray);
            font-size: 0.95rem;
            border-top: 1px solid var(--light-gray);
        }
        
        @media (max-width: 768px) {
            .form-grid, .results-container, .recommendations-grid {
                grid-template-columns: 1fr;
            }
            
            .score-number {
                font-size: 3.5rem;
            }
            
            h1 {
                font-size: 2.3rem;
            }
            
            .logo {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-heartbeat logo-icon"></i>
                <h1>Aromi AI</h1>
            </div>
            <p class="subtitle">Your intelligent health companion that tracks, analyzes, and provides personalized wellness recommendations based on your daily health metrics</p>
        </header>
        
        <main>
            <section class="card">
                <h2 class="card-title"><i class="fas fa-stethoscope"></i> Daily Health Assessment</h2>
                <form id="health-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="age"><i class="fas fa-birthday-cake"></i> Age (years)</label>
                            <input type="number" id="age" min="1" max="120" required>
                        </div>
                        <div class="form-group">
                            <label for="height"><i class="fas fa-ruler-vertical"></i> Height (cm)</label>
                            <input type="number" id="height" min="50" max="250" required>
                        </div>
                        <div class="form-group">
                            <label for="weight"><i class="fas fa-weight"></i> Weight (kg)</label>
                            <input type="number" id="weight" min="10" max="300" step="0.1" required>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="systolic"><i class="fas fa-tint"></i> Blood Pressure (Systolic mmHg)</label>
                            <input type="number" id="systolic" min="70" max="250" required>
                        </div>
                        <div class="form-group">
                            <label for="diastolic"><i class="fas fa-tint"></i> Blood Pressure (Diastolic mmHg)</label>
                            <input type="number" id="diastolic" min="40" max="150" required>
                        </div>
                        <div class="form-group">
                            <label for="glucose"><i class="fas fa-flask"></i> Blood Sugar Level (mg/dL)</label>
                            <input type="number" id="glucose" min="50" max="500" required>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="sleep"><i class="fas fa-bed"></i> Sleep Hours (last night)</label>
                            <input type="number" id="sleep" min="0" max="24" step="0.5" required>
                        </div>
                        <div class="form-group">
                            <label for="water"><i class="fas fa-glass-water"></i> Glasses of Water Today</label>
                            <input type="number" id="water" min="0" max="20" required>
                        </div>
                        <div class="form-group">
                            <label for="activity"><i class="fas fa-running"></i> Physical Activity (minutes)</label>
                            <input type="number" id="activity" min="0" max="300" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-list-check"></i> Select Symptoms You're Experiencing:</label>
                        <div class="symptoms-grid">
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="headache"> Headache</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="fatigue"> Fatigue</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="dizziness"> Dizziness</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="nausea"> Nausea</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="chest-pain"> Chest Pain</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="shortness-breath"> Shortness of Breath</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="blurred-vision"> Blurred Vision</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="numbness"> Numbness</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="anxiety"> Anxiety</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="irregular-heartbeat"> Irregular Heartbeat</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="fever"> Fever</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="cough"> Cough</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="joint-pain"> Joint Pain</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="muscle-weakness"> Muscle Weakness</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="loss-of-appetite"> Loss of Appetite</label>
                            <label class="symptom-item"><input type="checkbox" name="symptom" value="indigestion"> Indigestion</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="other-symptoms"><i class="fas fa-comment-dots"></i> Other Symptoms (describe)</label>
                        <textarea id="other-symptoms" placeholder="Describe any other symptoms you're experiencing..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-block"><i class="fas fa-heartbeat"></i> Analyze My Health Data</button>
                </form>
            </section>
            
            <section id="results-section" class="card" style="display: none;">
                <h2 class="card-title"><i class="fas fa-chart-line"></i> Your Health Analysis</h2>
                
                <div class="score-display">
                    <div class="score-label">Overall Wellness Score</div>
                    <div class="score-number" id="wellness-score">0</div>
                    <div class="score-status" id="score-status">First assessment recorded</div>
                </div>
                
                <div class="results-container">
                    <div>
                        <h3 class="card-title"><i class="fas fa-chart-pie"></i> Health Metrics Breakdown</h3>
                        <div class="chart-container">
                            <canvas id="health-chart"></canvas>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="card-title"><i class="fas fa-user-md"></i> Risk Assessment</h3>
                        <div id="risk-assessment"></div>
                    </div>
                </div>
                
                <div id="comparison-section" class="comparison-section" style="display: none;">
                    <h3 class="comparison-title"><i class="fas fa-exchange-alt"></i> Comparison with Previous Assessment</h3>
                    <div id="comparison-content"></div>
                </div>
                
                <div class="disclaimer">
                    <strong>Medical Disclaimer:</strong> Aromi AI provides wellness recommendations based on your input data, but is not a substitute for professional medical advice, diagnosis, or treatment. Always seek the advice of your physician or other qualified health provider with any questions you may have regarding a medical condition. Never disregard professional medical advice or delay in seeking it because of something you have read on this application.
                </div>
                
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Personalized Recommendations</h3>
                <div class="recommendations-grid" id="recommendations-container">
                    <!-- Recommendations will be populated here -->
                </div>
                
                <div class="history-section">
                    <h3 class="card-title"><i class="fas fa-history"></i> Health History</h3>
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Wellness Score</th>
                                <th>Blood Pressure</th>
                                <th>Blood Sugar</th>
                                <th>Sleep (hrs)</th>
                                <th>Water (glasses)</th>
                                <th>Weight (kg)</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <!-- History will be populated here -->
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
        
        <footer>
            <p>Aromi AI &copy; 2026 | Adaptive Healthcare & Wellness Platform | Data is stored locally in your browser</p>
            <p><i class="fas fa-shield-alt"></i> Your health data is never shared with third parties</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const healthForm = document.getElementById('health-form');
            const resultsSection = document.getElementById('results-section');
            const wellnessScoreElement = document.getElementById('wellness-score');
            const scoreStatusElement = document.getElementById('score-status');
            const riskAssessmentElement = document.getElementById('risk-assessment');
            const recommendationsContainer = document.getElementById('recommendations-container');
            const comparisonSection = document.getElementById('comparison-section');
            const comparisonContent = document.getElementById('comparison-content');
            const historyTableBody = document.getElementById('history-table-body');
            
            // Health history storage (simulating localStorage)
            let healthHistory = JSON.parse(localStorage.getItem('aromiHealthHistory')) || [];
            let previousData = healthHistory.length > 0 ? healthHistory[0] : null;
            
            // Initialize chart
            const ctx = document.getElementById('health-chart').getContext('2d');
            const healthChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Hydration', 'Sleep Quality', 'Blood Pressure', 'Blood Sugar', 'Physical Activity', 'Nutrition'],
                    datasets: [{
                        data: [0, 0, 0, 0, 0, 0],
                        backgroundColor: [
                            '#4895ef',
                            '#4cc9f0',
                            '#7209b7',
                            '#f72585',
                            '#4361ee',
                            '#48bfe3'
                        ],
                        borderWidth: 0,
                        hoverOffset: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.label}: ${context.raw} points`;
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
            
            // Form submission handler
            healthForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const age = parseInt(document.getElementById('age').value);
                const height = parseInt(document.getElementById('height').value);
                const weight = parseFloat(document.getElementById('weight').value);
                const systolic = parseInt(document.getElementById('systolic').value);
                const diastolic = parseInt(document.getElementById('diastolic').value);
                const glucose = parseInt(document.getElementById('glucose').value);
                const sleep = parseFloat(document.getElementById('sleep').value);
                const water = parseInt(document.getElementById('water').value);
                const activity = parseInt(document.getElementById('activity').value);
                
                // Get symptoms
                const symptoms = Array.from(document.querySelectorAll('input[name="symptom"]:checked'))
                    .map(checkbox => checkbox.value);
                const otherSymptoms = document.getElementById('other-symptoms').value.trim();
                if (otherSymptoms) {
                    symptoms.push(`Other: ${otherSymptoms}`);
                }
                
                // Calculate BMI
                const heightM = height / 100;
                const bmi = (weight / (heightM * heightM)).toFixed(1);
                
                // Calculate wellness score
                let wellnessScore = calculateWellnessScore(
                    systolic, diastolic, glucose, sleep, water, activity, bmi, age
                );
                
                // Determine score status
                let scoreStatus = '';
                let statusClass = '';
                
                if (healthHistory.length === 0) {
                    scoreStatus = 'First assessment recorded';
                    statusClass = '';
                } else {
                    const previousScore = healthHistory[0].wellnessScore;
                    const scoreDifference = wellnessScore - previousScore;
                    
                    if (scoreDifference > 0) {
                        scoreStatus = `+${scoreDifference}% Improved from last assessment`;
                        statusClass = 'improved';
                    } else if (scoreDifference < 0) {
                        scoreStatus = `${scoreDifference}% Worsened from last assessment`;
                        statusClass = 'worsened';
                    } else {
                        scoreStatus = 'No change from last assessment';
                    }
                }
                
                // Update UI
                wellnessScoreElement.textContent = wellnessScore;
                scoreStatusElement.textContent = scoreStatus;
                scoreStatusElement.className = statusClass;
                
                // Update chart
                updateChart(water, sleep, systolic, diastolic, glucose, activity, bmi);
                
                // Generate risk assessment
                generateRiskAssessment(systolic, diastolic, glucose, bmi, age);
                
                // Generate recommendations
                generateRecommendations(systolic, diastolic, glucose, bmi, sleep, water, activity, symptoms);
                
                // Show/hide comparison section
                if (healthHistory.length > 0) {
                    generateComparison(
                        wellnessScore, 
                        systolic, diastolic, glucose, sleep, water,
                        healthHistory[0]
                    );
                    comparisonSection.style.display = 'block';
                } else {
                    comparisonSection.style.display = 'none';
                }
                
                // Add new entry to history
                const today = new Date();
                const dateStr = today.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric', 
                    year: 'numeric' 
                });
                
                const newEntry = {
                    date: dateStr,
                    wellnessScore: wellnessScore,
                    systolic: systolic,
                    diastolic: diastolic,
                    glucose: glucose,
                    sleep: sleep,
                    water: water,
                    weight: weight,
                    bmi: bmi,
                    activity: activity,
                    symptoms: symptoms
                };
                
                // Add to beginning of array (most recent first)
                healthHistory.unshift(newEntry);
                
                // Save to localStorage (simulating persistent storage)
                localStorage.setItem('aromiHealthHistory', JSON.stringify(healthHistory));
                
                // Update history table
                updateHistoryTable();
                
                // Show results section
                resultsSection.style.display = 'block';
                
                // Scroll to results
                resultsSection.scrollIntoView({ behavior: 'smooth' });
            });
            
            // Helper function to calculate wellness score
            function calculateWellnessScore(systolic, diastolic, glucose, sleep, water, activity, bmi, age) {
                let score = 100;
                
                // Blood pressure deduction
                if (systolic > 140 || diastolic > 90) score -= 15;
                else if (systolic > 130 || diastolic > 80) score -= 10;
                else if (systolic > 120) score -= 5;
                
                // Blood sugar deduction
                if (glucose > 125) score -= 15;
                else if (glucose > 100) score -= 8;
                
                // BMI deduction
                if (bmi < 18.5 || bmi > 30) score -= 12;
                else if (bmi < 20 || bmi > 27) score -= 7;
                
                // Sleep deduction
                if (sleep < 6 || sleep > 10) score -= 10;
                else if (sleep < 7 || sleep > 9) score -= 5;
                
                // Water deduction
                if (water < 6) score -= (8 - water) * 2;
                
                // Activity deduction
                if (activity < 30) score -= (30 - activity) * 0.3;
                
                // Age factor (older adults may have different baselines)
                if (age > 60) {
                    score = Math.min(100, score + 5); // More lenient for seniors
                }
                
                return Math.max(0, Math.min(100, Math.round(score)));
            }
            
            // Helper function to update chart
            function updateChart(water, sleep, systolic, diastolic, glucose, activity, bmi) {
                const hydrationScore = Math.min(20, water * 2.5);
                const sleepScore = Math.min(20, sleep * 2.5);
                const bpScore = systolic < 120 && diastolic < 80 ? 20 : 
                               (systolic < 130 && diastolic < 85 ? 15 : 
                               (systolic < 140 && diastolic < 90 ? 10 : 5));
                const glucoseScore = glucose < 100 ? 20 : 
                                   (glucose < 125 ? 12 : 5);
                const activityScore = Math.min(20, activity * 0.5);
                const nutritionScore = 20 - (Math.abs(bmi - 22) * 0.8);
                
                healthChart.data.datasets[0].data = [
                    hydrationScore,
                    sleepScore,
                    bpScore,
                    glucoseScore,
                    activityScore,
                    Math.max(5, nutritionScore)
                ];
                healthChart.update();
            }
            
            // Helper function to generate risk assessment
            function generateRiskAssessment(systolic, diastolic, glucose, bmi, age) {
                riskAssessmentElement.innerHTML = '';
                
                // Cardiovascular risk
                let cvRisk = 'Low';
                let cvRiskClass = 'risk-low';
                let cvMessage = 'Your blood pressure is within healthy range.';
                
                if (systolic > 140 || diastolic > 90) {
                    cvRisk = 'High';
                    cvRiskClass = 'risk-high';
                    cvMessage = 'Your blood pressure indicates high risk for cardiovascular issues. Consult your doctor.';
                } else if (systolic > 130 || diastolic > 80) {
                    cvRisk = 'Medium';
                    cvRiskClass = 'risk-medium';
                    cvMessage = 'Your blood pressure indicates elevated risk for cardiovascular issues.';
                }
                
                riskAssessmentElement.innerHTML += `
                    <div class="recommendation-card ${cvRisk === 'High' ? 'danger' : (cvRisk === 'Medium' ? 'warning' : '')}">
                        <h4 class="recommendation-title"><i class="fas fa-heart"></i> Cardiovascular Risk</h4>
                        <p>${cvMessage}</p>
                        <span class="risk-level ${cvRiskClass}">${cvRisk} Risk</span>
                    </div>
                `;
                
                // Diabetes risk
                let diabetesRisk = 'Low';
                let diabetesRiskClass = 'risk-low';
                let diabetesMessage = 'Your blood sugar levels are within normal range.';
                
                if (glucose > 125) {
                    diabetesRisk = 'High';
                    diabetesRiskClass = 'risk-high';
                    diabetesMessage = 'Your blood glucose levels suggest high risk for diabetes complications.';
                } else if (glucose > 100) {
                    diabetesRisk = 'Medium';
                    diabetesRiskClass = 'risk-medium';
                    diabetesMessage = 'Your blood glucose levels are elevated. Monitor closely.';
                }
                
                riskAssessmentElement.innerHTML += `
                    <div class="recommendation-card ${diabetesRisk === 'High' ? 'danger' : (diabetesRisk === 'Medium' ? 'warning' : '')}">
                        <h4 class="recommendation-title"><i class="fas fa-syringe"></i> Diabetes Risk</h4>
                        <p>${diabetesMessage}</p>
                        <span class="risk-level ${diabetesRiskClass}">${diabetesRisk} Risk</span>
                    </div>
                `;
                
                // Weight status
                let weightRisk = 'Normal';
                let weightRiskClass = 'risk-low';
                let weightMessage = '';
                
                if (bmi < 18.5) {
                    weightRisk = 'Underweight';
                    weightRiskClass = 'risk-medium';
                    weightMessage = 'Your BMI indicates underweight status which may lead to nutritional deficiencies.';
                } else if (bmi >= 18.5 && bmi < 25) {
                    weightRisk = 'Normal';
                    weightRiskClass = 'risk-low';
                    weightMessage = 'Your BMI is within the healthy weight range.';
                } else if (bmi >= 25 && bmi < 30) {
                    weightRisk = 'Overweight';
                    weightRiskClass = 'risk-medium';
                    weightMessage = 'Your BMI indicates overweight status which may contribute to other health risks.';
                } else {
                    weightRisk = 'Obese';
                    weightRiskClass = 'risk-high';
                    weightMessage = 'Your BMI indicates obesity which significantly increases health risks.';
                }
                
                riskAssessmentElement.innerHTML += `
                    <div class="recommendation-card ${weightRisk === 'Obese' ? 'danger' : (weightRisk === 'Underweight' || weightRisk === 'Overweight' ? 'warning' : '')}">
                        <h4 class="recommendation-title"><i class="fas fa-weight-scale"></i> Weight Status</h4>
                        <p>${weightMessage} BMI: ${bmi}</p>
                        <span class="risk-level ${weightRiskClass}">${weightRisk}</span>
                    </div>
                `;
            }
            
            // Helper function to generate recommendations
            function generateRecommendations(systolic, diastolic, glucose, bmi, sleep, water, activity, symptoms) {
                recommendationsContainer.innerHTML = '';
                
                // Diet recommendations
                let dietRecs = '<strong>Dietary Recommendations:</strong><ul>';
                
                if (systolic > 130 || diastolic > 80) {
                    dietRecs += '<li><strong>Reduce sodium intake:</strong> Aim for less than 1,500mg per day to help manage blood pressure.</li>';
                }
                
                if (glucose > 100) {
                    dietRecs += '<li><strong>Increase fiber:</strong> Add more whole grains, fruits and vegetables to stabilize blood sugar.</li>';
                    dietRecs += '<li><strong>Limit refined carbs:</strong> Reduce sugar and white flour products.</li>';
                }
                
                if (water < 8) {
                    dietRecs += '<li><strong>Hydration:</strong> Increase water intake to 8-10 glasses daily to support metabolic functions.</li>';
                }
                
                if (bmi < 18.5) {
                    dietRecs += '<li><strong>Increase calorie intake:</strong> Focus on nutrient-dense foods like nuts, avocados, and lean proteins.</li>';
                } else if (bmi > 25) {
                    dietRecs += '<li><strong>Portion control:</strong> Use smaller plates and be mindful of serving sizes.</li>';
                    dietRecs += '<li><strong>Reduce processed foods:</strong> Limit fast food, packaged snacks, and sugary beverages.</li>';
                }
                
                dietRecs += '</ul>';
                
                recommendationsContainer.innerHTML += `
                    <div class="recommendation-card">
                        <h4 class="recommendation-title"><i class="fas fa-utensils"></i> Diet Recommendations</h4>
                        ${dietRecs}
                    </div>
                `;
                
                // Wellness plan
                let wellnessRecs = '<strong>Wellness Plan:</strong><ul>';
                
                if (sleep < 7) {
                    wellnessRecs += '<li><strong>Sleep hygiene:</strong> Maintain consistent sleep schedule; aim for 7-8 hours nightly.</li>';
                    wellnessRecs += '<li><strong>Bedtime routine:</strong> Avoid screens 1 hour before bed, keep room dark and cool.</li>';
                }
                
                if (activity < 30) {
                    wellnessRecs += '<li><strong>Physical activity:</strong> Start with 15-20 minutes of walking daily, gradually increase to 30 minutes.</li>';
                } else {
                    wellnessRecs += '<li><strong>Physical activity:</strong> Continue 30 minutes of moderate exercise (brisk walking) 5 days/week.</li>';
                }
                
                wellnessRecs += '<li><strong>Stress management:</strong> Practice 10 minutes of meditation or deep breathing daily.</li>';
                wellnessRecs += '<li><strong>Regular monitoring:</strong> Track your health metrics daily using this platform.</li>';
                wellnessRecs += '</ul>';
                
                recommendationsContainer.innerHTML += `
                    <div class="recommendation-card">
                        <h4 class="recommendation-title"><i class="fas fa-prescription"></i> Wellness Plan</h4>
                        ${wellnessRecs}
                    </div>
                `;
                
                // Medical consultation
                let medicalRecs = '<strong>Medical Recommendations:</strong><ul>';
                let showMedical = false;
                
                if (systolic > 140 || diastolic > 90) {
                    medicalRecs += '<li><strong>Blood pressure monitoring:</strong> Check BP twice daily and log readings.</li>';
                    medicalRecs += '<li><strong>Doctor visit:</strong> Schedule appointment within 1 week for hypertension evaluation.</li>';
                    showMedical = true;
                } else if (systolic > 130 || diastolic > 80) {
                    medicalRecs += '<li><strong>Blood pressure monitoring:</strong> Check BP twice daily and log readings.</li>';
                    medicalRecs += '<li><strong>Doctor visit:</strong> Schedule appointment within 2 weeks to discuss blood pressure.</li>';
                    showMedical = true;
                }
                
                if (glucose > 125) {
                    medicalRecs += '<li><strong>Blood sugar monitoring:</strong> Check glucose levels as advised by your physician.</li>';
                    medicalRecs += '<li><strong>Doctor visit:</strong> Schedule appointment within 1 week for diabetes evaluation.</li>';
                    showMedical = true;
                } else if (glucose > 100) {
                    medicalRecs += '<li><strong>Doctor visit:</strong> Schedule appointment within 2 weeks to discuss blood sugar levels.</li>';
                    showMedical = true;
                }
                
                if (bmi < 18.5 || bmi > 30) {
                    medicalRecs += '<li><strong>Nutritional consultation:</strong> Consider meeting with a dietitian for personalized guidance.</li>';
                    showMedical = true;
                }
                
                if (symptoms.length > 0) {
                    medicalRecs += '<li><strong>Symptom monitoring:</strong> Keep track of your reported symptoms and report any worsening to your healthcare provider.</li>';
                    showMedical = true;
                }
                
                medicalRecs += '<li><strong>Medication:</strong> Continue current medications as prescribed by your physician.</li>';
                medicalRecs += '</ul>';
                
                if (showMedical) {
                    recommendationsContainer.innerHTML += `
                        <div class="recommendation-card warning">
                            <h4 class="recommendation-title"><i class="fas fa-user-injured"></i> Medical Consultation</h4>
                            ${medicalRecs}
                        </div>
                    `;
                }
            }
            
            // Helper function to generate comparison
            function generateComparison(wellnessScore, systolic, diastolic, glucose, sleep, water, previous) {
                comparisonContent.innerHTML = '';
                
                // Wellness score comparison
                const scoreDiff = wellnessScore - previous.wellnessScore;
                const scoreArrow = scoreDiff > 0 ? '<i class="fas fa-arrow-up"></i>' : (scoreDiff < 0 ? '<i class="fas fa-arrow-down"></i>' : '');
                const scoreClass = scoreDiff > 0 ? 'metric-improved' : (scoreDiff < 0 ? 'metric-worsened' : '');
                const scoreChange = scoreDiff !== 0 ? ` (was ${previous.wellnessScore})` : '';
                
                comparisonContent.innerHTML += `
                    <div class="metric-comparison">
                        <span class="metric-name">Wellness Score:</span>
                        <span class="metric-value ${scoreClass}">${wellnessScore} ${scoreArrow}${scoreChange}</span>
                    </div>
                `;
                
                // Blood pressure comparison
                const bpDiff = (systolic - previous.systolic) + (diastolic - previous.diastolic);
                const bpArrow = bpDiff < 0 ? '<i class="fas fa-arrow-down"></i>' : (bpDiff > 0 ? '<i class="fas fa-arrow-up"></i>' : '');
                const bpClass = bpDiff < 0 ? 'metric-improved' : (bpDiff > 0 ? 'metric-worsened' : '');
                const bpChange = ` <span class="metric-${bpDiff < 0 ? 'improved' : (bpDiff > 0 ? 'worsened' : '')}">(was ${previous.systolic}/${previous.diastolic})</span>`;
                
                comparisonContent.innerHTML += `
                    <div class="metric-comparison">
                        <span class="metric-name">Blood Pressure:</span>
                        <span class="metric-value">${systolic}/${diastolic} ${bpArrow}${bpChange}</span>
                    </div>
                `;
                
                // Blood sugar comparison
                const glucoseDiff = glucose - previous.glucose;
                const glucoseArrow = glucoseDiff < 0 ? '<i class="fas fa-arrow-down"></i>' : (glucoseDiff > 0 ? '<i class="fas fa-arrow-up"></i>' : '');
                const glucoseClass = glucoseDiff < 0 ? 'metric-improved' : (glucoseDiff > 0 ? 'metric-worsened' : '');
                const glucoseChange = glucoseDiff !== 0 ? ` <span class="metric-${glucoseDiff < 0 ? 'improved' : (glucoseDiff > 0 ? 'worsened' : '')}">(was ${previous.glucose} mg/dL)</span>` : '';
                
                comparisonContent.innerHTML += `
                    <div class="metric-comparison">
                        <span class="metric-name">Blood Sugar:</span>
                        <span class="metric-value ${glucoseClass}">${glucose} mg/dL ${glucoseArrow}${glucoseChange}</span>
                    </div>
                `;
                
                // Sleep comparison
                const sleepDiff = sleep - previous.sleep;
                const sleepArrow = sleepDiff > 0 ? '<i class="fas fa-arrow-up"></i>' : (sleepDiff < 0 ? '<i class="fas fa-arrow-down"></i>' : '');
                const sleepClass = sleepDiff > 0 ? 'metric-improved' : (sleepDiff < 0 ? 'metric-worsened' : '');
                const sleepChange = sleepDiff !== 0 ? ` <span class="metric-${sleepDiff > 0 ? 'improved' : (sleepDiff < 0 ? 'worsened' : '')}">(was ${previous.sleep} hours)</span>` : '';
                
                comparisonContent.innerHTML += `
                    <div class="metric-comparison">
                        <span class="metric-name">Sleep Quality:</span>
                        <span class="metric-value ${sleepClass}">${sleep} hours ${sleepArrow}${sleepChange}</span>
                    </div>
                `;
                
                // Water comparison
                const waterDiff = water - previous.water;
                const waterArrow = waterDiff > 0 ? '<i class="fas fa-arrow-up"></i>' : (waterDiff < 0 ? '<i class="fas fa-arrow-down"></i>' : '');
                const waterClass = waterDiff > 0 ? 'metric-improved' : (waterDiff < 0 ? 'metric-worsened' : '');
                const waterChange = waterDiff !== 0 ? ` <span class="metric-${waterDiff > 0 ? 'improved' : (waterDiff < 0 ? 'worsened' : '')}">(was ${previous.water} glasses)</span>` : '';
                
                comparisonContent.innerHTML += `
                    <div class="metric-comparison">
                        <span class="metric-name">Hydration:</span>
                        <span class="metric-value ${waterClass}">${water} glasses ${waterArrow}${waterChange}</span>
                    </div>
                `;
            }
            
            // Helper function to update history table
            function updateHistoryTable() {
                historyTableBody.innerHTML = '';
                
                healthHistory.forEach(entry => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${entry.date}</td>
                        <td>${entry.wellnessScore}</td>
                        <td>${entry.systolic}/${entry.diastolic}</td>
                        <td>${entry.glucose} mg/dL</td>
                        <td>${entry.sleep}</td>
                        <td>${entry.water}</td>
                        <td>${entry.weight} kg</td>
                    `;
                    historyTableBody.appendChild(row);
                });
            }
            
            // Initialize with some demo data for better UX
            if (healthHistory.length === 0) {
                setTimeout(() => {
                    document.getElementById('age').value = '45';
                    document.getElementById('height').value = '170';
                    document.getElementById('weight').value = '78';
                    document.getElementById('systolic').value = '132';
                    document.getElementById('diastolic').value = '84';
                    document.getElementById('glucose').value = '118';
                    document.getElementById('sleep').value = '7.5';
                    document.getElementById('water').value = '7';
                    document.getElementById('activity').value = '45';
                    
                    // Check some symptoms for demo
                    document.querySelectorAll('input[value="fatigue"]')[0].checked = true;
                    document.querySelectorAll('input[value="dizziness"]')[0].checked = true;
                    
                    document.getElementById('other-symptoms').value = 'Occasional mild headaches in the afternoon';
                }, 500);
            } else {
                // Update history table if data exists
                updateHistoryTable();
            }
        });
    </script>
</body>
</html>