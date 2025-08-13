<?php
session_start();

// Start the session
// Check if the add to cart button is clicked
if (isset($_POST["add_to_cart"])) {
  
    // Get the product ID from the form
    $product_id = $_POST["product_id"];
  
    // Get the product quantity from the form
    $product_quantity = $_POST["product_quantity"];

    // Initialize the cart session variable
    // if it does not exist
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
        header("location:cart.php");
    }

    // Add the product and quantity to the cart
    $_SESSION["cart"][$product_id] = $product_quantity;
    header("location:cart.php");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>MB Hardware</title>
        <style>
            html, body {
                height: 100%;
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
            }

            body {
                background-color: #fff7f7;
                color: #191970;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 2rem;
            border-bottom: 1px solid #ddd;
        }

        .MB{
                    margin: 0px 15px 0px 0px;
        }
        .left-header {
            display: flex;
            align-items: center;
        }

        .logo {
            font-weight: bold;
            margin-right: 2rem;
            padding-bottom: -0.08rem;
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

  main {
    flex: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
  }

  section {
    margin-bottom: 20px;
  }

  h2 {
    font-size: 32px;
    margin-top: 0;
  }

  ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
  }

  li {
    margin-right: 20px;
    margin-bottom: 20px;
    flex-basis: calc(33.33% - 20px);
  }

  h3 {
    font-size: 24px;
    margin-top: 0;
  }

  .image{
    max-width: 200px;
    height: 200px;
    border: 2px solid black;
    margin-bottom: 10px;
  }

  button {
    background-color: #333;
    color: #fff;
    border: none;
    padding: 10px;
    cursor: pointer;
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
            <img class="MB" src="images/MB.png" width="50px" alt="" class="logo-icon">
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
            <section>
                <h2>Products</h2>
                <ul>
                    <li>
                        <h3 >Nut-Bolt</h3>
                        <img class="image" src="images/nut.jpg" 
                               alt="Product 1">
                        <p>Steel nut-bolt of 6-12 mm size</p>
                        <p><span>$5</span></p>

                        <form method="post" action="shop.php">
                            <input type="hidden" 
                                   name="product_id" 
                                   value="1">
                            <label for="product1_quantity">
                                  Quantity:
                            </label>
                            <input type="number"
                                   id="product1_quantity" 
                                   name="product_quantity" 
                                   value="" 
                                   min="0" 
                                   max="10">
                            <button type="submit" 
                                      name="add_to_cart">
                                Add to Cart</button>
                        </form>
                    </li>
                    <li>
                        <h3>Screw-Driver</h3>
                        <img class="image" src="images/driver.jpg" 
                             alt="Product 2">
                        <p>Screw driver Kit (Set of 8)</p>
                        <p>
                            <span>$10</span>
                        </p>

                        <form method="post" action="shop.php">
                            <input type="hidden" 
                                   name="product_id" 
                                   value="2">
                            <label for="product2_quantity">
                                  Quantity:
                            </label>
                            <input type="number" 
                                   id="product2_quantity" 
                                   name="product_quantity" 
                                   value="" 
                                   min="0" 
                                   max="10">
                            <button type="submit" 
                                    name="add_to_cart">
                                Add to Cart
                           </button>
                        </form>
                    </li>
                    <li>
                        <h3>Plier</h3>
                        <img class="image" src="images/plier.webp" 
                             alt="Product 3">
                        <p>Cutting Plier 7.18 inch</p>
                        <p>
                              <span>$7</span>
                        </p>

                        <form method="post" action="shop.php">
                            <input type="hidden" 
                                   name="product_id" 
                                   value="3">
                            <label for="product3_quantity">
                                  Quantity:
                            </label>
                            <input type="number" 
                                   id="product3_quantity" 
                                   name="product_quantity" 
                                   value="" 
                                   min="0" 
                                   max="10">
                            <button type="submit" 
                                    name="add_to_cart">
                                Add to Cart
                            </button>
                        </form>
                    </li>
                              
                    <!-- Add forms for the other products here -->
                </ul>
            </section>
        </main>
        <footer>
            <p>&copy; 2025 MB Hardware Web Application</p>
        </footer>
        <script src="shop.php"></script>
    </body>
</html>