<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: #ffffff;
            padding: 30px;
            width: 300px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .box h3 {
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            font-size: 14px;
        }

        .yes {
            background: #e74c3c;
            color: white;
        }

        .no {
            background: #2ecc71;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Apakah Anda yakin ingin logout?</h3>
    <button class="btn yes" onclick="logoutYes()">YES</button>
    <button class="btn no" onclick="logoutNo()">NO</button>
</div>

<script>
    function logoutYes() {
        window.location.href = "login.php";
    }

    function logoutNo() {
        window.location.href = "dashboard.php";
    }
</script>

</body>
</html>
