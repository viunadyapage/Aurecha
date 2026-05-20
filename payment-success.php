<?php

$order_id = "AUR-" . rand(1000, 9999);

$status = "Pending";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Success</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;

            background: #F5FAF1;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .success-card {

            width: 100%;
            max-width: 520px;

            background: #EAF5E5;

            border: 2px solid #D6E8D0;

            border-radius: 36px;

            padding: 45px 38px;

            text-align: center;

            box-shadow:
                0 10px 30px rgba(120, 140, 120, 0.08);
        }

        .success-icon {

            width: 90px;
            height: 90px;

            margin: auto;
            margin-bottom: 28px;

            border-radius: 50%;

            background: #DDEFD6;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .success-icon .material-icons {
            font-size: 42px;
            color: #6D8769;
        }

        .success-title {
            font-size: 34px;
            color: #60755D;
            margin-bottom: 14px;
            font-weight: 700;
        }

        .success-desc {
            font-size: 14px;
            line-height: 2;
            color: #7D8D7A;

            margin-bottom: 35px;
        }

        .order-box {

            background: #F7FCF4;

            border: 2px solid #DCE9D6;

            border-radius: 26px;

            padding: 24px;

            text-align: left;

            margin-bottom: 28px;
        }

        .order-row {
            display: flex;
            justify-content: space-between;

            margin-bottom: 18px;
        }

        .order-row:last-child {
            margin-bottom: 0;
        }

        .order-label {
            font-size: 14px;
            color: #7B8A79;
        }

        .order-value {
            font-size: 14px;
            font-weight: 600;
            color: #60755D;
        }

        .status-badge {

            background: #DDEFD6;

            color: #5F785B;

            padding: 8px 14px;

            border-radius: 999px;

            font-size: 13px;
            font-weight: 600;
        }

        .track-btn {

            width: 100%;

            padding: 17px;

            border: none;
            border-radius: 999px;

            background: #97BB8B;

            color: white;

            font-size: 15px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .track-btn:hover {
            background: #7EA172;
        }

        .bottom-text {

            margin-top: 24px;

            font-size: 13px;
            color: #93A191;

            line-height: 1.8;
        }

        @media(max-width:480px) {

            .success-card {
                padding: 35px 24px;
                border-radius: 28px;
            }

            .success-title {
                font-size: 28px;
            }

            .success-desc {
                font-size: 13px;
            }

            .order-box {
                padding: 20px;
            }

        }
    </style>

</head>

<body>

    <div class="success-card">

        <div class="success-icon">

            <span class="material-icons">
                check
            </span>

        </div>

        <div class="success-title">
            Payment Successful
        </div>

        <div class="success-desc">

            your tea order has been successfully created.
            Aurecha is now preparing your calm little moments.

        </div>

        <div class="order-box">

            <div class="order-row">

                <div class="order-label">
                    Order ID
                </div>

                <div class="order-value">
                    <?= $order_id; ?>
                </div>

            </div>

            <div class="order-row">

                <div class="order-label">
                    Payment Method
                </div>

                <div class="order-value">
                    DANA E-Wallet
                </div>

            </div>

            <div class="order-row">

                <div class="order-label">
                    Estimated Time
                </div>

                <div class="order-value">
                    15 — 25 Minutes
                </div>

            </div>

            <div class="order-row">

                <div class="order-label">
                    Order Status
                </div>

                <div class="status-badge">
                    <?= $status; ?>
                </div>

            </div>

        </div>

        <button class="track-btn" onclick="window.location.href='tracking.php'">
            Track Your Order
        </button>

        <div class="bottom-text">

            brewed carefully with warmth,
            quality tea leaves,
            and calmness from Aurecha.

        </div>

    </div>

</body>

</html>