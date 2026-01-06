<?php
session_start();
include 'koneksi.php';

// Jika sudah login, redirect ke dashboard
/*if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}*/
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Koperasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        h2 {
            text-align: center;
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.8em;
        }

        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 35px;
            font-size: 0.95em;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95em;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 1.3em;
            user-select: none;
            transition: all 0.3s ease;
        }

        .toggle-password:hover {
            transform: translateY(-50%) scale(1.1);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        button:active:not(:disabled) {
            transform: translateY(0);
        }

        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .info-box {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 0.85em;
            color: #666;
            text-align: center;
        }

        /* Custom Alert Styles */
        .custom-alert {
            position: fixed;
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            transition: top 0.4s ease;
            border-radius: 15px;
            min-width: 300px;
            max-width: 500px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.4s ease;
        }

        .custom-alert.show {
            top: 20px;
        }

        @keyframes slideDown {
            from {
                top: -100px;
                opacity: 0;
            }
            to {
                top: 20px;
                opacity: 1;
            }
        }

        .alert-content {
            display: flex;
            align-items: flex-end;
            gap: 15px;
            padding: 7px 20px 16px;
        }

        .alert-icon {
            font-size: 1.5em;
            font-weight: bold;
            flex-shrink: 0;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .alert-message {
            font-size: 0.95em;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 1.2em;
            cursor: pointer;
            padding: 5px;
            transition: transform 0.2s ease;
            width: auto;
        }

        .alert-close:hover {
            transform: scale(1.2);
        }

        /* Success Alert */
        .alert-success {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .alert-success .alert-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .alert-success .alert-close {
            color: white;
        }

        /* Error Alert */
        .alert-error {
            background: linear-gradient(135deg, #f44336 0%, #e53935 100%);
            color: white;
        }

        .alert-error .alert-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .alert-error .alert-close {
            color: white;
        }

        /* Info Alert */
        .alert-info {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
        }

        .alert-info .alert-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .alert-info .alert-close {
            color: white;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }

            h2 {
                font-size: 1.5em;
            }

            .logo-circle {
                width: 70px;
                height: 70px;
                font-size: 2em;
            }

            .custom-alert {
                min-width: 280px;
                max-width: 90vw;
            }

            .alert-content {
                padding: 14px 16px;
            }

            .alert-message {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo">
        <div class="logo-circle">K</div>
        <h2>Login Admin</h2>
        <p class="subtitle">Sistem Koperasi Dukuh</p>
    </div>

    <form id="loginForm" method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Masukkan username" autofocus>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required placeholder="Masukkan password">
                <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="info-box">
        Silakan login menggunakan akun admin yang telah terdaftar
    </div>
</div>

<script>
function togglePassword() {
    let pass = document.getElementById("password");
    let toggle = document.querySelector(".toggle-password");
    
    if (pass.type === "password") {
        pass.type = "text";
        toggle.textContent = "🙈";
    } else {
        pass.type = "password";
        toggle.textContent = "👁";
    }
}

// Handle form submission with AJAX
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();
    
    const username = document.querySelector('input[name="username"]').value;
    const password = document.querySelector('input[name="password"]').value;
    
    // Disable button saat proses
    const button = document.querySelector("button");
    const originalText = button.textContent;
    button.disabled = true;
    button.textContent = "Sedang memproses...";
    
    // Send AJAX request
    fetch("cek_login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "username=" + encodeURIComponent(username) + "&password=" + encodeURIComponent(password)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message and redirect
            showAlert("Selamat datang! Redirecting...", "success", () => {
                window.location.href = "dashboard.php";
            });
        } else {
            // Show error message
            showAlert(data.message, "error");
            button.disabled = false;
            button.textContent = originalText;
        }
    })
    .catch(error => {
        showAlert("Terjadi kesalahan: " + error, "error");
        button.disabled = false;
        button.textContent = originalText;
    });
});

// Custom alert function with CSS styling
function showAlert(message, type = "info", callback = null) {
    const alertContainer = document.createElement("div");
    alertContainer.className = `custom-alert alert-${type}`;
    alertContainer.innerHTML = `
        <div class="alert-content">
            <div class="alert-icon">${getAlertIcon(type)}</div>
            <div class="alert-message">${message}</div>
            <button class="alert-close" onclick="this.parentElement.parentElement.remove()">✕</button>
        </div>
    `;
    
    document.body.insertBefore(alertContainer, document.body.firstChild);
    
    if (type === "success") {
        setTimeout(() => {
            alertContainer.classList.add("show");
            if (callback) {
                setTimeout(callback, 1500);
            }
        }, 100);
    } else {
        setTimeout(() => {
            alertContainer.classList.add("show");
        }, 100);
    }
}

function getAlertIcon(type) {
    const icons = {
        success: "✓",
        error: "✕",
        info: "ℹ"
    };
    return icons[type] || icons.info;
}
</script>

</body>
</html>