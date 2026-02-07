<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>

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

        .login-box {
            background-color: #e3f2fd;
            width: 350px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #0d47a1;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #90caf9;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #0d47a1;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1565c0;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Log In</h2>

    <form id="loginForm">
        <label>Email</label>
        <input type="text" id="email" name="email" placeholder="Enter email" required>

        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>

        <div class="error" id="errorMsg"></div>

        <button type="submit">Submit</button>
    </form>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault(); // prevent default form submission

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const errorMsg = document.getElementById("errorMsg");

    // Basic client-side validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errorMsg.innerText = "Invalid email format";
        return;
    }
    if (password.length < 6) {
        errorMsg.innerText = "Password must be at least 6 characters";
        return;
    }

    errorMsg.innerText = "";

    // AJAX request to login_action.php
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "login_action.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        if (this.status === 200) {
            const response = this.responseText.trim();

            if (response === "success") {
                // Redirect to dashboard on successful login
                window.location.href = "dashboard.php";
            } else {
                errorMsg.innerText = response;
            }
        } else {
            errorMsg.innerText = "Server error. Please try again.";
        }
    };

    xhr.send(`email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`);
});
</script>

</body>
</html>
