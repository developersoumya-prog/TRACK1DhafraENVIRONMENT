<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/svg+xml"
href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%23174b38'/%3E%3Cpath d='M50 78V43M50 55C25 55 20 35 22 20C43 20 55 32 50 55ZM50 47C51 25 67 15 83 17C83 37 70 49 50 47Z' fill='%23ffffff'/%3E%3C/svg%3E">
    <title>Admin Login | Dhafra Environmental Sentinel</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #edf2ed;
            font-family: Arial, sans-serif;
            color: #26372c;
        }

        .login-card {
            width: 90%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        h1 {
            color: #174b38;
            font-size: 25px;
            margin-bottom: 8px;
        }

        p {
            color: #68766d;
            line-height: 1.5;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd6ce;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #23734e;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:disabled { opacity: .6; }

        #message {
            margin-top: 18px;
            padding: 12px;
            border-radius: 6px;
            display: none;
        }

        .error {
            display: block !important;
            background: #fde9e7;
            color: #a12b25;
        }

        .success {
            display: block !important;
            background: #e4f5e9;
            color: #176337;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h1>Administrator Login</h1>

    <p>Dhafra Environmental Sentinel</p>

    <form id="loginForm">

        <label for="email">Email Address</label>
        <input type="email" id="email" required
               placeholder="Administrator email">

        <label for="password">Password</label>
        <input type="password" id="password" required
               placeholder="Enter your password">

        <button type="submit" id="loginButton">
            Login
        </button>

    </form>

    <div id="message" role="status" aria-live="polite"></div>

</div>

<script>
const form = document.getElementById('loginForm');
const message = document.getElementById('message');
const loginButton = document.getElementById('loginButton');

form.addEventListener('submit', async function(event) {

    event.preventDefault();

    message.className = '';
    message.style.display = 'none';

    loginButton.disabled = true;
    loginButton.textContent = 'Logging in...';

    try {

        const response = await fetch('../api/admin/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                email: document.getElementById('email').value.trim(),
                password: document.getElementById('password').value
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Login failed.');
        }

        message.textContent = 'Login successful. Opening dashboard...';
        message.className = 'success';

        window.location.href = 'dashboard.php';

    } catch (error) {

        message.textContent = error.message;
        message.className = 'error';

    } finally {

        loginButton.disabled = false;
        loginButton.textContent = 'Login';

    }

});
</script>

</body>
</html>