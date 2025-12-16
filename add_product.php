<?php
// add_product.php
// This file handles adding a new product from the admin sidee

require_once 'db_connect.php';
// This line connects this file to the database connection filee

// this is so that the add function would only work if it came from the admin page
// This checks if the request method is POST and blocks direct accesss
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // If not POST, the user is redirected back to the admin dashboardd
    header("Location: admin_dashboard.php");
    // This stops the script from running any further codess
    exit();
}

// "Read" values 
// These lines get the values sent from the form using POSTt
$product_name = $_POST['product_name'];
$category_id  = $_POST['category_id'];
$price        = $_POST['price'];

// making sure of validity
// This checks if the product name is missing and stops the script if itt
if (!$product_name) { die("Product name required."); }
// This checks if the category is missing and stops the processs
if (!$category_id)  { die("Category required."); }
// This checks if the price is empty or not providedd
if ($price === '' || $price === null) { die("Price required."); }

// normalize
// This converts the category id into an integer for safetyy
$category_id = intval($category_id);
// This converts the price into a float so it can store decimal valuess
$price = floatval($price);

// handle file upload (optional)
// This sets a default empty image path in case no image is uploaded
$imagePath = "";  // default if no image is uploaded

// Check if an image was uploaded
// This checks if an image file exists and has no upload error
if (!empty($_FILES['imagefile']['name']) && $_FILES['imagefile']['error'] === UPLOAD_ERR_OK) {

    // This sets the folder where uploaded images will be stored
    $uploadDir = 'uploads/'; 

    // Generate unique file name
    // This gets the original image file name
    $origName = basename($_FILES['imagefile']['name']);
    // This adds the current time to the file name to make it unique
    $targetName = time() . '_' . $origName;
    // This builds the full path where the image will be savedd
    $targetPath = $uploadDir . $targetName;

    // Move uploaded file
    // This moves the image from temporary storage to the uploads folderr
    if (move_uploaded_file($_FILES['imagefile']['tmp_name'], $targetPath)) {
        // If successful, this saves the image path for database insert
        $imagePath = $targetPath; // to save in DB
    } else {
        // shows an errorr
        die("Failed to upload image.");
    }
}


// Build INSERT SQL 
// This checks if there is an image path to decide which SQL query to usee
if ($imagePath !== '') {
    // This SQL query inserts product data including the image path
    $sql = "INSERT INTO ProductsEspresso (CATEGORY_ID, PRODUCT_NAME, PRICE, IMAGE_PATH)
            VALUES ($category_id, '$product_name', $price, '$imagePath')";
} else {
    // This SQL query inserts product data without an image
    $sql = "INSERT INTO ProductsEspresso (CATEGORY_ID, PRODUCT_NAME, PRICE)
            VALUES ($category_id, '$product_name', $price)";
}

// This runs the SQL query on the database connectionn
$res = sqlsrv_query($conn, $sql);
// This checks if the query failed and displays error details
if ($res === false) {
    echo "Insert Error:\n";
    echo '<pre>';
    // This prints out SQL Server error messages for debugging
    print_r(sqlsrv_errors());
    echo '</pre>';
    // This stops the script if an error occurs
    exit();
}

// success
// If everything works, this redirects back to admin dashboard with a success message
header("Location: admin_dashboard.php?msg=Product Added Successfully!");
// This ends the script to prevent further execution
exit();
?>
