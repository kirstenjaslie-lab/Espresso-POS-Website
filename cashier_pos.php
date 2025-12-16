<?php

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

// Fetch categories for the category dropdown
// This is used later for filtering products
$categorysql = "SELECT CATEGORY_ID, CATEGORY_NAME FROM CategoriesEspresso ORDER BY CATEGORY_NAME";
$categoryrow = sqlsrv_query($conn, $categorysql);
$category = [];
if ($categoryrow !== false) {
    while ($crow = sqlsrv_fetch_array($categoryrow, SQLSRV_FETCH_ASSOC)) {
        $category[] = $crow;
    }
    sqlsrv_free_stmt($categoryrow);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>MENU — Espresso Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    :root { --gap: 18px; }
    /* Basic page look */
    body { background: #fbf6f0; color: #111; font-family: "Montserrat", Arial, sans-serif; margin:0; }

    /* MENU title area */
    .hero-wrap { max-width: 1200px; margin: 24px auto 8px; padding: 0 16px; }
    .menu-hero {
      font-weight:900;
      font-size: clamp(80px, 16vw, 220px);
      line-height:0.85;
      letter-spacing: -6px;
      margin: 6px 0 12px 0;
      color:#0b0b0b;
      text-align:left;
    }
    
    .menu-underline { height:4px; background:#111; width:100%; margin-bottom:28px; opacity:0.95; }

    /* Filter + Cart row (under MENU) */
    .filter-cart-row {
      max-width: 1200px;
      margin: 6px auto 18px;
      padding: 0 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    /* Category filter styles */
    .filter-wrap { display:flex; flex-direction:column; gap:6px; }
    .filter-wrap label { font-weight:600; font-size:0.95rem; color:#333; margin:0; }
    .filter-wrap .form-select { min-width: 220px; }

    /* Cart summary at the top */
    .top-cart {
      display:flex;
      align-items:center;
      gap:12px;
      background: linear-gradient(180deg,#6f4e37,#4a3326);
      padding: 10px 14px;
      border-radius: 12px;
      color: #fff;
      box-shadow: 0 8px 20px rgba(16,24,40,0.08);
    }
    .top-cart .cart-icon {
      width:56px;
      height:56px;
      border-radius: 10px;
      background: rgba(255,255,255,0.06);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:26px;
    }
    .top-cart .cart-info { text-align:left; }
    .top-cart .cart-info .count { font-weight:800; font-size:1.05rem; color:#fff; }
    .top-cart .cart-info .label { font-size:0.95rem; color:#f1e9df; font-weight:600; }

    /* Product grid layout */
    .product-area { width:100%; box-sizing:border-box; padding: 0 3.5%; }
    .product-grid {
      display:flex; flex-wrap:wrap; gap:var(--gap); justify-content:flex-start; align-items:flex-start; box-sizing:border-box;
    }
    .product-column {
      box-sizing:border-box;
      flex: 0 0 calc(25% - ( (var(--gap) * (4 - 1) ) / 4 ));
      max-width: calc(25% - ( (var(--gap) * (4 - 1) ) / 4 ));
    }
    @media (max-width: 1100px) {
      .product-column { flex: 0 0 calc(33.333% - ( (var(--gap) * (3 - 1) ) / 3 )); max-width: calc(33.333% - ( (var(--gap) * (3 - 1) ) / 3 )); }
    }
    @media (max-width: 700px) {
      .product-column { flex: 0 0 calc(50% - ( (var(--gap) * (2 - 1) ) / 2 )); max-width: calc(50% - ( (var(--gap) * (2 - 1) ) / 2 )); }
    }

    /* Individual product card */
    .menu-card {
      border-radius:12px; overflow:hidden; transition:transform .12s, box-shadow .12s;
      border:1px solid #eee; background:#fff; display:flex; flex-direction:column; height:100%;
    }
    .menu-card:hover { transform:translateY(-6px); box-shadow:0 12px 30px rgba(16,24,40,0.06); }

    .menu-image {
        width: 100%;
        aspect-ratio: 4 / 5;         
        object-fit: cover;
        object-position: center;
        border-bottom: 1px solid #eee;
        display: block;
    }

    .menu-body { padding:12px; display:flex; flex-direction:column; gap:8px; flex:1; }
    .menu-title { font-weight:700; margin:0; font-size:1rem; }
    .cat-text { font-size:0.85rem; color:#777; }
    .menu-desc { font-size:0.82rem; color:#666; margin:0; flex:1; }
    .menu-price { font-weight:800; font-size:1rem; }

    /* Add-to-cart button */
    .add-btn { background:#6f4e37; color:white; width:44px; height:44px; border-radius:50%;
      display:inline-flex; align-items:center; justify-content:center; font-size:20px; border:none; cursor:pointer;
      box-shadow:0 6px 14px rgba(16,24,40,0.06); }
    .add-btn:hover { background:#543827; }

    /* Checkout card */
    .checkout-wrapper { max-width:1200px; margin: 28px auto; padding: 0 16px; }
    .checkout-card { margin-top:22px; border-radius:10px; }
    .saved-text { font-size:0.95rem; color:#155724; background:#eaf7ee; padding:8px 10px; border-radius:8px; display:inline-block; }
    .big-total { font-size:1.4rem; font-weight:800; text-align:center; padding:12px; border-radius:8px; background:#fff; border:1px solid #eee; }

    input[type=number]::-webkit-outer-spin-button, input[type=number]::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }

    /* FOOTER */
    .pos-footer { background-color: #1a1a1a; color: #f7f7f7; padding: 18px 0; margin-top: 28px; border-top-left-radius: 12px; border-top-right-radius: 12px; text-align:center; }
    .pos-footer .social-icon { color:#f7f7f7; font-size:1.25rem; margin:0 10px; transition:0.15s; }
    .pos-footer .social-icon:hover { color:#c9996b; }
    footer.pos-footer .container { max-width: 1200px; }
  </style>
</head>
<body>
  
  <!-- MAIN AREA -->
  <main>
    <div class="hero-wrap">
      <div class="menu-hero">MENU</div>
      <div class="menu-underline"></div>
    </div>

    <!-- FILTER + CART row placed under the MENU -->
    <div class="filter-cart-row">
      <div class="filter-wrap">
        <label for="categoryFilter">Filter Category</label>
        <select id="categoryFilter" class="form-select form-select-sm">
          <option value="all">All Categories</option>
          <!-- Loop through categories from database -->
          <?php foreach ($category as $c): ?>
            <option value="<?php echo (int)$c['CATEGORY_ID']; ?>"><?php echo htmlspecialchars($c['CATEGORY_NAME']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Cart preview at top -->
      <div class="top-cart" aria-hidden="true">
        <div class="cart-icon">🛒</div>
        <div class="cart-info">
          <div id="navCartText" class="count">0 items</div>
          <div id="navCartBadge" class="label">₱ 0.00</div>
        </div>
      </div>
    </div>

    <!-- PRODUCT LIST -->
    <div class="product-area">
      <div id="productList" class="product-grid mb-4">
        <?php
        // Fetch products
        $sql = "SELECT p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.IMAGE_PATH, p.CATEGORY_ID, c.CATEGORY_NAME
        FROM ProductsEspresso p
        LEFT JOIN CategoriesEspresso c ON p.CATEGORY_ID = c.CATEGORY_ID
        ORDER BY c.CATEGORY_NAME, p.PRODUCT_NAME";
        $stmt = sqlsrv_query($conn, $sql);

        // Stop if query fails
        if ($stmt === false) {
            die("Query Error: " . print_r(sqlsrv_errors(), true));
        }
        // Loop through each product
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $pid = (int)$row['PRODUCT_ID'];
            $name = htmlspecialchars($row['PRODUCT_NAME']);
            $price = number_format((float)$row['PRICE'], 2, '.', '');
            $img = !empty($row['IMAGE_PATH']) ? $row['IMAGE_PATH'] : 'placeholder.png';
            $category = htmlspecialchars($row['CATEGORY_NAME'] ?? 'Uncategorized');
            $catId = isset($row['CATEGORY_ID']) ? intval($row['CATEGORY_ID']) : 0;

            // description based on category
            $desc = "A delicious choice.";
            if ($catId === 1) $desc = "A handcrafted coffee drink.";
            elseif ($catId === 2) $desc = "A refreshing matcha creation.";
            elseif ($catId === 3) $desc = "A fruity and vibrant refresher.";
            elseif ($catId === 4) $desc = "Freshly baked pastry.";

            // Output product card HTML
            echo '
            <div class="product-column" data-category-id="' . $catId . '">
              <div class="menu-card" data-product-id="' . $pid . '" data-product-name="' . $name . '" data-product-price="' . $price . '">
                <img src="' . $img . '" alt="' . $name . '" class="menu-image">
                <div class="menu-body">
                  <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                      <div class="menu-title">' . $name . '</div>
                      <div class="cat-text">' . $category . '</div>
                    </div>
                    <button class="add-btn add-to-cart" data-product-id="' . $pid . '" data-product-name="' . $name . '" data-product-price="' . $price . '" title="Add one">+</button>
                  </div>
                  <p class="menu-desc">' . htmlspecialchars($desc) . '</p>
                  <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div class="menu-price">₱ ' . $price . '</div>
                  </div>
                </div>
              </div>
            </div>';
        }
        // Free product query
        sqlsrv_free_stmt($stmt);
        ?>
      </div>
    </div>

    <!-- CHECKOUT / CART AREA -->
    <div class="checkout-wrapper">
      <div class="card checkout-card">
        <div class="card-body">
          <h5>Cart</h5>
           <!-- Order form sends data to process_order.php -->
          <form id="orderForm" action="process_order.php" method="post">
            <table class="table cart-table mb-4">
              <!-- Cart items table -->
              <thead>
                <tr><th>Product</th><th style="width:90px">Qty</th><th style="width:120px">Price</th><th style="width:140px">Subtotal</th><th style="width:90px"></th></tr>
              </thead>
              <tbody id="cartBody">
                <tr id="cartEmpty"><td colspan="5" class="text-center">Cart is empty</td></tr>
              </tbody>
            </table>

            <div class="row g-3">
              <div class="col-lg-8">
                <div class="mb-3">
                  <label class="form-label">Discount</label>
                  <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-warning" id="btnSC">Senior (20%)</button>
                    <button type="button" class="btn btn-info text-white" id="btnPWD">PWD (20%)</button>
                    <button type="button" class="btn btn-secondary" id="btnClearDiscount">Clear</button>
                  </div>
                  <div id="savedMsg" class="saved-text">You have saved ₱ 0.00</div>

                  <input type="hidden" name="discount" id="discount" value="0">
                  <input type="hidden" name="discount_type" id="discount_type" value="">
                </div>

                <div class="mb-3">
                  <label for="cash" class="form-label">Cash Received (₱)</label>
                  <div class="input-group">
                    <span class="input-group-text">₱</span>
                    <input type="number" step="0.01" min="0" name="cash_received" id="cash" class="form-control" value="0" required>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Change</label>
                  <div class="input-group">
                    <span class="input-group-text">₱</span>
                    <input type="text" readonly id="changeDisplay" class="form-control" value="0.00">
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="right-panel h-100">
                    <div>
                        <label class="form-label">Total</label>
                        <div class="big-total" id="totalDisplay">₱ 0.00</div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-success w-100">Submit Order</button>
                        <button type="button" id="clearCart" class="btn btn-outline-secondary w-100 mt-2">Clear Cart</button>
                        <button type="button" id="logoutBtn" class="btn btn-danger w-100 mt-2" >Logout</button>
                    </div>
                </div>
            </div>
            </div>
            <!-- Hidden inputs for products and quantities -->
            <div id="hiddenItems"></div>
          </form>
        </div>
      </div>
    </div>

  </main>

  <!-- FOOTER -->
  <footer class="pos-footer">
    <div class="container">
      <p class="mb-2">Espresso © 2025</p>
      <div>
        <a href="https://instagram.com" target="_blank" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://facebook.com" target="_blank" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      </div>
    </div>
  </footer>

  <!-- JAVAAASCRIIPPTTT cart, filter, discounts, totals, category filter -->
  <script>
    const cart = [];

    function formatCurrency(n) { return Number(n).toFixed(2); }

    function renderCart() {
      const cartBody = document.getElementById('cartBody');
      cartBody.innerHTML = '';
      if (cart.length === 0) {
        cartBody.innerHTML = '<tr id="cartEmpty"><td colspan="5" class="text-center">Cart is empty</td></tr>';
      } else {
        cart.forEach((item, idx) => {
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${item.name}</td>
            <td><input type="number" min="1" value="${item.qty}" data-idx="${idx}" class="form-control qty-change" style="width:80px;"></td>
            <td>₱ ${formatCurrency(item.price)}</td>
            <td>₱ ${formatCurrency(item.price * item.qty)}</td>
            <td><button type="button" class="btn btn-sm btn-danger remove-item" data-idx="${idx}">Remove</button></td>
          `;
          cartBody.appendChild(tr);
        });
      }
      updateTotals();
      populateHiddenInputs();
      attachCartEvents();
      updateTopCart();
    }

    function calculateSubtotal() {
      let subtotal = 0;
      cart.forEach(i => subtotal += i.price * i.qty);
      return subtotal;
    }

    function updateTotals() {
      const discount = parseFloat(document.getElementById('discount').value) || 0;
      const subtotal = calculateSubtotal();
      const total = Math.max(0, subtotal - discount);
      document.getElementById('totalDisplay').textContent = '₱ ' + formatCurrency(total);
      document.getElementById('savedMsg').textContent = 'You have saved ₱ ' + formatCurrency(discount);
      updateChangeDisplay();
      const topBadge = document.getElementById('navCartBadge');
      if (topBadge) topBadge.textContent = '₱ ' + formatCurrency(total);
    }

    function populateHiddenInputs() {
      const container = document.getElementById('hiddenItems');
      container.innerHTML = '';
      cart.forEach((i) => {
        const pid = document.createElement('input'); pid.type = 'hidden'; pid.name = 'product_id[]'; pid.value = i.id;
        const pq = document.createElement('input'); pq.type = 'hidden'; pq.name = 'quantity[]'; pq.value = i.qty;
        container.appendChild(pid); container.appendChild(pq);
      });
    }

    function attachCartEvents(){
      document.querySelectorAll('.remove-item').forEach(btn => {
        btn.onclick = () => {
          const idx = parseInt(btn.getAttribute('data-idx'));
          cart.splice(idx, 1);
          renderCart();
        };
      });
      document.querySelectorAll('.qty-change').forEach(inp => {
        inp.onchange = () => {
          const idx = parseInt(inp.getAttribute('data-idx'));
          const v = Math.max(1, parseInt(inp.value) || 1);
          cart[idx].qty = v;
          renderCart();
        };
      });
    }

    // add-to-cart
    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.onclick = (e) => {
        const id = parseInt(btn.getAttribute('data-product-id'));
        const name = btn.getAttribute('data-product-name');
        const price = parseFloat(btn.getAttribute('data-product-price'));
        const qty = 1;
        const existing = cart.find(x => x.id === id);
        if (existing) existing.qty += qty;
        else cart.push({ id, name, price, qty });
        renderCart();
      };
    });

    // discounts
    function applyPercentageDiscount(rate, type) {
      const subtotal = calculateSubtotal();
      const discountValue = subtotal * rate;
      document.getElementById('discount').value = discountValue.toFixed(2);
      document.getElementById('discount_type').value = type || '';
      updateTotals();
    }
    function clearDiscount() {
      document.getElementById('discount').value = 0;
      document.getElementById('discount_type').value = '';
      updateTotals();
    }
    document.getElementById('btnSC').onclick = () => applyPercentageDiscount(0.20, 'senior');
    document.getElementById('btnPWD').onclick = () => applyPercentageDiscount(0.20, 'pwd');
    document.getElementById('btnClearDiscount').onclick = () => clearDiscount();

    // cash/change
    document.getElementById('cash').addEventListener('input', updateChangeDisplay);
    function updateChangeDisplay() {
      const cash = parseFloat(document.getElementById('cash').value) || 0;
      const totalText = document.getElementById('totalDisplay').textContent.replace(/[^0-9.-]+/g,"");
      const total = parseFloat(totalText) || 0;
      const change = Math.max(0, cash - total);
      document.getElementById('changeDisplay').value = formatCurrency(change);
    }

    // clear cart
    document.getElementById('clearCart').onclick = () => {
      cart.length = 0;
      clearDiscount();
      document.getElementById('cash').value = 0;
      document.getElementById('changeDisplay').value = '0.00';
      renderCart();
    };

    // submit validation
    document.getElementById('orderForm').onsubmit = (e) => {
      if (cart.length === 0) { alert('Cart is empty.'); e.preventDefault(); return false; }
      const subtotal = calculateSubtotal();
      const discount = parseFloat(document.getElementById('discount').value) || 0;
      const total = Math.max(0, subtotal - discount);
      const cash = parseFloat(document.getElementById('cash').value) || 0;
      if (cash < total) {
        if (!confirm('Cash received is less than total. Continue?')) { e.preventDefault(); return false; }
      }
      return true;
    };

    // Category filter
    document.getElementById('categoryFilter').addEventListener('change', function(){
      const val = this.value;
      const productColumns = document.querySelectorAll('[data-category-id]');
      productColumns.forEach(col => {
        const cat = col.getAttribute('data-category-id') || '';
        if (val === 'all' || String(cat) === String(val)) col.style.display = '';
        else col.style.display = 'none';
      });
    });

    // Update top cart area (count + total)
    function updateTopCart(){
      const count = cart.reduce((s,i)=> s + i.qty, 0);
      const total = cart.reduce((s,i)=> s + i.qty * i.price, 0);
      const navCartText = document.getElementById('navCartText');
      const navCartBadge = document.getElementById('navCartBadge');
      if (navCartText) navCartText.textContent = count + (count===1 ? ' item' : ' items');
      if (navCartBadge) navCartBadge.textContent = '₱ ' + formatCurrency(total);
    }

    document.getElementById("logoutBtn").onclick = function() {
      window.location.href = "startpage.html";
    };

    // initial render
    renderCart();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
