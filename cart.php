<?php

$cart_items = [

    [
        "name" => "OSMANTUS OOLONG TEA",
        "price" => 30000,
        "qty" => 1
    ],

    [
        "name" => "MATCHA PISTACHIO CHEESE CREAM",
        "price" => 45000,
        "qty" => 1
    ]

];

$subtotal = 0;

foreach ($cart_items as $item) {

    $subtotal += $item['price'] * $item['qty'];

}

$voucher_discount = $subtotal * 0.20;

$after_discount = $subtotal - $voucher_discount;

$tax = $after_discount * 0.10;

$total = $after_discount + $tax;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <link rel="icon" type="image/png" href="assets/images/favicon.jpg">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aurecha Cart</title>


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
            background: #F5FAF1;
            color: #586957;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;

            padding: 50px 7%;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 38px;
            color: #60755D;
            margin-bottom: 12px;
        }

        .header p {
            color: #7D8C7B;
            line-height: 1.8;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 30px;
        }

        .cart-section {
            background: #EAF5E5;
            border: 2px solid #D8E8D2;
            border-radius: 30px;
            padding: 30px;
        }

        .cart-item {
            background: #F7FCF4;
            border-radius: 24px;

            padding: 22px;

            margin-bottom: 20px;

            border: 2px solid #E0ECD9;

            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .item-info h3 {
            font-size: 16px;
            color: #5F745C;
            margin-bottom: 10px;
        }

        .item-info p {
            font-size: 14px;
            color: #829080;
        }

        .qty-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .qty-btn {
            width: 34px;
            height: 34px;

            border: none;
            border-radius: 50%;

            background: #D8E9D2;

            color: #60755D;

            cursor: pointer;

            font-size: 18px;
            font-weight: 600;
        }

        .qty-number {
            font-size: 15px;
            font-weight: 600;
            color: #60755D;
        }

        .summary-section {
            background: #EAF5E5;
            border: 2px solid #D8E8D2;
            border-radius: 30px;
            padding: 30px;
            height: fit-content;
        }

        .summary-title {
            font-size: 24px;
            color: #60755D;
            margin-bottom: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;

            font-size: 14px;
            color: #72826F;
        }

        .discount-row {
            color: #7AA26E;
        }

        .total-row {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #C9DBC2;

            font-size: 18px;
            font-weight: 600;
            color: #60755D;
        }

        .voucher-box {
            margin-bottom: 28px;

            background: #F7FCF4;

            border: 2px dashed #BFD6B6;

            border-radius: 22px;

            padding: 20px;
        }

        .voucher-box h3 {
            font-size: 15px;
            color: #60755D;
            margin-bottom: 8px;
        }

        .voucher-box p {
            font-size: 13px;
            color: #7C8C79;
            line-height: 1.8;
        }

        .voucher-code {
            margin-top: 14px;

            background: #97BB8B;
            color: white;

            width: fit-content;

            padding: 10px 16px;

            border-radius: 999px;

            font-size: 13px;
            font-weight: 600;
        }

        .delivery-box {
            margin-top: 25px;

            background: #F7FCF4;

            border-radius: 22px;

            padding: 20px;

            border: 2px solid #DFECDD;
        }

        .delivery-box h3 {
            font-size: 15px;
            color: #60755D;
            margin-bottom: 10px;
        }

        .delivery-box p {
            font-size: 13px;
            color: #80907E;
            line-height: 1.8;
        }

        .payment-title {
            margin-top: 30px;
            margin-bottom: 18px;

            font-size: 16px;
            color: #60755D;
        }

        .payment-option {
            background: #F7FCF4;

            border: 2px solid #DCE9D6;

            border-radius: 18px;

            padding: 16px;

            margin-bottom: 14px;

            display: flex;
            align-items: center;
            gap: 12px;

            cursor: pointer;
        }

        .payment-option input {
            accent-color: #87A97D;
        }

        .payment-option label {
            font-size: 14px;
            color: #687A66;
            cursor: pointer;
        }

        .checkout-btn {
            width: 100%;

            margin-top: 28px;

            padding: 16px;

            border: none;
            border-radius: 999px;

            background: #97BB8B;

            color: white;

            font-size: 15px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .checkout-btn:hover {
            background: #7FA373;
        }

        @media(max-width:900px) {

            .cart-layout {
                grid-template-columns: 1fr;
            }

        }

        @media(max-width:480px) {

            .container {
                padding: 35px 5%;
            }

            .header h1 {
                font-size: 30px;
            }

            .cart-item {
                flex-direction: column;
                align-items: flex-start;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="header">

            <h1>
                Nadya, here’s your order
            </h1>

            <p>
                please review your selected tea before continuing the payment process.
            </p>

        </div>

        <div class="cart-layout">

            <div class="cart-section">

                <?php foreach ($cart_items as $item): ?>

                    <div class="cart-item">

                        <div class="item-info">

                            <h3>
                                <?= $item['name']; ?>
                            </h3>

                            <p>
                                Rp <?= number_format($item['price'], 0, ',', '.'); ?>
                            </p>

                        </div>

                        <div class="qty-wrapper">

                            <button class="qty-btn">
                                -
                            </button>

                            <div class="qty-number">
                                <?= $item['qty']; ?>
                            </div>

                            <button class="qty-btn">
                                +
                            </button>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="summary-section">

                <div class="summary-title">
                    Order Summary
                </div>

                <div class="voucher-box">

                    <h3>
                        Voucher Applied
                    </h3>

                    <p>
                        enjoy 20% off for every calm little sip with Aurecha.
                    </p>

                    <div class="voucher-code">
                        ILOVEAURECHA
                    </div>

                </div>

                <div class="summary-row">
                    <span>Subtotal</span>

                    <span>
                        Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                    </span>
                </div>

                <div class="summary-row discount-row">
                    <span>Voucher Discount</span>

                    <span>
                        - Rp <?= number_format($voucher_discount, 0, ',', '.'); ?>
                    </span>
                </div>

                <div class="summary-row">
                    <span>PB1 Tax 10%</span>

                    <span>
                        Rp <?= number_format($tax, 0, ',', '.'); ?>
                    </span>
                </div>

                <div class="summary-row total-row">

                    <span>Total</span>

                    <span>
                        Rp <?= number_format($total, 0, ',', '.'); ?>
                    </span>

                </div>

                <div class="delivery-box">

                    <h3>
                        Estimated Preparation
                    </h3>

                    <p>
                        your order will be prepared within
                        approximately 15 — 25 minutes.
                    </p>

                </div>

                <div class="payment-title">
                    Payment Method
                </div>

                <div class="payment-option">

                    <input type="radio" name="payment" id="bank">

                    <label for="bank">
                        Bank Transfer
                    </label>

                </div>

                <div class="payment-option">

                    <input type="radio" name="payment" id="dana">

                    <label for="dana">
                        DANA E-Wallet
                    </label>

                </div>

                <div class="payment-option">

                    <input type="radio" name="payment" id="qris">

                    <label for="qris">
                        QRIS
                    </label>

                </div>

                <button class="checkout-btn" onclick="window.location.href='payment-success.php'">
                    Continue Payment
                </button>

            </div>

        </div>

    </div>

</body>

</html>