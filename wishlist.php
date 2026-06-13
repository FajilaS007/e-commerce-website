<?php
session_start();
include 'db.php';
$wishlist = $_SESSION['wishlist'] ?? [];
$items = [];
if (!empty($wishlist)) {
    $ids = implode(',', array_map('intval', array_values($wishlist)));
    $result = $mysqli->query("SELECT id, name, price, image, rating, reviews_count FROM products WHERE id IN ($ids)");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wishlist | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<section class="wishlist-section section-block">
  <div class="container">
    <h2><i class="fas fa-heart"></i> Your Wishlist</h2>
    <?php if (empty($items)) : ?>
      <div class="empty-state">
        <i class="far fa-heart fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
        <p>Your wishlist is currently empty.</p>
        <a href="products.php" class="btn">Explore Products</a>
      </div>
    <?php else : ?>
      <div class="product-grid" id="wishlist-grid">
        <?php foreach ($items as $item) : ?>
          <div class="product-card" data-id="<?php echo $item['id']; ?>">
            <div class="product-img-wrapper">
                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" loading="lazy">
                <button class="wishlist-btn active remove-from-wishlist" data-product-id="<?php echo $item['id']; ?>" title="Remove from Wishlist"><i class="fas fa-heart"></i></button>
            </div>
            <div class="product-info">
                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                <div class="rating">
                    <i class="fas fa-star"></i> <?php echo number_format($item['rating'], 1); ?> 
                    <span>(<?php echo $item['reviews_count']; ?>)</span>
                </div>
                <p class="price">₹<?php echo number_format($item['price'], 2); ?></p>
                <button class="btn add-to-cart" data-product-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
