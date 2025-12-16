<?php
// This page shows full details of a single order
require_once 'db_connect.php';
// Get order_id from the URL
// Example: view_order_details.php?order_id=5
$order_id = $_GET['order_id'];
// If no order ID is provided, go back to reports
if (!$order_id) {
    header("Location: view_reports.php?error=invalid_id");
    exit();
}

// Convert order ID to integer for safety
$order_id = intval($order_id);

// Fetch order header information
// This gets the main order details
$sqlOrder = "
    SELECT ORDER_ID, ORDER_DATE, TOTAL_AMOUNT, CASH_RECEIVED, CHANGE_GIVEN
    FROM Orders
    WHERE ORDER_ID = $order_id
";

$resultOrder = sqlsrv_query($conn, $sqlOrder);

// Stop if query fails
if ($resultOrder === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Fetch order data
$order = sqlsrv_fetch_array($resultOrder, SQLSRV_FETCH_ASSOC);

// If order does not exist, go back to reports
if (!$order) {
    header("Location: view_reports.php?error=not_found");
    exit();
}

// Fetch items belonging to this order
// This gets all products included in the order
$sqlItems = "
    SELECT oi.ITEM_ID, oi.PRODUCT_ID, oi.QUANTITY, oi.SUBTOTAL, p.PRODUCT_NAME
    FROM OrderItems oi
    LEFT JOIN ProductsEspresso p ON oi.PRODUCT_ID = p.PRODUCT_ID
    WHERE oi.ORDER_ID = $order_id
    ORDER BY oi.ITEM_ID
";

$resultItems = sqlsrv_query($conn, $sqlItems);

// Stop if query fails
if ($resultItems === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Order Details #<?php echo htmlspecialchars($order['ORDER_ID']); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Bootstrap styles -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
  /* Simple background styling */
  body { background:#fbf6f0; color:#111; }
</style>

<body class="p-3">
  <div class="container">

    <!-- Page header and action buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 style="font-family: Montserrat; font-weight: bold;">
        Order Details — #<?php echo $order['ORDER_ID']; ?>
      </h1>
      <div>
        <!-- Back to reports page -->
        <a href="view_reports.php" class="btn btn-secondary">Back to Reports</a>

        <!-- View printable receipt -->
        <a href="order_receipt.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary">
          View Receipt
        </a>
      </div>
    </div>

    <!-- Order summary card -->
    <div class="card mb-3">
      <div class="card-body">
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['ORDER_ID']); ?></p>
        <p><strong>Date:</strong> <?php echo date_format($order['ORDER_DATE'], 'Y-m-d H:i:s'); ?></p>
        <p><strong>Total:</strong> ₱ <?php echo number_format((float)$order['TOTAL_AMOUNT'], 2); ?></p>
        <p><strong>Cash Received:</strong> ₱ <?php echo number_format((float)$order['CASH_RECEIVED'], 2); ?></p>
        <p><strong>Change Given:</strong> ₱ <?php echo number_format((float)$order['CHANGE_GIVEN'], 2); ?></p>
      </div>
    </div>

    <!-- Order items table -->
    <div class="card">
      <div class="card-body">
        <h5>Items</h5>

        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($item = sqlsrv_fetch_array($resultItems, SQLSRV_FETCH_ASSOC)): ?>
              <!-- Display each item in the order -->
              <tr>
                <td><?php echo htmlspecialchars($item['PRODUCT_NAME'] ?? 'Unknown'); ?></td>
                <td><?php echo (int)$item['QUANTITY']; ?></td>
                <td>₱ <?php echo number_format((float)$item['SUBTOTAL'], 2); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</body>
</html>
<?php
?>
