<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Store</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff7f8;
        }

        main {
            flex: 1;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 2rem;
            border-bottom: 1px solid #ddd;
        }

        .left-header {
            display: flex;
            align-items: center;
        }

        .logo {
            font-weight: bold;
            margin-right: 2rem;
            font-size: 1.7em;
            color: #191970;
        }

        .logo-icon {
            margin-right: 15px;
        }

        nav a {
            margin-right: 1.5rem;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            font-size: 1em;
            position: relative;
            transition: color 0.03s ease;
        }

        nav a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -13px;
            width: 100%;
            height: 4px;
            background-color: #191970;
            transform: scaleX(0);
            transition: transform 0.03s ease;
        }

        nav a:hover {
            color: #191970;
        }

        nav a:hover::after {
            transform: scaleX(1);
        }

        nav a.active {
            color: #191970;
        }

        nav a.active::after {
            transform: scaleX(1);
        }

        .help-btn {
            background: #f66616;
            color: #fff;
            padding: 0.5rem 2.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .help-btn:hover {
            background-color: #191970;
        }


        .hero {
            display: flex;
            justify-content: center;
            /* bring center */
            align-items: center;
            gap: 140px;
            /* reduce space between text & image */
            padding: 40px 60px;
            /* reduce outer padding */
        }


        .hero-text {
            max-width: 500px;
        }

        .hero-text h1 {
            font-size: 48px;
            color: #1e1e1e;
        }

        .hero-text h3 {
            font-size: 24px;
            color: #333;
            margin-top: 10px;
        }

        .hero-text p {
            margin: 20px 0;
            color: #666;
            line-height: 1.6;
        }

        .shop-btn {
            background: #f66616;
            color: #fff;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(255, 79, 124, 0.4);
            /* 🔥 Added shadow */
            transition: all 0.3s ease;
        }

        .shop-btn:hover {
            background: #191970;
            box-shadow: 0 10px 24px rgba(238, 61, 106, 0.6);
            /* Slightly more intense on hover */
        }


        .hero-image {
            position: relative;
            width: 500px;
            height: auto;
        }


        .bag {
            position: absolute;
            width: 30vw;
            top: -120px;
        }

        @media only screen and (max-width: 768px) {
            .bag {
                width: 40vw;
                right: -5vh;
            }

            .hero-text h1 {
                font-size: 40px;
                color: #1e1e1e;
            }

            header {
                padding: 0.8rem 1.8rem;
            }

            nav a {
                font-size: 0.8em;
                margin-right: 1rem;
            }

            nav a::after {
                height: 2px;
                bottom: -10px;
            }

            .logo {
                font-size: 1.3em;
                margin-right: 1rem;
            }

            .logo-icon {
                width: 37px;
            }

            .help-btn {
                padding: 0.4rem 2rem;
                font-size: 0.8rem;
            }
        }

        @media only screen and (max-width: 540px) {
            header {
                padding: 0.6rem 1.2rem;
            }

            nav a {
                font-size: 0.6em;
                margin-right: 0.4rem;
            }

            nav a::after {
                height: 2px;
                bottom: -10px;
            }

            .logo {
                font-size: 1em;
                margin-right: 0.6rem;
            }

            .logo-icon {
                width: 25px;
                margin: 0.1rem;
            }

            .help-btn {
                padding: 0.3rem 1rem;
                font-size: 0.6rem;
            }

            .hero {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 30px;
                padding: 20px;
            }

            .hero-image {
                position: static;
                width: 100%;
                display: flex;
                justify-content: center;
            }

            .bag {
                width: 60vw;
                position: static;
                top: unset;
            }

        }

        footer {
            background-color: #191970;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    
    <header>

        <div class="left-header">
            <img src="images/MB.png" width="50px" alt="" class="logo-icon">
            <div class="logo">M.B Hardware</div>
            <nav>
                <a href="index.php">Home</a>
                <a href="shop.php">Shop</a>
                <a href="cart.php">Cart</a>
                <a href="contact.php">ContactUs</a>
            </nav>
        </div>

        <a href="logout.php" class="help-btn">Log Out</a>

    </header>

    <main>
        <section class="hero">
            <div class="hero-text">
                <h1>The Right Tool</h1>
                <h3>Right Now, Right Here</h3>
                <p>
                    Empowering your home improvement dreams with the right  tools and supplies. Whether you're a seasoned pro
                    or tackling your first DIY project, this shop is here to    equip you for success.
                </p>
                <a href="shop.php" class="shop-btn">Shop Now</a>
            </div>

            <div class="hero-image">
                <img src="images/bolt.png" alt="Bag 1" class="bag bag1" />
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 MB Hardware Web Application</p>
    </footer>  

</body>

</html>