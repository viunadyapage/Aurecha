<?php

$menu_chinese_tea = [

    [
        "name" => "GLUTINOUS GREEN MILK TEA",
        "price" => "Rp 43.000",
        "description" => "Dengan dasar teh hijau dari perkebunan teh Yunnan, teh ini memberikan aroma gandum dengan rasa yang nikmat setelah setiap tegukan."
    ],

    [
        "name" => "TIE GUAN YIN MILK TEA",
        "price" => "Rp 43.000",
        "description" => "Menggunakan teh Tie Guan Yin berkualitas sebagai ramuan utama, memberikan aroma segar dan murni dengan sentuhan aroma bunga anggrek."
    ],

    [
        "name" => "LAPSANG SOUCHONG BLACK MILK TEA",
        "price" => "Rp 45.000",
        "description" => "Kombinasi dua jenis teh hitam yang ikonik dipadu dengan susu berkualitas yang memberikan rasa manis dan aroma buah yang menyegarkan."
    ],

    [
        "name" => "OSMANTUS OOLONG TEA",
        "price" => "Rp 30.000",
        "description" => "Paduan medium-roasted Oolong dan dua varian bunga Osmantus, teh ini menyajikan manisnya aroma bunga dan rasa yang tak terlupakan."
    ]

];

$menu_matcha = [

    [
        "name" => "MATCHA PISTACHIO CHEESE CREAM",
        "price" => "Rp 45.000",
        "description" => "Minuman iced matcha latte dengan rasa kacang pistachio gurih dan topping cheese cream yang creamy."
    ],

    [
        "name" => "HOT MATCHA KYOTO",
        "price" => "Rp 25.000",
        "description" => "Premium matcha Kyoto dicampur dengan air panas untuk menghasilkan rasa matcha yang lembut."
    ],

    [
        "name" => "MILLECREPES MATCHA",
        "price" => "Rp 20.000",
        "description" => "Crepes lembut berlayer dengan cream matcha di setiap lapisannya."
    ],

    [
        "name" => "ROSE MATCHA CLOUD",
        "price" => "Rp 45.000",
        "description" => "Minuman oat milk dicampur dengan rose foam dan topping kacang roasted yang lembut."
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.jpg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aurecha Menu</title>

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
            color: #556553;
        }

        .navbar {
            width: 100%;
            padding: 24px 7%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            background: #DCEFD6;

            position: sticky;
            top: 0;
            z-index: 999;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .brand {
            font-size: 32px;
            font-weight: 700;
            color: #60755D;
        }

        .cart-button {
            position: relative;

            width: 52px;
            height: 52px;

            border-radius: 50%;

            background: #F2FAED;

            display: flex;
            justify-content: center;
            align-items: center;

            border: 2px solid #CDE3C7;

            cursor: pointer;
        }

        .cart-button .material-icons {
            font-size: 24px;
            color: #6D8769;
        }

        .cart-count {
            position: absolute;

            top: -5px;
            right: -5px;

            width: 24px;
            height: 24px;

            border-radius: 50%;

            background: #8CAF81;
            color: white;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 12px;
            font-weight: 600;
        }

        .hero {
            padding: 80px 7% 40px;
            text-align: center;
        }

        .hero h1 {
            font-size: 50px;
            color: #5F765B;
            margin-bottom: 18px;
        }

        .hero p {
            max-width: 720px;
            margin: auto;

            line-height: 2;
            color: #7B8B78;
            font-size: 15px;
        }

        .section-title {
            padding: 10px 7%;
            font-size: 30px;
            color: #62795F;
            margin-top: 20px;
        }

        .menu-grid {
            padding: 30px 7% 80px;

            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }

        .menu-card {
            background: #EAF5E5;

            padding: 28px;

            border-radius: 28px;

            border: 2px solid #D5E7CF;

            transition: 0.3s;

            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-4px);
        }

        .menu-name {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.6;

            color: #566C53;

            margin-bottom: 14px;
        }

        .menu-price {
            font-size: 15px;
            color: #7A8B76;

            margin-bottom: 18px;
        }

        .menu-description {
            font-size: 13px;
            line-height: 2;
            color: #7C8C79;
            flex-grow: 1;
            margin-bottom: 26px;
        }

        .add-btn {
            width: 100%;

            padding: 15px;

            border: none;
            border-radius: 999px;

            background: #97BB8B;

            color: white;

            font-size: 14px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #7EA172;
        }

        @media(max-width:768px) {

            .hero h1 {
                font-size: 38px;
            }

            .section-title {
                font-size: 24px;
            }

        }

        @media(max-width:480px) {

            .navbar {
                padding: 20px 5%;
            }

            .brand {
                font-size: 26px;
            }

            .hero {
                padding: 60px 5% 30px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 14px;
                line-height: 1.9;
            }

            .menu-grid {
                padding: 25px 5% 70px;
            }

        }
    </style>

</head>

<body>

    <div class="navbar">

        <div class="brand-wrapper">

            <div class="brand">
                Aurecha
            </div>

        </div>

        <div class="cart-button" onclick="window.location.href='cart.php'">

            <span class="material-icons">
                shopping_bag
            </span>

            <div class="cart-count" id="cart-count">
                0
            </div>

        </div>

    </div>

    <div class="hero">

        <h1>
            yearning for tea
        </h1>

        <p>
            every cup of aurecha is carefully brewed
            to accompany your calm little moments.
            from chinese tea traditions to soft matcha creations,
            we serve warmth in every sip.
        </p>

    </div>

    <div class="section-title">
        Chinese Tea Series
    </div>

    <div class="menu-grid">

        <?php foreach ($menu_chinese_tea as $menu): ?>

            <div class="menu-card">

                <div class="menu-name">
                    <?= $menu['name']; ?>
                </div>

                <div class="menu-price">
                    <?= $menu['price']; ?>
                </div>

                <div class="menu-description">
                    <?= $menu['description']; ?>
                </div>

                <button class="add-btn" onclick="addToCart()">
                    Add to Cart
                </button>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="section-title">
        Matcha Series
    </div>

    <div class="menu-grid">

        <?php foreach ($menu_matcha as $menu): ?>

            <div class="menu-card">

                <div class="menu-name">
                    <?= $menu['name']; ?>
                </div>

                <div class="menu-price">
                    <?= $menu['price']; ?>
                </div>

                <div class="menu-description">
                    <?= $menu['description']; ?>
                </div>

                <button class="add-btn" onclick="addToCart()">
                    Add to Cart
                </button>

            </div>

        <?php endforeach; ?>

    </div>

    <script>

        let count = 0;

        function addToCart() {

            count++;

            document.getElementById('cart-count').innerText = count;

        }

    </script>

</body>

</html>