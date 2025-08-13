<!DOCTYPE html>
<html>

<head>
    <title>Shopping Cart</title>

</head>
<style>
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    body {
        background-color: #fff7f7;
    }
    main {
        flex: 1;
    }
    header{
        background-color:#fff7f8;
    }
    nav, main, footer {
        background-color: #fff7f8;
    } 
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 2rem;
    }
    th, td {
        text-align: left;
        padding-left: 6rem;
        padding-right: 5rem;
    }
    th {
        background-color: #fff7f7;
    }
    tr:nth-child(even) {
        background-color: #fff7f7;
    }
    footer {
        background-color: #191970;
        color: #ffffff;
        padding: 20px;
        text-align: center;
    }
    
    .check {
    display: inline-block;              /* Makes it behave like a block */
    background: #f66616;
    color: #fff;
    padding: 0.5rem 2.5rem;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-top: 30px;                   /* Push it below the table */
    margin-left: 6rem;                  /* Align left like table */
    text-decoration: none;              /* Remove link underline */
}

    
</style>

<body>

    <?php 
        session_start();
        include 'header.php';
    ?>

    <main>
        <section>
            <table>
                <tr>
                    <th>Product Name </th>
                    <th>Quantity </th>
                    <th>Price </th>
                    <th>Total </th>
                </tr>

                <?php
                    $servername = "localhost:3306";
                    $username = "root";
                    $password = "";
                    $dbname = "shp";

                    // Create connection
                    $conn = 
                        new mysqli($servername, $username, $password, $dbname);

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $total = 0;

                    // Loop through items in cart and display in table
                    if (isset($_SESSION['cart']) && is_array($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                        foreach ($_SESSION['cart'] as $product_id => $quantity) {
                            $sql = "SELECT * FROM products WHERE id = $product_id";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $name = $row['name'];
                                $price = $row['price'];
                                $item_total = (int)$quantity * (float)$price;
                                $total += $item_total;

                                echo "<tr>";
                                echo "<td>$name</td>";
                                echo "<td>$quantity</td>";
                                echo "<td>$price $</td>";
                                echo "<td>$item_total $</td>";
                                echo "</tr>";
                            }

                        }

                        // Display total
                        echo "<tr>";
                        echo "<td colspan='3'>Total:</td>";
                        echo "<td>$total $</td>";
                        echo "</tr>";

                    }
                    else {
                        echo "<tr><td colspan='4' style='text-align:center;'>Your cart is empty.</td></tr>";
                    }

                ?>
            </table>
            <a class="check" href="checkout.php">Check Out</a>
        </section>
    </main>

    <footer>
        <p>&COPY;2025 MB Hardware Web Application</p>
    </footer>
</body>

</html>