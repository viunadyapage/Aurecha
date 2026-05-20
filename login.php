<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurecha Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow: hidden;
            position: relative;

            background:
                linear-gradient(rgba(20, 20, 20, 0.45),
                    rgba(20, 20, 20, 0.45)),
                url('assets/images/background.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .overlay {
            position: absolute;
            inset: 0;
            backdrop-filter: blur(5px);
        }

        .login-container {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 430px;

            padding: 45px 38px;
            border-radius: 32px;

            background: #EEF6EA;

            border: 3px solid #D7E9CF;

            box-shadow:
                0 10px 30px rgba(90, 120, 90, 0.15);

            text-align: center;
        }

        .brand {
            color: #5D7A60;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }

        .description {
            color: #6F806E;
            line-height: 1.9;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .description span {
            color: #4F6B52;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 22px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 10px;
            color: #5F725D;
            font-size: 14px;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 16px 18px;

            border: 2px solid #DDECD8;
            outline: none;

            border-radius: 18px;

            background: #F8FCF5;

            color: #5B6D5A;
            font-size: 14px;

            transition: 0.3s;
        }

        .input-group input::placeholder {
            color: #A1B39F;
        }

        .input-group input:focus {
            border: 2px solid #9BBC8A;
            background: white;
        }

        .login-btn {
            width: 100%;
            margin-top: 10px;

            padding: 16px;

            border: none;
            border-radius: 999px;

            background: #9BBC8A;

            color: white;

            font-size: 15px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .login-btn:hover {
            background: #7EA172;
        }

        .footer-text {
            margin-top: 26px;

            font-size: 13px;
            color: #91A08F;

            letter-spacing: 0.4px;
        }

        @media (max-width: 768px) {

            .login-container {
                padding: 35px 28px;
                border-radius: 28px;
            }

            .brand {
                font-size: 34px;
            }

            .description {
                font-size: 13px;
                line-height: 1.7;
            }

            .input-group input {
                padding: 15px;
            }

        }

        @media (max-width: 480px) {

            body {
                padding: 16px;
            }

            .login-container {
                padding: 28px 22px;
            }

            .brand {
                font-size: 30px;
            }

            .description {
                font-size: 12px;
            }

            .login-btn {
                padding: 15px;
            }

        }
    </style>
</head>

<body>

    <div class="overlay"></div>

    <div class="login-container">

        <div class="brand">
            Aurecha
        </div>

        <div class="description">
            <span>Tea never goes wrong in the morning.</span><br>
            make your day softer with a cup of aurecha
        </div>

        <form action="menu.php" method="POST">

            <div class="input-group">
                <label>Email</label>
                <input type="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

        <div class="footer-text">
            crafted by Nadya
        </div>

    </div>

</body>

</html>