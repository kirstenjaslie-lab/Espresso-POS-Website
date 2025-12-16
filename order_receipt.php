<?php
require_once 'db_connect.php';
// This connects the file to the database
$order_id = $_GET["order_id"];
// Fetch order header
// This query gets the main order details
$sql = "SELECT ORDER_ID, ORDER_DATE, TOTAL_AMOUNT, CASH_RECEIVED, CHANGE_GIVEN
        FROM Orders
        WHERE ORDER_ID = $order_id";

// run the query
$result = sqlsrv_query($conn, $sql);

// get the order information as an associative array
$order = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

// Fetch order items
// This query gets all products included in the order
$sql_items = "SELECT oi.QUANTITY, oi.SUBTOTAL, p.PRODUCT_NAME
              FROM OrderItems oi
              JOIN ProductsEspresso p ON oi.PRODUCT_ID = p.PRODUCT_ID
              WHERE oi.ORDER_ID = $order_id";

// Execute the query for order items
$items = sqlsrv_query($conn, $sql_items);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">

<title>Receipt #<?php echo $order_id; ?></title>
<!-- Displays the receipt number in the browser tab -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    /* VIDEO BACKGROUND */
    /* This styles the full-screen background video */
    .video-background {
        position: fixed;
        inset: 0;
        overflow: hidden;
        z-index: 1;
    }

    .video-background video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* DARK OVERLAY */
    /* This dark layer improves text readability */
    .dark-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        z-index: 2;
    }

    /* RECEIPT CARD */
    /* This styles the receipt container */
    .receipt {
        position: relative;
        z-index: 999;
        max-width: 480px;
        margin: 20px auto;
        padding: 22px;
        background: rgba(255,255,255,0.98);
        border-radius: 10px;
        box-shadow: 0 18px 48px rgba(0,0,0,0.40);
        font-family: monospace;
        border: 1px solid rgba(0,0,0,0.08);
        color: #111;
    }

    .receipt .center { text-align: center; }
    .receipt table td, .receipt table th { color: #111; }

    /* Logo styling */
    .logo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }

    /* Responsive adjustments for small screens */
    @media (max-width: 600px) {
        .receipt { margin: 15px; padding: 20px; }
    }
</style>
</head>

<body>

<!-- VIDEO BACKGROUND -->
<!-- This plays the looping coffee background video -->
<div class="video-background">
    <video autoplay loop muted playsinline>
        <source src="coffeebg.mp4" type="video/mp4">
    </video>
</div>

<!-- DARK OVERLAY -->
<!-- This darkens the video so the receipt stands out -->
<div class="dark-overlay"></div>

<!-- RECEIPT CARD -->
<!-- This is the main receipt container -->
<div class="receipt">

    <div class="center">
        <!-- Displays the cafe logo -->
        <img src="espressologo.jpg" class="logo">
    </div>

    <!-- Order information -->
    <p><strong>Receipt #:</strong> <?php echo $order["ORDER_ID"]; ?></p>
    <p><strong>Date/Time:</strong> <?php echo $order["ORDER_DATE"]->format('Y-m-d H:i:s'); ?></p>

    <hr>

    <!-- Order items table -->
    <table class="table mt-2">
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = sqlsrv_fetch_array($items, SQLSRV_FETCH_ASSOC)): ?>
            <!-- Loop through each product in the order -->
            <tr>
                <td><?php echo htmlspecialchars($row["PRODUCT_NAME"]); ?></td>
                <td class="text-center"><?php echo $row["QUANTITY"]; ?></td>
                <td class="text-end">₱ <?php echo number_format($row["SUBTOTAL"], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Order totals -->
    <p><strong>Total:</strong> ₱ <?php echo number_format($order["TOTAL_AMOUNT"], 2); ?></p>
    <p><strong>Cash:</strong> ₱ <?php echo number_format($order["CASH_RECEIVED"], 2); ?></p>
    <p><strong>Change:</strong> ₱ <?php echo number_format($order["CHANGE_GIVEN"], 2); ?></p>

    <hr>
    
    <!-- Action buttons -->
    <div class="mt-4 text-center">
        <!-- Prints the receipt -->
        <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>

        <!-- Returns the cashier to the POS page -->
        <a href="cashier_pos.php" class="btn btn-secondary">Back to POS</a>
    </div>

</div>

</body>
</html>
