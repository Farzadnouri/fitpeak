<?php
include 'db_connect.php';

$message = '';
$msgType = '';

// ===== HANDLE POST ACTIONS =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? trim($_POST['action']) : '';

    // ---- ADD (INSERT) ----
    if ($action === 'add') {
        $categoryID  = isset($_POST['categoryID'])  ? (int)trim($_POST['categoryID'])    : 0;
        $productCode = isset($_POST['productCode'])  ? trim($_POST['productCode'])        : '';
        $productName = isset($_POST['productName'])  ? trim($_POST['productName'])        : '';
        $listPrice   = isset($_POST['listPrice'])    ? (float)trim($_POST['listPrice'])   : 0;

        // Nested if/else validation
        if ($categoryID <= 0) {
            $message = 'Please select a category.';
            $msgType = 'error';
        } elseif (strlen($productCode) < 2) {
            $message = 'Product code must be at least 2 characters.';
            $msgType = 'error';
        } elseif (strlen($productName) < 2) {
            $message = 'Product name must be at least 2 characters.';
            $msgType = 'error';
        } elseif ($listPrice <= 0) {
            $message = 'List price must be greater than 0.';
            $msgType = 'error';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO Products (categoryID, productCode, productName, listPrice)
                 VALUES (:cat, :code, :name, :price)"
            );
            $stmt->execute([
                ':cat'   => $categoryID,
                ':code'  => $productCode,
                ':name'  => $productName,
                ':price' => $listPrice
            ]);
            $message = 'Product "' . $productName . '" added successfully!';
            $msgType = 'success';
        }

    // ---- DELETE ----
    } elseif ($action === 'delete') {
        $productID = isset($_POST['productID']) ? (int)$_POST['productID'] : 0;
        if ($productID > 0) {
            // data structure: stack
            $deletedStack = [];
            array_push($deletedStack, $productID);

            $stmt = $pdo->prepare("DELETE FROM Products WHERE productID = :id");
            $stmt->execute([':id' => $productID]);
            $message = 'Product deleted successfully.';
            $msgType = 'success';
        } else {
            $message = 'Invalid product ID.';
            $msgType = 'error';
        }

    // ---- MODIFY (UPDATE) ----
    } elseif ($action === 'modify') {
        $productID    = isset($_POST['productID'])    ? (int)$_POST['productID']          : 0;
        $newProductID = isset($_POST['newProductID']) ? (int)$_POST['newProductID']       : 0;
        $productName  = isset($_POST['productName'])  ? trim($_POST['productName'])       : '';
        $listPrice    = isset($_POST['listPrice'])    ? (float)trim($_POST['listPrice'])  : 0;
        $categoryID   = isset($_POST['categoryID'])  ? (int)$_POST['categoryID']         : 0;

        if ($productID <= 0) {
            $message = 'Invalid product ID.';
            $msgType = 'error';
        } elseif ($newProductID <= 0) {
            $message = 'New product ID must be a positive number.';
            $msgType = 'error';
        } elseif (strlen($productName) < 2) {
            $message = 'Product name must be at least 2 characters.';
            $msgType = 'error';
        } elseif ($listPrice <= 0) {
            $message = 'List price must be greater than 0.';
            $msgType = 'error';
        } else {
            // Check if new ID is already taken by a different product
            $idConflict = false;
            if ($newProductID !== $productID) {
                $chk = $pdo->prepare("SELECT productID FROM Products WHERE productID = :newid");
                $chk->execute([':newid' => $newProductID]);
                $idConflict = (bool)$chk->fetch();
            }
            if ($idConflict) {
                $message = 'ID ' . $newProductID . ' is already in use by another product.';
                $msgType = 'error';
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE Products SET productID = :newid, productName = :name, listPrice = :price, categoryID = :cat
                     WHERE productID = :id"
                );
                $stmt->execute([
                    ':newid' => $newProductID,
                    ':name'  => $productName,
                    ':price' => $listPrice,
                    ':cat'   => $categoryID,
                    ':id'    => $productID
                ]);
                $message = 'Product updated successfully!';
                $msgType = 'success';
            }
        }
    }
}

// ===== SORT ORDER =====
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'asc';
$orderBy = ($sort === 'desc') ? 'DESC' : 'ASC';

// ===== SELECT all products with category name (JOIN) =====
$stmt = $pdo->query(
    "SELECT p.productID, p.productCode, p.productName, p.listPrice,
            c.categoryID, c.categoryName
     FROM Products p
     JOIN Categories c ON p.categoryID = c.categoryID
     ORDER BY p.productName $orderBy"
);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);   // array of products

// ===== Fetch categories for dropdowns =====
$catStmt    = $pdo->query("SELECT * FROM Categories ORDER BY categoryName");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// ===== Fetch product for modify form =====
$modifyProduct = null;
if (isset($_GET['modify_id']) && is_numeric($_GET['modify_id'])) {
    $modifyID = (int)$_GET['modify_id'];
    $mStmt    = $pdo->prepare("SELECT * FROM Products WHERE productID = :id");
    $mStmt->execute([':id' => $modifyID]);
    $modifyProduct = $mStmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Store Manager – FitPeak</title>
  <link href="css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/global.css" />
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="css/responsive.css" />
</head>
<body>

  <a href="#main-content" class="visually-hidden-focusable"
     style="position:absolute;top:-40px;left:0;background:#e8ff00;color:black;padding:8px 16px;z-index:9999;border-radius:0 0 6px 0;font-weight:700;transition:top 0.2s;"
     onfocus="this.style.top='0'" onblur="this.style.top='-40px'">Skip to main content</a>

  <!-- ===== NAVBAR ===== -->
  <nav class="top-navbar" role="navigation" aria-label="Main navigation">
    <div class="navdiv">
      <div class="logo">
        <a href="index.html" aria-label="FitPeak Home">FIT<span>peak</span></a>
      </div>
      <button class="hamburger" id="hamburger-btn"
              aria-label="Open navigation menu"
              aria-expanded="false"
              onclick="toggleMenu()">
        <span></span><span></span><span></span>
      </button>
      <ul class="nav-links" id="nav-menu">
        <li><a href="index.html">Home</a></li>
        <li><a href="programs.html">Plans</a></li>
        <li><a href="products.php" class="active-link">Store</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="signup.html" class="signup-btn">Sign Up / Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- ===== BANNER ===== -->
  <header class="page-banner">
    <div class="container">
      <h1 class="banner-title">FitPeak <span>Store Manager</span></h1>
      <p class="banner-sub">Database-driven product management — SELECT · ADD · MODIFY · DELETE · SORT</p>
    </div>
  </header>

  <main id="main-content">
  <section class="db-section">
  <div class="container">

    <!-- ===== STATUS MESSAGE ===== -->
    <?php if ($message): ?>
      <div class="<?= $msgType === 'success' ? 'msg-success' : 'msg-error' ?>">
        <?= $message ?>
      </div>
    <?php endif; ?>

    <!-- ===== PRODUCT LIST (SELECT + SORT) ===== -->
    <div class="db-card">
      <div class="db-heading">📦 Product List</div>

      <!-- Sort buttons -->
      <div class="sort-bar">
        <span>Sort by name:</span>
        <a href="products.php?sort=asc"
           class="db-btn db-btn-sort <?= $sort === 'asc' ? 'db-btn-primary' : '' ?>">
          ▲ A → Z
        </a>
        <a href="products.php?sort=desc"
           class="db-btn db-btn-sort <?= $sort === 'desc' ? 'db-btn-primary' : '' ?>">
          ▼ Z → A
        </a>
        <button class="db-btn db-btn-primary" id="toggle-add-btn"
                onclick="toggleAddForm()">
          ➕ Add New Product
        </button>
      </div>

      <!-- Product table -->
      <div class="table-responsive">
        <table class="db-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Code</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // for loop to iterate through products array
            for ($i = 0; $i < count($products); $i++):
                $p = $products[$i];
            ?>
            <tr>
              <td><?= htmlspecialchars($p['productID']) ?></td>
              <td><?= htmlspecialchars($p['productCode']) ?></td>
              <td><?= htmlspecialchars($p['productName']) ?></td>
              <td><span class="category-badge"><?= htmlspecialchars($p['categoryName']) ?></span></td>
              <td>$<?= htmlspecialchars($p['listPrice']) ?></td>
              <td>
                <a href="products.php?modify_id=<?= $p['productID'] ?>&sort=<?= $sort ?>"
                   class="db-btn db-btn-modify">
                  ✏ Modify
                </a>
                <form method="POST" style="display:inline;"
                      onsubmit="return confirm('Delete \"<?= htmlspecialchars(addslashes($p['productName'])) ?>\"? This cannot be undone.');">
                  <input type="hidden" name="action"    value="delete" />
                  <input type="hidden" name="productID" value="<?= $p['productID'] ?>" />
                  <button type="submit" class="db-btn db-btn-delete">
                    🗑 Delete
                  </button>
                </form>
              </td>
            </tr>
            <?php endfor; ?>

            <?php if (count($products) === 0): ?>
            <tr>
              <td colspan="6" style="text-align:center;color:#555;padding:30px;">
                No products found. Add one below.
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div><!-- /db-card -->

    <!-- ===== ADD PRODUCT FORM (hidden by default, shown via JS) ===== -->
    <div id="add-form-section" class="db-card" style="display:none;">
      <div class="db-heading">➕ Add New Product</div>
      <form method="POST" id="add-form" novalidate>
        <input type="hidden" name="action" value="add" />

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="add-category" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Category *</label>
            <select id="add-category" name="categoryID" class="db-select" required>
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['categoryID'] ?>">
                  <?= htmlspecialchars($cat['categoryName']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label for="add-code" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Product Code *</label>
            <input type="text" id="add-code" name="productCode" class="db-input"
                   placeholder="e.g. SUP-010" required />
          </div>

          <div class="col-12">
            <label for="add-name" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Product Name *</label>
            <input type="text" id="add-name" name="productName" class="db-input"
                   placeholder="e.g. Whey Protein 1kg" required />
          </div>

          <div class="col-12 col-md-4">
            <label for="add-price" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">List Price ($) *</label>
            <input type="number" id="add-price" name="listPrice" class="db-input"
                   placeholder="e.g. 49.99" step="0.01" min="0.01" required />
          </div>

          <div class="col-12" style="margin-top:5px;">
            <button type="submit" class="db-btn db-btn-primary" style="padding:10px 24px;font-size:0.9rem;">
              ✔ Add Product
            </button>
            <button type="button" class="db-btn db-btn-back" style="padding:10px 24px;font-size:0.9rem;margin-left:8px;"
                    onclick="toggleAddForm()">
              ✕ Cancel
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- ===== MODIFY PRODUCT FORM (shown when modify_id is in URL) ===== -->
    <?php if ($modifyProduct): ?>
    <div class="db-card" style="border-left:4px solid #007bff;">
      <div class="db-heading">✏ Modify Product — <?= htmlspecialchars($modifyProduct['productName']) ?></div>
      <form method="POST" novalidate>
        <input type="hidden" name="action"    value="modify" />
        <input type="hidden" name="productID" value="<?= $modifyProduct['productID'] ?>" />

        <div class="row g-3">
          <div class="col-12 col-md-3">
            <label for="mod-id" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Product ID *</label>
            <input type="number" id="mod-id" name="newProductID" class="db-input"
                   value="<?= htmlspecialchars($modifyProduct['productID']) ?>" min="1" required />
          </div>

          <div class="col-12 col-md-6">
            <label for="mod-category" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Category *</label>
            <select id="mod-category" name="categoryID" class="db-select" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['categoryID'] ?>"
                  <?= $cat['categoryID'] == $modifyProduct['categoryID'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['categoryName']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Product Code (read-only)</label>
            <input type="text" class="db-input" value="<?= htmlspecialchars($modifyProduct['productCode']) ?>" readonly
                   style="opacity:0.5;cursor:not-allowed;" />
          </div>

          <div class="col-12">
            <label for="mod-name" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">Product Name *</label>
            <input type="text" id="mod-name" name="productName" class="db-input"
                   value="<?= htmlspecialchars($modifyProduct['productName']) ?>" required />
          </div>

          <div class="col-12 col-md-4">
            <label for="mod-price" style="color:#aaa;font-size:0.85rem;display:block;margin-bottom:5px;">List Price ($) *</label>
            <input type="number" id="mod-price" name="listPrice" class="db-input"
                   value="<?= $modifyProduct['listPrice'] ?>" step="0.01" min="0.01" required />
          </div>

          <div class="col-12" style="margin-top:5px;">
            <button type="submit" class="db-btn db-btn-modify" style="padding:10px 24px;font-size:0.9rem;">
              💾 Save Changes
            </button>
            <a href="products.php?sort=<?= $sort ?>" class="db-btn db-btn-back" style="padding:10px 24px;font-size:0.9rem;margin-left:8px;">
              ✕ Cancel
            </a>
          </div>
        </div>
      </form>
    </div>
    <?php endif; ?>

  </div><!-- /container -->
  </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer role="contentinfo">
    <div class="container">
      <div class="row g-4">
        <div class="col-6 col-md-3">
          <p class="footer-logo">FIT<span>peak</span></p>
          <p class="footer-ack">Empowering everyone to reach their personal peak.</p>
        </div>
        <div class="col-6 col-md-3">
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="programs.html">Plans</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="products.php">Store</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-3">
          <h4 class="footer-heading">Contact</h4>
          <ul class="footer-links">
            <li>📧 hello@fitpeak.com</li>
            <li>📍 Adelaide, Australia</li>
            <li>📞 +61 400 000 000</li>
          </ul>
        </div>
        <div class="col-6 col-md-3">
          <h4 class="footer-heading">Acknowledgement</h4>
          <p class="footer-ack">We acknowledge the Kaurna people and pay respects to Elders past, present, and emerging.</p>
          <p class="footer-copy">&copy; 2026 FitPeak. All rights reserved.</p>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>
  <script>
    // Toggle the Add Product form (JS click event + show/hide logic)
    function toggleAddForm() {
      const section = document.getElementById('add-form-section');
      const btn     = document.getElementById('toggle-add-btn');
      const visible = section.style.display === 'block';
      section.style.display = visible ? 'none' : 'block';
      btn.textContent = visible ? '➕ Add New Product' : '✕ Hide Form';
    }

    // Client-side validation for Add form before submitting
    document.getElementById('add-form').addEventListener('submit', function (e) {
      const cat   = document.getElementById('add-category').value;
      const code  = document.getElementById('add-code').value.trim();
      const name  = document.getElementById('add-name').value.trim();
      const price = parseFloat(document.getElementById('add-price').value);

      if (!cat || !code || !name || isNaN(price) || price <= 0) {
        e.preventDefault();
        alert('Please fill in all required fields with valid values.');
      }
    });
  </script>
</body>
</html>
