<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories | OrganicMart</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <section class="categories section-block bg-light">
    <div class="container text-center">
      <div class="section-title">
        <h2>Shop by Category</h2>
        <p>Explore our wide range of organic products.</p>
      </div>
      <div class="category-grid">
        <?php
        // Mapping static images for categories based on name
        $catImages = [
          'Fruits' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&q=80&w=600&h=400',
          'Vegetables' => 'https://images.unsplash.com/photo-1597362925123-77861d3fbac7?auto=format&fit=crop&q=80&w=600&h=400',
          'Beauty Products' => 'https://thumbs.dreamstime.com/b/cosmetic-skin-care-products-body-lotion-hair-shampoo-body-wash-green-leaves-as-background-natural-eco-beauty-organic-skin-318494018.jpg',
          'Oils' => 'https://orientana.pl/cdn/shop/articles/oleje-roslinne-w-kosmetykach-naturalnych_878140f8-9745-4a69-9edc-f184960f78ba.webp?v=1770984310',
          'Fresh Juices' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS1T2XwZ7hFtAUPO5Dcynt4Je2utjTb2XcIFA&s',
          'Herbal Items' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9URPZOy7H9FyhHxeibAIBpKT2_uoVRBGIew&s'
        ];

        $result = $mysqli->query('SELECT id, name FROM categories');
        if ($result && $result->num_rows > 0) {
          while ($cat = $result->fetch_assoc()) {
            $img = isset($catImages[$cat['name']]) ? $catImages[$cat['name']] : 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=600&h=400&fit=crop';
            echo '<a href="products.php?cat_id=' . (int) $cat['id'] . '" class="category-card" style="text-decoration:none;">';
            echo '<img src="' . $img . '" alt="' . htmlspecialchars($cat['name']) . '">';
            echo '<h3>' . htmlspecialchars($cat['name']) . '</h3>';
            echo '</a>';
          }
        }
        ?>
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>
</body>

</html>