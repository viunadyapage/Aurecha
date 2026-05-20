<?php

require_once __DIR__ . '/patterns/State/PendingState.php';
require_once __DIR__ . '/patterns/State/ProcessedState.php';
require_once __DIR__ . '/patterns/State/DeliveredState.php';
require_once __DIR__ . '/patterns/State/CompletedState.php';

require_once __DIR__ . '/patterns/Observer/CustomerNotification.php';
require_once __DIR__ . '/patterns/Observer/OrderSubject.php';

$currentState = new PendingState();

$status = $currentState->getStatus();

$orderSubject = new OrderSubject();

$customer = new CustomerNotification();

$orderSubject->attach($customer);

$orderSubject->notify("Your order status is now: " . $status);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Order</title>

    <link rel="icon" type="image/png" href="assets/images/favicon.jpg">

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
            background: #F5FAF1;

            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .tracking-card {

            width: 100%;
            max-width: 680px;

            background: #EAF5E5;

            border: 2px solid #D6E8D0;

            border-radius: 36px;

            padding: 45px;

            box-shadow:
                0 10px 30px rgba(100, 120, 100, 0.08);
        }

        .title {

            text-align: center;

            font-size: 38px;

            color: #60755D;

            margin-bottom: 14px;
        }

        .description {

            text-align: center;

            color: #7C8C79;

            line-height: 2;

            margin-bottom: 45px;

            font-size: 14px;
        }

        .timeline {

            position: relative;
        }

        .timeline::before {

            content: '';

            position: absolute;

            left: 19px;
            top: 0;

            width: 3px;
            height: 100%;

            background: #C9DBC2;
        }

        .timeline-item {

            position: relative;

            padding-left: 65px;

            margin-bottom: 40px;

            opacity: 0.5;

            transition: 0.5s;
        }

        .timeline-item.active {
            opacity: 1;
        }

        .circle {

            position: absolute;

            left: 0;
            top: 0;

            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: #D6E8D0;

            border: 3px solid #B7CEAF;

            transition: 0.5s;
        }

        .active .circle {

            background: #97BB8B;

            border-color: #97BB8B;
        }

        .timeline-title {

            font-size: 18px;
            font-weight: 600;

            color: #60755D;

            margin-bottom: 8px;
        }

        .timeline-desc {

            font-size: 14px;

            line-height: 1.9;

            color: #7C8C79;
        }

        .status-box {

            margin-top: 22px;

            background: #F7FCF4;

            border-radius: 24px;

            padding: 22px;

            border: 2px dashed #CFE2C8;

            text-align: center;
        }

        .status-box h3 {

            color: #60755D;

            margin-bottom: 12px;

            font-size: 18px;
        }

        .status-box p {

            color: #7D8C7B;

            font-size: 14px;

            line-height: 1.8;
        }

        @media(max-width:480px) {

            .tracking-card {
                padding: 35px 24px;
                border-radius: 28px;
            }

            .title {
                font-size: 30px;
            }

            .description {
                font-size: 13px;
            }

            .timeline-title {
                font-size: 16px;
            }

            .timeline-desc {
                font-size: 13px;
            }

        }
    </style>

</head>

<body>

    <div class="tracking-card">

        <div class="title">
            Order Tracking
        </div>

        <div class="description">

            your tea is currently on its journey.
            thank you for waiting warmly with Aurecha.

        </div>

        <div class="timeline">

            <div class="timeline-item active" id="pending">

                <div class="circle"></div>

                <div class="timeline-title">
                    Pending
                </div>

                <div class="timeline-desc">
                    your payment has been successfully received.
                </div>

            </div>

            <div class="timeline-item" id="processed">

                <div class="circle"></div>

                <div class="timeline-title">
                    Diproses
                </div>

                <div class="timeline-desc">
                    Aurecha is currently preparing your order.
                </div>

            </div>

            <div class="timeline-item" id="delivered">

                <div class="circle"></div>

                <div class="timeline-title">
                    Dikirim
                </div>

                <div class="timeline-desc">
                    your tea is currently on delivery.
                </div>

            </div>

            <div class="timeline-item" id="completed">

                <div class="circle"></div>

                <div class="timeline-title">
                    Selesai
                </div>

                <div class="timeline-desc">
                    your order has been completed successfully.
                </div>

            </div>

        </div>

        <div class="status-box">

            <h3>
                Current Status
            </h3>

            <p id="current-status">
                <?= $status; ?>
            </p>

        </div>

        <div class="status-box">

            <h3>
                Notification
            </h3>

            <p id="notification-text">
                <?= $customer->notification; ?>
            </p>

        </div>

    </div>

    <script>

        const states = [

            {
                id: "pending",
                status: "Pending",
                notification: "Your order is waiting for confirmation."
            },

            {
                id: "processed",
                status: "Diproses",
                notification: "Aurecha is preparing your tea."
            },

            {
                id: "delivered",
                status: "Dikirim",
                notification: "Your order is currently on delivery."
            },

            {
                id: "completed",
                status: "Selesai",
                notification: "Your order has been completed successfully."
            }

        ];

        let current = 1;

        function updateTracking() {

            if (current >= states.length) {
                return;
            }

            const state = states[current];

            document
                .getElementById(state.id)
                .classList.add("active");

            document
                .getElementById("current-status")
                .innerText = state.status;

            document
                .getElementById("notification-text")
                .innerText = state.notification;

            current++;

        }

        setInterval(updateTracking, 3000);

    </script>

</body>

</html>