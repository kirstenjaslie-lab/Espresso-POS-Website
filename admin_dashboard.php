<?php
// admin_dashboard.php
// This is the main admin dashboard pagee

require_once 'db_connect.php';
// This connects the page to the database so queries can workk
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <!-- This sets the character encoding so text displays correctlyy -->

  <title>Admin Dashboard - Espresso Hub</title>
  <!-- This sets the browser tab title -->

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- This makes the page responsive on different screen sizes -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- This loads Bootstrap CSS for styling and layout -->

  <style>
    :root { --accent: #111; --muted: #777; --brand: #6f4e37; }
    /* These are CSS variables used for consistent colors */

    body { background:#fbf6f0; color:#111; font-family: "Montserrat", Arial, sans-serif; }
    /* This styles the whole page background, text color, and fontt */

    /* Hero identical to cashier POS MENU style */
    .admin-hero {
        font-weight: 900;
        font-size: clamp(48px, 12vw, 160px);
        line-height: 0.9;
        letter-spacing: -4px;
        color: var(--accent);
        margin: 12px 0 6px 0;
        text-align: left;
    }
    /* This styles the big ADMIN DASHBOARD title */

    .admin-underline {
        height: 2px;
        background: var(--accent);
        width: 100%;
        margin-bottom: 28px;
    }
    /* This adds the underline below the titlee */

    /* Header area: left = title, right = action buttons */
    .top-actions {
      display:flex;
      gap:10px;
      align-items:center;
    }
    /* This aligns the top action buttons horizontally */

    .top-actions .btn { white-space:nowrap; }
    /* This prevents buttons from wrapping text */

    /* Page layout */
    .page-wrap { max-width:1200px; margin: 12px auto; padding: 0 16px 48px; }
    /* This centers the page content and limits the width */

    /* Form card */
    .card .form-label { font-weight:600; color:var(--muted); }
    /* This styles form labels inside cards */

    /* Small product thumbnail */
    .thumb { width: 80px; height: 56px; object-fit:cover; border-radius:6px; border:1px solid #eee; }
    /* This styles the small product images in the table */

    /* Table tweaks */
    .table td, .table th { vertical-align: middle; }
    /* This vertically centers table contentt */

    /* Responsive: put form and products stacked on small screens */
    @media (min-width: 992px) {
      .two-column { display:grid; grid-template-columns: 360px 1fr; gap:20px; }
    }
    /* This creates a two-column layout on larger screens */

    /* Helper messages */
    .msg { margin-bottom: 16px; }
    /* This adds spacing below feedback messages */

  </style>
</head>
<body class="p-3">
<!-- This adds padding around the entire page -->

  <div class="page-wrap">
  <!-- This wraps all page content for layout control -->

    <!-- Top row: Heading left, actions right -->
    <div class="d-flex justify-content-between align-items-start mb-2">
    <!-- This uses flexbox to place title and buttons side by side -->

      <div style="flex:1 1 auto; min-width:0;">
      <!-- This allows the title section to shrink properly -->

        <div class="admin-hero">ADMIN DASHBOARD</div>
        <!-- This displays the main page title -->

        <div class="admin-underline" role="presentation"></div>
        <!-- This shows the underline below the title -->
      </div>

      <div class="top-actions ms-3">
      <!-- This holds the action buttons on the right sidee -->

        <!-- Buttons -->
        <a href="view_reports.php" class="btn btn-outline-primary" role="button" title="View Reports">View Reports</a>
        <!-- This button links to the sales reports page -->

        <a href="cashier_pos.php" class="btn btn-outline-secondary" role="button" title="Take Order">Take Order</a>
        <!-- This button goes to the cashier POS page -->

        <a href="startpage.html" class="btn btn-danger" role="button" title="Logout" onclick="return confirm('Logout and return to start page?')">Logout</a>
        <!-- This logs the user out after confirmation -->
      </div>
    </div>

    <!-- Feedback message area (via ?msg=success or ?msg=error) -->
    <?php if (!empty($_GET['msg'])):
        // This checks if a message was passed through the URL
        $msg = htmlspecialchars($_GET['msg']);
        // This prevents XSS by escaping special characters
        $type = (isset($_GET['type']) && $_GET['type'] === 'err') ? 'danger' : 'success';
        // This decides the alert color based on message type
    ?>
      <div class="alert alert-<?php echo $type; ?> msg" role="alert">
      <!-- This displays the alert message box -->
        <?php echo $msg; ?>
        <!-- This prints the message textt -->
      </div>
    <?php endif; ?>

    <!-- Two-column layout: add product form (left) + products table (right) -->
    <div class="two-column mb-4">
    <!-- This wraps the form and table in a two-column layoutt -->

      <!-- Add product form -->
      <div class="card">
        <div class="card-body">
        <!-- This adds padding inside the cardd -->

          <h5 class="mb-3">Add Product</h5>
          <form action="add_product.php" method="post" enctype="multipart/form-data" novalidate>
          <!-- This form sends data to add_product.php using POST -->

            <div class="mb-3">
              <label class="form-label" for="product_name">Product Name</label>
              <!-- This labels the product name input -->
              <input id="product_name" name="product_name" class="form-control" required>
              <!-- This input lets the admin enter the product namee -->
            </div>

            <div class="mb-3">
              <label class="form-label" for="category_id">Category</label>
              <!--This labels the category dropdown -->

              <select id="category_id" name="category_id" class="form-select" required>
              <!--This dropdown lets the admin choose a category-->
                <?php
                // This SQL gets all product categories sorted by name
                $csql = "SELECT CATEGORY_ID, CATEGORY_NAME FROM CategoriesEspresso ORDER BY CATEGORY_NAME";
                $cstmt = sqlsrv_query($conn, $csql);
                // This runs the category query

                if ($cstmt !== false) {
                    // This checks if the query ran successfully
                    while ($crow = sqlsrv_fetch_array($cstmt, SQLSRV_FETCH_ASSOC)) {
                        // This loops through each category row
                        echo '<option value="' . (int)$crow['CATEGORY_ID'] . '">' . htmlspecialchars($crow['CATEGORY_NAME']) . '</option>';
                        // This outputs each category as a dropdown option
                    }
                    sqlsrv_free_stmt($cstmt);
                    // This frees the query from memory
                } else {
                    // This runs if categories failed to load
                    echo '<option value="">No categories</option>';
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label" for="price">Price (PHP)</label>
              <!-- This labels the price inputt -->
              <input id="price" name="price" type="number" step="0.01" class="form-control" required>
              <!-- This input lets admin enter product price -->
            </div>

            <div class="mb-3">
              <label class="form-label" for="imagefile">Image</label>
              <!-- This labels the image upload input-->
              <input id="imagefile" name="imagefile" type="file" class="form-control" accept="image/*" required>
              <!-- This lets the admin upload a product imagee -->
            </div>

            <div class="d-flex gap-2">
              <!-- This aligns buttons horizontally -->
              <button class="btn btn-primary" type="submit">Add Product</button>
              <!-- This submits the form to add the product -->
              <button class="btn btn-outline-secondary" type="reset">Reset</button>
              <!-- This clears all form fields -->
            </div>
          </form>
        </div>
      </div>

      <!-- Products Table -->
      <div class="card">
      <!-- This card displays the list of products -->

        <div class="card-body">
          <h5 class="mb-3">Products</h5>
          <!-- This is the table section title -->

          <div class="table-responsive">
          <!-- This makes the table scrollable on small screens-->

            <table class="table table-striped table-sm align-middle">
            <!-- This defines the products table layout-->

              <thead>
                <tr>
                  <th style="width:60px">ID</th>
                  <th style="width:96px">Image</th>
                  <th>Name</th>
                  <th style="width:180px">Category</th>
                  <th style="width:120px">Price</th>
                  <th style="width:170px">Actions</th>
                </tr>
              </thead>

              <tbody>
                <?php
                // This SQL gets product data joined with category names
                $sql = "SELECT p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.IMAGE_PATH, c.CATEGORY_NAME
                  FROM ProductsEspresso p
                  LEFT JOIN CategoriesEspresso c ON p.CATEGORY_ID = c.CATEGORY_ID
                  ORDER BY p.PRODUCT_ID DESC";

                $res = sqlsrv_query($conn, $sql);
                // This runs the product query

                if ($res === false) {
                    // This shows an error row if query fails
                    echo '<tr><td colspan="6">Error loading products.</td></tr>';
                } else {
                    $count = 0;
                    // This keeps track of how many products are displayed

                    while ($r = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
                        // This loops through each product row
                        $count++;
                        $pid = (int)$r['PRODUCT_ID'];
                        // This stores the product ID as an integer
                        $img = !empty($r['IMAGE_PATH']) ? $r['IMAGE_PATH'] : 'placeholder.png';
                        // This sets a default image if none existss

                        echo '<tr>';
                        // This starts a new table row
                        echo '<td>' . $pid . '</td>';
                        // This displays the product Id
                        echo '<td><img src="' . htmlspecialchars($img) . '" alt="" class="thumb"></td>';
                        // This displays the product image
                        echo '<td>' . htmlspecialchars($r['PRODUCT_NAME']) . '</td>';
                        // This displays the product name
                        echo '<td>' . htmlspecialchars($r['CATEGORY_NAME'] ?? '') . '</td>';
                        // This displays the category name
                        echo '<td>₱ ' . number_format((float)$r['PRICE'], 2) . '</td>';
                        // This formats and displays the price
                        echo '<td>
                                <a href="edit_product.php?id=' . $pid . '" class="btn btn-sm btn-warning me-1" role="button">Edit</a>
                                <a href="delete_product.php?id=' . $pid . '" class="btn btn-sm btn-danger" role="button" onclick="return confirm(\'Delete this product? This will also remove any related order items in the Sales Record.\')">Delete</a>
                              </td>';
                        // These buttons allow editing and deleting the productt
                        echo '</tr>';
                    }

                    if ($count === 0) {
                        // This shows a message if no products are found
                        echo '<tr><td colspan="6" class="text-center text-muted">No products found.</td></tr>';
                    }

                    sqlsrv_free_stmt($res);
                    // This frees the product query from memory
                }
                ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>

    </div> <!-- end two-column -->
    <!-- This marks the end of the two-column section -->

  </div> <!-- end page-wrap -->
  <!-- This marks the end of the main page wrapper -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <!-- This loads Bootstrap JavaScript for interactivity -->

</body>
</html>
