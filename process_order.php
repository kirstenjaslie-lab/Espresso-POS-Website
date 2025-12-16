<?php
// process_order.php
// This file processes the order submitted from the POS system

$serverName = "ASUS_Jaslie\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "DLSU",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// These arrays contain product IDs and their quantities
$product_ids = $_POST["product_id"];
$quantity = $_POST["quantity"];

// If values are empty or missing, default to 0
$discount = $_POST["discount"];
if (! $discount) { $discount = 0; }
$cash_received = $_POST["cash_received"];
if (! $cash_received) { $cash_received = 0; }

// Make sure at least one product was sent
if (! $product_ids || count($product_ids) == 0) {
    die("No products received.");
}

// Calculate subtotal using product prices from database
$total_before_discount = 0;

// Loop through each product in the cart
for ($i = 0; $i < count($product_ids); $i++) {
    $pid = (int)$product_ids[$i];
    $qty = (int)$quantity[$i];

    // Fetch product price from database
    $sqlp = "SELECT PRICE FROM ProductsEspresso WHERE PRODUCT_ID = $pid";
    $resultp = sqlsrv_query($conn, $sqlp);

    // Stop if price query fails
    if ($resultp === false) {
        die("Product price query failed: " . print_r(sqlsrv_errors(), true));
    }
    // Read price value
    $rowp = sqlsrv_fetch_array($resultp, SQLSRV_FETCH_ASSOC);
    sqlsrv_free_stmt($resultp);
    // Convert price to float, fallback to 0 if missing
    $price = $rowp["PRICE"] ? floatval($rowp["PRICE"]) : 0.0;
    // Add product total to running subtotal
    $total_before_discount += ($price * $qty);
}

// Apply discount
$total_amount = floatval($total_before_discount) - floatval($discount);
// Prevent negative totals
if ($total_amount < 0) $total_amount = 0.00;
// Calculate change
$cash_received_val = floatval($cash_received);
$change_given = $cash_received_val - $total_amount;
// Prevent negative change
if ($change_given < 0) $change_given = 0.00;

// This ensures all inserts succeed or fail together
if (! sqlsrv_begin_transaction($conn)) {
    die("Failed to begin transaction: " . print_r(sqlsrv_errors(), true));
}

// Insert into Orders table
$insertOrderSQL = "
INSERT INTO Orders (ORDER_DATE, TOTAL_AMOUNT, CASH_RECEIVED, CHANGE_GIVEN)
VALUES (GETDATE(), $total_amount, $cash_received_val, $change_given)
";
$orderResult = sqlsrv_query($conn, $insertOrderSQL);

// Roll back if order insert fails
if ($orderResult === false) {
    sqlsrv_rollback($conn);
    die("Insert Order failed: " . print_r(sqlsrv_errors(), true));
}
sqlsrv_free_stmt($orderResult);

// Get newly created ORDER_ID using SCOPE_IDENTITY()
$idResult = sqlsrv_query($conn, "SELECT SCOPE_IDENTITY()");

// Roll back if ID fetch fails
if ($idResult === false) {
    sqlsrv_rollback($conn);
    die("Failed to fetch SCOPE_IDENTITY(): " . print_r(sqlsrv_errors(), true));
}

// Read the generated ORDER_ID
$idRow = sqlsrv_fetch_array($idResult, SQLSRV_FETCH_NUMERIC);
sqlsrv_free_stmt($idResult);

// Make sure ORDER_ID was retrieved
if (! $idRow) {
    sqlsrv_rollback($conn);
    die("Failed to fetch new ORDER_ID.");
}

$order_id = (int)$idRow[0];

// Insert each product into OrderItems table
for ($i = 0; $i < count($product_ids); $i++) {
    $pid = (int)$product_ids[$i];
    $qty = intval($quantity[$i]);

    // Fetch product price again for safety
    $sqlp = "SELECT PRICE FROM ProductsEspresso WHERE PRODUCT_ID = $pid";
    $resultp = sqlsrv_query($conn, $sqlp);

    // Roll back if price query fails
    if ($resultp === false) {
        sqlsrv_rollback($conn);
        die("Product price query failed while inserting items: " . print_r(sqlsrv_errors(), true));
    }

    // Read product price
    $rowp = sqlsrv_fetch_array($resultp, SQLSRV_FETCH_ASSOC);
    sqlsrv_free_stmt($resultp);

    $price = $rowp["PRICE"] ? floatval($rowp["PRICE"]) : 0.0;
    $subtotal = $price * $qty;

    // Insert individual order item
    $itemSQL = "
    INSERT INTO OrderItems (ORDER_ID, PRODUCT_ID, QUANTITY, SUBTOTAL)
    VALUES ($order_id, $pid, $qty, $subtotal)
    ";

    $itemResult = sqlsrv_query($conn, $itemSQL);

    // Roll back if item insert fails
    if ($itemResult === false) {
        sqlsrv_rollback($conn);
        die("Insert Item Error: " . print_r(sqlsrv_errors(), true));
    }
    sqlsrv_free_stmt($itemResult);
}

// This saves all order and order item records
if (! sqlsrv_commit($conn)) {
    sqlsrv_rollback($conn);
    die("Failed to commit transaction: " . print_r(sqlsrv_errors(), true));
}
// Close database connection
sqlsrv_close($conn);
// Redirect to receipt page with order ID
header("Location: order_receipt.php?order_id=" . urlencode($order_id));
exit();
