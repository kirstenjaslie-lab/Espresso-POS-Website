<?php
// delete_product.php

require_once 'db_connect.php'; // connects the file to the database

// grabs the product ID from the URL
$id = $_GET['id'];

// checks if no ID was passed and stops the script
if (!$id) {
    die("No product id provided.");
}

// This converts the ID to an integer
$id = intval($id);

// 1) find order IDs that reference this product
// This query looks for orders that include this product
$sqlOrders = "SELECT DISTINCT ORDER_ID FROM OrderItems WHERE PRODUCT_ID = $id";

// This runs the query to find related orders
$resultOrders = sqlsrv_query($conn, $sqlOrders);

// This checks if the query failed
if ($resultOrders === false) {
    echo "Read Orders Error: ";
    print_r(sqlsrv_errors()); 
    exit();
}

// This array will store all order IDs linked to the product
$orderIds = [];

// This loops through each result row
while ($r = sqlsrv_fetch_array($resultOrders, SQLSRV_FETCH_NUMERIC)) {
    // This adds each order ID to the arrayy
    $orderIds[] = intval($r[0]);
}

// This frees the query result from memory
sqlsrv_free_stmt($resultOrders);

// This prepares a comma-separated list of order IDs for SQL IN
$orderList = '';

// This checks if there are related orders
if (count($orderIds) > 0) {
    // This converts the array into a string like 1,2,3
    $orderList = implode(',', $orderIds);
}

// 2) Delete OrderItems that are linked to those orders OR linked directly to the product
// This removes order items before deleting orders or products
if ($orderList !== '') {
    // This deletes order items from all related orders and the product itself
    // It also removes other items in those orders
    $delOrderItemsSql = "DELETE FROM OrderItems WHERE ORDER_ID IN ($orderList) OR PRODUCT_ID = $id";
} else {
    // This runs if no related orders were found
    // It still deletes any order items linked to this product just in caseee
    $delOrderItemsSql = "DELETE FROM OrderItems WHERE PRODUCT_ID = $id";
}

// This executes the delete query for order items
$result = sqlsrv_query($conn, $delOrderItemsSql);

// This checks if deleting order items failed
if ($result === false) {
    echo "Delete OrderItems Error: ";
    print_r(sqlsrv_errors());
    exit();
}

// This frees the delete result from memory
sqlsrv_free_stmt($result);

// 3) If there were orders found, delete those orders entirely
// This removes full orders that contained the deleted product
if ($orderList !== '') {
    // This builds the delete query for orders
    $delOrdersSql = "DELETE FROM Orders WHERE ORDER_ID IN ($orderList)";

    // This runs the delete orders query
    $resDelOrders = sqlsrv_query($conn, $delOrdersSql);

    // This checks if deleting orders failed
    if ($resDelOrders === false) {
        echo "Delete Orders Error: ";
        print_r(sqlsrv_errors()); 
        exit();
    }

    // This frees the orders delete result
    sqlsrv_free_stmt($resDelOrders);
}

// 4) Finally delete the product itself
// This removes the product from the Products table lastt
$delProductSql = "DELETE FROM ProductsEspresso WHERE PRODUCT_ID = $id";

// This executes the product delete query
$resDelProduct = sqlsrv_query($conn, $delProductSql);

// This checks if deleting the product failed
if ($resDelProduct === false) {
    echo "Delete Product Error: ";
    print_r(sqlsrv_errors());
    exit();
}

// This frees the product delete result
sqlsrv_free_stmt($resDelProduct);

// This redirects back to the admin dashboard with a success messagee
header("Location: admin_dashboard.php?msg=Product and related orders removed");

exit();
?>
