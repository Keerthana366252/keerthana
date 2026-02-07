<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = $_POST["first_name"];
    $lname = $_POST["last_name"];
    $dob   = $_POST["dob"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $addr  = $_POST["address"];

    $sql = "UPDATE users SET
            first_name='$fname',
            last_name='$lname',
            dob='$dob',
            email='$email',
            phone='$phone',
            address='$addr'
            WHERE id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Profile Updated Successfully!');
                window.location.href='profile.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>