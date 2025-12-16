<?php
// This file allows the admin to edit an existing product
require_once 'db_connect.php';

// This gets the product ID from the URL
$id = $_GET['id'];

// If no ID is found, stop the script
if (!$id) {
    die("No product id provided.");
}

// convert ID to integer for safety
$id = intval($id);

// This runs only when the Save Changes button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Read posted values from the form
    $product_name = $_POST['product_name'];
    $category_id  = $_POST['category_id'];
    $price        = $_POST['price'];

    // Basic validation checks
    if (!$product_name) { die("Product name required."); }
    if (!$category_id)  { die("Category required."); }
    if ($price === '' || $price === null) { die("Price required."); }

    // Normalize numeric fields
    // Ensures correct data types
    $category_id = intval($category_id);
    $price = floatval($price);

    // Handle image upload if provided
    // Empty means no new image uploaded
    $newImagePath = '';

    // Check if a new image file was uploaded correctly
    if ($_FILES && array_key_exists('imagefile', $_FILES) && $_FILES['imagefile']['error'] === UPLOAD_ERR_OK) {

        //Folder where images are stored
        $uploadDir = 'uploads/';

        // Original file name
        $origName = basename($_FILES['imagefile']['name']);

        // Create unique file name using timestamp
        $targetName = time() . '_' . $origName;

        //Full path where image will be saved
        $targetPath = $uploadDir . $targetName;

        // move uploaded file to uploads folder
        if (move_uploaded_file($_FILES['imagefile']['tmp_name'], $targetPath)) {
            // Save relative path for database use
            $newImagePath = 'uploads/' . $targetName;
        } else {
            die("Failed to move uploaded file.");
        }
    }

    // UPDATE SQL
    // include IMAGE_PATH only if a new image was uploaded
    if ($newImagePath !== '') {

        // Update product including new image
        $sql = "UPDATE ProductsEspresso
                SET PRODUCT_NAME = '$product_name',
                    CATEGORY_ID = $category_id,
                    PRICE = $price,
                    IMAGE_PATH = '$newImagePath'
                WHERE PRODUCT_ID = $id";
    } else {

        // Update product without touching image
        $sql = "UPDATE ProductsEspresso
                SET PRODUCT_NAME = '$product_name',
                    CATEGORY_ID = $category_id,
                    PRICE = $price
                WHERE PRODUCT_ID = $id";
    }

    // Execute update query
    $res = sqlsrv_query($conn, $sql);

    // Check if update failed
    if ($res === false) {
        echo "Update Error: ";
        echo '<pre>';
        print_r(sqlsrv_errors());
        echo '</pre>';
        exit();
    }

    // Redirect back to admin dashboard after success
    header("Location: admin_dashboard.php?msg=Product Successfully Updated!");
    exit();
}

// Otherwise (GET) -> load product and show form
// This runs when the page is first opened
$sql = "SELECT PRODUCT_ID, PRODUCT_NAME, CATEGORY_ID, PRICE, IMAGE_PATH
        FROM ProductsEspresso
        WHERE PRODUCT_ID = $id";

// Execute select query
$result = sqlsrv_query($conn, $sql);

// Stop if query fails
if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Fetch product data
$row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

// If product does not exist
if (!$row) {
    die("Product not found.");
}

// Values used to pre-fill the form
$product_name = $row['PRODUCT_NAME'];
$category_id  = $row['CATEGORY_ID'];
$price        = $row['PRICE'];
$image_path   = $row['IMAGE_PATH'];
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Product - Espresso Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap styles -->
</head>

<style>
  /* beige bg style */
  body { background:#fbf6f0; color:#111; }
</style>

<body class="p-3">
  <div class="container">
    <!-- Page header with back button -->
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <h3>Edit Product</h3>
        <div style="height:6px;width:100%;background:#111;margin-top:6px;border-radius:2px;"></div>
      </div>
      <div>
        <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
      </div>
    </div>

    <!-- Edit product form -->
    <div class="card mb-4">
      <div class="card-body">
        <form action="edit_product.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">

          <!-- Product name input -->
          <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input name="product_name" class="form-control"
                   value="<?php echo htmlspecialchars($product_name); ?>" required>
          </div>

          <!-- Category dropdown -->
          <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
              <?php
              // Fetch categories for dropdown
              $csql = "SELECT CATEGORY_ID, CATEGORY_NAME FROM CategoriesEspresso ORDER BY CATEGORY_NAME";
              $cresult = sqlsrv_query($conn, $csql);

              // Loop through categories and select current one
              while ($crow = sqlsrv_fetch_array($cresult, SQLSRV_FETCH_ASSOC)) {
                  $sel = ($crow['CATEGORY_ID'] == $category_id) ? "selected" : "";
                  echo '<option value="' . $crow['CATEGORY_ID'] . '" ' . $sel . '>'
                       . htmlspecialchars($crow['CATEGORY_NAME']) . '</option>';
              }

              sqlsrv_free_stmt($cresult);
              ?>
            </select>
          </div>

          <!-- Price input -->
          <div class="mb-3">
            <label class="form-label">Price (PHP)</label>
            <input name="price" type="number" step="0.01" class="form-control"
                   value="<?php echo htmlspecialchars($price); ?>" required>
          </div>

          <!-- Current image preview -->
          <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <?php if ($image_path): ?>
              <img src="<?php echo htmlspecialchars($image_path); ?>"
                   style="width:120px;height:90px;object-fit:cover;border:1px solid #ddd;padding:2px;">
            <?php else: ?>
              <div style="width:120px;height:90px;background:#f3f3f3;
                          display:flex;align-items:center;justify-content:center;
                          color:#777;border:1px solid #ddd;">
                No image
              </div>
            <?php endif; ?>
          </div>

          <!-- Optional image replacement -->
          <div class="mb-3">
            <label class="form-label">Replace Image (optional)</label>
            <input name="imagefile" type="file" class="form-control">
            <div class="form-text">
              Uploading a new image will update the product image in the database.
            </div>
          </div>

          <!-- Submit button -->
          <button class="btn btn-primary" type="submit">Save Changes</button>
        </form>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Free the product query result
sqlsrv_free_stmt($result);
?>
