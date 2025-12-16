<?php
// This page shows order reports and product sales summaries
require_once 'db_connect.php';
// FROM date
// If no date is selected, use today
if (array_key_exists('from', $_GET)) {
    $from = $_GET['from'];
} else {
    $from = date('Y-m-d');
}

// TO date
// If no date is selected, use today
if (array_key_exists('to', $_GET)) {
    $to = $_GET['to'];
} else {
    $to = date('Y-m-d');
}

// Used to filter sales by product name
if (array_key_exists('product', $_GET)) {
    $product = trim($_GET['product']);
} else {
    $product = '';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reports - Espresso Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    /* Page styling */
    body { background:#fbf6f0; color:#111; font-family: "Montserrat", Arial, sans-serif; }

    /* Reports header style */
    .reports-hero {
        font-weight: 900;
        font-size: clamp(48px, 12vw, 160px);
        line-height: 0.9;
        letter-spacing: -4px;
        color: #0b0b0b;
        margin: 20px 0 10px 0;
        text-align: left;
    }

    /* Underline below title */
    .reports-underline {
        height: 2px;
        background: #111;
        width: 100%;
        margin-bottom: 10px;
        opacity: 0.9;
    }
</style>

<body class="p-3">
<div class="container">

  <!-- HEADER -->
  <!-- Page title and back button -->
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div style="flex-grow: 1;">
        <div class="reports-hero">REPORTS</div>
        <div class="reports-underline"></div>
    </div>
    <div class="ms-3">
        <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
    </div>
  </div>

  <!-- FILTER FORM -->
  <!-- Used to filter reports by date and product -->
  <form class="row g-2 mb-3" method="get">
    <div class="col-auto">
      <label class="form-label">From</label>
      <input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($from); ?>">
    </div>

    <div class="col-auto">
      <label class="form-label">To</label>
      <input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($to); ?>">
    </div>

    <div class="col-auto">
      <label class="form-label">Product (optional)</label>
      <input
        type="text"
        name="product"
        class="form-control"
        list="productList"
        placeholder="Type product name"
        value="<?php echo htmlspecialchars($product); ?>"
      >

      <!-- This helps suggest product names -->
      <datalist id="productList">
        <?php
        $psql = "SELECT PRODUCT_NAME FROM ProductsEspresso ORDER BY PRODUCT_NAME";
        $presult = sqlsrv_query($conn, $psql);
        while ($prow = sqlsrv_fetch_array($presult, SQLSRV_FETCH_ASSOC)) {
            echo '<option value="' . htmlspecialchars($prow['PRODUCT_NAME']) . '">';
        }
        sqlsrv_free_stmt($presult);
        ?>
      </datalist>
    </div>

    <div class="col-auto align-self-end">
      <button class="btn btn-primary">Filter</button>
    </div>
  </form>

  <?php
  // DATE RANGE
  // Add full time range to selected dates
  $from_dt = $from . " 00:00:00";
  $to_dt   = $to   . " 23:59:59";

  /* ================= ORDERS ================= */
  // Fetch all orders within the selected date range
  $sql = "SELECT ORDER_ID, ORDER_DATE, TOTAL_AMOUNT, CASH_RECEIVED, CHANGE_GIVEN
          FROM Orders
          WHERE ORDER_DATE BETWEEN '$from_dt' AND '$to_dt'
          ORDER BY ORDER_DATE DESC";

  $result = sqlsrv_query($conn, $sql);
  if ($result === false) die(print_r(sqlsrv_errors(), true));
  ?>

  <!-- ORDERS TABLE -->
  <div class="card mb-3">
    <div class="card-body">
      <h5>Orders</h5>
      <table class="table">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Total</th>
            <th>Cash</th>
            <th>Change</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($r = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
            <!-- Display each order -->
            <tr>
              <td><?php echo $r['ORDER_ID']; ?></td>
              <td>
                <?php
                  if (!empty($r['ORDER_DATE'])) {
                      echo date_format($r['ORDER_DATE'], 'Y-m-d H:i:s');
                  } else {
                      echo '-';
                  }
                ?>
              </td>
              <td>₱ <?php echo number_format((float)$r['TOTAL_AMOUNT'], 2); ?></td>
              <td>₱ <?php echo number_format((float)$r['CASH_RECEIVED'], 2); ?></td>
              <td>₱ <?php echo number_format((float)$r['CHANGE_GIVEN'], 2); ?></td>
              <td>
                <a href="view_order_details.php?order_id=<?php echo $r['ORDER_ID']; ?>" class="btn btn-sm btn-outline-primary">
                  View
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
  // Free orders result
  sqlsrv_free_stmt($result);

  // combines total quantity and amount per product
  $combineSql = "
  SELECT p.PRODUCT_NAME,
         SUM(oi.QUANTITY) AS QTY_SOLD,
         SUM(oi.SUBTOTAL) AS AMOUNT
  FROM OrderItems oi
  JOIN Orders o ON oi.ORDER_ID = o.ORDER_ID
  JOIN ProductsEspresso p ON oi.PRODUCT_ID = p.PRODUCT_ID
  WHERE o.ORDER_DATE BETWEEN '$from_dt' AND '$to_dt'
  ";

  // Apply product filter if provided
  if ($product != '') {
      $combineSql .= " AND p.PRODUCT_NAME LIKE '%$product%'";
  }
  $combineSql .= "
  GROUP BY p.PRODUCT_NAME
  ORDER BY QTY_SOLD DESC
  ";
  $result2 = sqlsrv_query($conn, $combineSql);
  if ($result2 === false) die(print_r(sqlsrv_errors(), true));
  ?>

  <!-- PRODUCT SALES TABLE -->
  <div class="card">
    <div class="card-body">
      <h5>Product Sales (<?php echo htmlspecialchars($from); ?> — <?php echo htmlspecialchars($to); ?>)</h5>

      <table class="table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Qty Sold</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $totalSales = 0;
          $totalQty = 0;
          $hasRows = false;

          // Loop through product sales
          while ($row = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC)) {
              $hasRows = true;
              $qty = (int)$row['QTY_SOLD'];
              $amount = (float)$row['AMOUNT'];

              $totalQty += $qty;
              $totalSales += $amount;
          ?>
            <tr>
              <td><?php echo htmlspecialchars($row['PRODUCT_NAME']); ?></td>
              <td><?php echo $qty; ?></td>
              <td>₱ <?php echo number_format($amount, 2); ?></td>
            </tr>
          <?php } ?>

          <!-- Show message if no sales -->
          <?php if (!$hasRows): ?>
            <tr>
              <td colspan="3" class="text-center text-muted">No product sales</td>
            </tr>
          <?php else: ?>
            <!-- Totals row -->
            <tr class="table-secondary">
              <td><strong>Total Sales</strong></td>
              <td><strong><?php echo $totalQty; ?></strong></td>
              <td><strong>₱ <?php echo number_format($totalSales, 2); ?></strong></td>
            </tr>
          <?php endif; ?>

        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>
