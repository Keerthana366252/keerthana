<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    echo "Not Logged In";
    exit();
}

$user_id = $_SESSION["user_id"];

$data = json_decode(file_get_contents("php://input"), true);

$age = $data["age"];
$height = $data["height"];
$weight = $data["weight"];

$systolic = $data["systolic"];
$diastolic = $data["diastolic"];
$glucose = $data["glucose"];

$sleep = $data["sleep"];
$water = $data["water"];
$activity = $data["activity"];

$bmi = $data["bmi"];
$wellness_score = $data["wellnessScore"];

$symptoms = implode(", ", $data["symptoms"]);

$sql = "INSERT INTO health_records
(user_id, age, height, weight, systolic, diastolic, glucose, sleep, water, activity, bmi, wellness_score, symptoms)
VALUES
('$user_id','$age','$height','$weight','$systolic','$diastolic','$glucose','$sleep','$water','$activity','$bmi','$wellness_score','$symptoms')";

if ($conn->query($sql)) {
    echo "Saved Successfully";
} else {
    echo "Error: " . $conn->error;
}
?>