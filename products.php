<?php
session_start();
include 'db.php';
$wishlistIds = $_SESSION['wishlist'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
    // Pass PHP wishlist data to JS for initial rendering
    window.userWishlist = <?php echo json_encode(array_values($wishlistIds)); ?>;
</script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="products section-block">
  <div class="container">
    <div class="section-title text-center">
        <h2>Our Products</h2>
        <p>Fresh from the farm to your table.</p>
    </div>

    <div class="filter-bar">
      <div class="search-box">
          <i class="fas fa-search"></i>
          <input type="text" id="search-input" placeholder="Search for products...">
      </div>
      <div class="category-select">
          <select id="category-filter">
              <option value="0">All Categories</option>
              <?php
              $cats = $mysqli->query('SELECT id, name FROM categories');
              while ($c = $cats->fetch_assoc()) {
                  echo '<option value="'.$c['id'].'">'.htmlspecialchars($c['name']).'</option>';
              }
              ?>
          </select>
      </div>
    </div>

    <!-- Product Grid for AJAX -->
    <div class="product-grid" id="ajax-product-grid">
        <!-- Products loaded via JS -->
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
