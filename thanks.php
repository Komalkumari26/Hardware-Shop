<html>

<head>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
        }
        
        h1 {
            color: #191970;
            font-size: 2.5em;
            text-align: center;
            margin-top: 50px;
        }
        
        p {
            color: #333;
            font-size: 1.2em;
            text-align: center;
            margin-top: 20px;
        }
        
        .button-container {
            display: flex;
            justify-content: center; /* center horizontally */
            margin-top: 30px;
        }

        .button-container button {
            padding: 15px 40px;
            font-size: 18px;
            background-color: #f66616;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button-container button:hover {
            background-color: #191970;
        }

        
    </style>
</head>


    <?php
        // Start the session
        session_start();

        // Retrieve the customer name from the session variable
        if (isset($_SESSION['user'])) {
            $user = $_SESSION['user'];
            $customerName = $user['name'];
        } 
        else {
            $customerName = "Valued Customer";
        }

        // Display the thank you message
        echo "<h1>🎉Thank You, $customerName!</h1>";
        echo "<p>Your order has been received and will be delivered soon.</p>";
    ?>

    <div class="button-container">
        <form action="shop.php" method="get">
            <button type="submit">Shop Again</button>
        </form>
    </div>




</html>