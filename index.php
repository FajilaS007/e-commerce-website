<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="hero fade-in">
  <div class="hero-content">
      <h1>Fresh • Natural • Organic</h1>
      <p>Healthy Living Starts Here. Get the freshest farm produce delivered to your doorstep.</p>
      <a href="products.php" class="btn btn-large"><i class="fas fa-leaf"></i> Shop Now</a>
  </div>
</section>

<section class="features fade-in slide-up">
  <div class="feature-box"><i class="fas fa-tractor fa-2x"></i><h3>Farm Fresh</h3><p>Directly from the farm</p></div>
  <div class="feature-box"><i class="fas fa-seedling fa-2x"></i><h3>100% Organic</h3><p>No chemicals or pesticides</p></div>
  <div class="feature-box"><i class="fas fa-truck-fast fa-2x"></i><h3>Fast Delivery</h3><p>Within 24 hours</p></div>
  <div class="feature-box"><i class="fas fa-shield-halved fa-2x"></i><h3>Secure Checkout</h3><p>100% safe payments</p></div>
</section>

<section class="featured-products section-block bg-light">
  <div class="container text-center">
    <div class="section-title">
        <h2>Featured Products</h2>
        <p>Our top-rated organic goods.</p>
    </div>
    <div class="product-grid">
      <?php
      include 'db.php';
      $result = $mysqli->query('SELECT * FROM products ORDER BY rating DESC, reviews_count DESC LIMIT 4');
      if ($result && $result->num_rows > 0) {
          while ($p = $result->fetch_assoc()) {
              $rating = number_format($p['rating'], 1);
              echo '<div class="product-card">';
              echo '<div class="product-img-wrapper"><img src="'.htmlspecialchars($p['image']).'" alt="'.htmlspecialchars($p['name']).'"></div>';
              echo '<div class="product-info">';
              echo '<h3>'.htmlspecialchars($p['name']).'</h3>';
              echo '<div class="rating"><i class="fas fa-star"></i> '.$rating.'</div>';
              echo '<p class="price">₹'.number_format($p['price'], 2).'</p>';
              echo '<button class="btn add-to-cart" data-product-id="'.(int)$p['id'].'"><i class="fas fa-shopping-cart"></i> Add to Cart</button>';
              echo '</div></div>';
          }
      }
      ?>
    </div>
    <a href="products.php" class="btn btn-outline" style="margin-top: 30px; display: inline-block;">View All Products</a>
  </div>
</section>

<section class="testimonials section-block text-center">
  <div class="container">
      <h2>What Our Customers Say</h2>
      <div class="testimonial-container">
          <div class="testimonial-card">
              <p>"The best organic fruits I've ever tasted! Delivery is always on time."</p>
              <h4>- Sarah J.</h4>
          </div>
          <div class="testimonial-card">
              <p>"I love their cold-pressed oils. Truly pure and natural. Highly recommended!"</p>
              <h4>- Michael T.</h4>
          </div>
          <div class="testimonial-card">
              <p>"Great customer service and amazing quality. My go-to store for organic food."</p>
              <h4>- Priya S.</h4>
          </div>
      </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
