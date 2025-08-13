<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff7f8;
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
            padding-top: .7rem;
            border-radius: 8px;
            border: none;
            font-weight: 550;
            font-size: 0.97rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .help-btn:hover {
            background-color: #191970;
        }
        @media only screen and (max-width: 768px) {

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
</body>
</html>
