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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0d47a1, #b3e5fc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-container {
            background-color: #0a2f63;
            padding: 30px;
            border-radius: 14px;
            width: 420px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .profile-container h2 {
            text-align: center;
            color: #e3f2fd;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            color: #bbdefb;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 7px;
            border: none;
            outline: none;
            font-size: 14px;
            background-color: #e3f2fd;
            color: #0a2f63;
        }

        textarea {
            resize: none;
            height: 75px;
        }

        .error {
            color: #ff5252;
            font-size: 13px;
            margin-top: 4px;
        }

        .save-btn {
            width: 100%;
            padding: 12px;
            background-color: #1e88e5;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 18px;
        }

        .save-btn:hover {
            background-color: #1565c0;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="profile-container">
    <h2>Edit Profile</h2>

    <!-- ✅ Form Connected to profile_update.php -->
    <form method="POST" action="profile_update.php" onsubmit="return submitForm()">

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name"
                   value="<?php echo $user['first_name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name"
                   value="<?php echo $user['last_name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" id="dob" name="dob"
                   value="<?php echo $user['dob']; ?>"
                   required onchange="validateDOB()">
            <div class="error" id="dobError"></div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo $user['email']; ?>"
                   required oninput="validateEmail()">
            <div class="error" id="emailError"></div>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" id="phone" name="phone"
                   value="<?php echo $user['phone']; ?>"
                   maxlength="10"
                   required oninput="validatePhone()">
            <div class="error" id="phoneError"></div>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" required><?php echo $user['address']; ?></textarea>
        </div>

        <button class="save-btn" type="submit">Save</button>

        <a class="back-btn" href="dashboard.php">⬅ Back to Dashboard</a>
    </form>
</div>

<script>
function validateDOB() {
    const dob = document.getElementById("dob").value;
    const error = document.getElementById("dobError");

    if (new Date(dob) > new Date()) {
        error.innerText = "Date of birth cannot be in the future";
        return false;
    } else {
        error.innerText = "";
        return true;
    }
}

function validateEmail() {
    const email = document.getElementById("email").value;
    const error = document.getElementById("emailError");
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!regex.test(email)) {
        error.innerText = "Invalid email format";
        return false;
    } else {
        error.innerText = "";
        return true;
    }
}

function validatePhone() {
    const phone = document.getElementById("phone").value;
    const error = document.getElementById("phoneError");

    if (!/^\d*$/.test(phone)) {
        error.innerText = "Only numbers allowed";
        return false;
    } else if (phone.length !== 10) {
        error.innerText = "Phone number must be exactly 10 digits";
        return false;
    } else {
        error.innerText = "";
        return true;
    }
}

function submitForm() {
    if (!validateDOB() || !validateEmail() || !validatePhone()) {
        alert("Please fix errors before saving");
        return false;
    }
    return true;
}
</script>

</body>
</html>