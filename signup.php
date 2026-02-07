<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Page</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #b3e5fc, #0d47a1);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #e3f2fd;
            width: 420px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #0d47a1;
        }

        label {
            margin-top: 10px;
            display: block;
            color: #0d47a1;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #90caf9;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #0d47a1;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1565c0;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 3px;
        }

        .success {
            color: green;
            font-size: 14px;
            margin-top: 5px;
        }

        .phone-row {
            display: flex;
            gap: 10px;
        }

        .eye {
            cursor: pointer;
            font-size: 18px;
            float: right;
            margin-top: -28px;
            margin-right: 8px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Signup Details</h2>

    <form id="signupForm">
        <label>First Name</label>
        <input type="text" id="fname" name="first_name" required>

        <label>Last Name</label>
        <input type="text" id="lname" name="last_name" required>

        <label>Date of Birth</label>
        <input type="date" id="dob" name="dob" required onchange="validateDOB()">
        <div class="error" id="dobError"></div>

        <label>Email</label>
        <input type="email" id="email" name="email" required oninput="validateEmail()">
        <div class="error" id="emailError"></div>
        <div class="success" id="emailSuccess"></div>

        <label>Password</label>
        <input type="password" id="password" name="password" required oninput="validatePassword()">
        <span class="eye" onclick="togglePassword()">show</span>

        <label>Confirm Password</label>
        <input type="password" id="confirmPassword" required oninput="validatePassword()">

        <div class="error" id="passwordError"></div>
        <div class="success" id="passwordSuccess"></div>

        <label>Phone Number</label>
        <div class="phone-row">
            <select id="countryCode" name="country_code">
                <option value="+91">🇮🇳 +91 (India)</option>
                <option value="+1">🇺🇸 +1 (USA)</option>
                <option value="+44">🇬🇧 +44 (UK)</option>
            </select>
            <input type="text" id="phone" name="phone" maxlength="10" required oninput="validatePhone()">
        </div>
        <div class="error" id="phoneError"></div>

        <label>Home Address</label>
        <textarea id="address" name="address" required></textarea>

        <div class="error" id="formError"></div>

        <button type="submit">Submit</button>
    </form>
</div>

<script>
let passwordVerified = false;

function validateDOB() {
    const dob = document.getElementById("dob").value;
    const error = document.getElementById("dobError");
    if (new Date(dob) > new Date()) {
        error.innerText = "Date of birth cannot be in the future";
    } else {
        error.innerText = "";
    }
}

function validateEmail() {
    const email = document.getElementById("email").value;
    const error = document.getElementById("emailError");
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    document.getElementById("emailSuccess").innerText = "";
    error.innerText = regex.test(email) ? "" : "Invalid email format";
}

function validatePassword() {
    const pass = document.getElementById("password").value;
    const confirm = document.getElementById("confirmPassword").value;
    const error = document.getElementById("passwordError");
    const success = document.getElementById("passwordSuccess");

    passwordVerified = false;
    error.innerText = "";
    success.innerText = "";

    if (pass.length < 6) {
        error.innerText = "Password must be at least 6 characters";
        return;
    }

    if (pass !== confirm) {
        error.innerText = "Passwords do not match";
        return;
    }

    passwordVerified = true;
    success.innerText = "Password verified";
}

function togglePassword() {
    const p1 = document.getElementById("password");
    const p2 = document.getElementById("confirmPassword");
    p1.type = p2.type = (p1.type === "password") ? "text" : "password";
}

function validatePhone() {
    const phone = document.getElementById("phone").value;
    const error = document.getElementById("phoneError");
    if (!/^\d*$/.test(phone)) error.innerText = "Invalid characters entered";
    else if (phone.length !== 10) error.innerText = "Phone number must be exactly 10 digits";
    else error.innerText = "";
}

// AJAX submission
document.getElementById("signupForm").addEventListener("submit", function(e) {
    e.preventDefault();

    if (!passwordVerified) {
        alert("Please fix password errors");
        return;
    }

    const formData = new FormData(this);
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "signup_action.php", true);

    xhr.onload = function() {
        const response = this.responseText.trim();
        if (this.status === 200) {
            if (response === "success") {
                window.location.href = "dashboard.php";
            } else {
                document.getElementById("formError").innerText = response;
            }
        } else {
            document.getElementById("formError").innerText = "Server error. Try again.";
        }
    };

    xhr.send(formData);
});
</script>

</body>
</html>
