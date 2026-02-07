<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST["first_name"]);
    $last_name = mysqli_real_escape_string($conn, $_POST["last_name"]);
    $dob = $_POST["dob"];
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $country_code = $_POST["country_code"];
    $phone = $_POST["phone"];
    $address = mysqli_real_escape_string($conn, $_POST["address"]);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "Email already exists";
        exit;
    }

    // Insert user
    $sql = "INSERT INTO users (first_name, last_name, dob, email, password, country_code, phone, address) 
            VALUES ('$first_name', '$last_name', '$dob', '$email', '$password', '$country_code', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION["user_id"] = mysqli_insert_id($conn); // store user id
        echo "success"; // AJAX will detect this
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
