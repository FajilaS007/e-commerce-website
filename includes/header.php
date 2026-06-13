<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cartCount += (int)$qty;
    }
}
$wishlistCount = !empty($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<header class="navbar">
  <div class="logo"><a href="index.php">🌱 OrganicMart</a></div>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="categories.php">Categories</a>
    <a href="wishlist.php" title="Wishlist"><i class="fas fa-heart"></i> <span id="wishlist-count">(<?php echo $wishlistCount; ?>)</span></a>
    <a href="cart.php" title="Cart"><i class="fas fa-shopping-cart"></i> <span id="cart-count">(<?php echo $cartCount; ?>)</span></a>
    <a href="contact.php">Contact</a>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <div style="display: inline-block; position: relative; margin-left: 10px;">
            <span style="color: rgba(255,255,255,0.9); font-weight: 500; margin-right: 10px;">
                <i class="fas fa-user-circle"></i> Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            <a href="logout.php" title="Logout" style="color: #ffcccc;"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    <?php else: ?>
        <a href="login.php" style="margin-left: 10px;"><i class="fas fa-user"></i> Login</a>
    <?php endif; ?>
    
    <button id="theme-toggle" class="theme-btn" title="Toggle Dark/Light Mode" style="margin-left: 10px;"><i class="fas fa-moon"></i></button>
  </nav>
</header>
