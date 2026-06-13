<?php
session_start();
include 'db.php';
$cart = $_SESSION['cart'] ?? [];
$total = 0;
$items = [];
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = $mysqli->query("SELECT id, name, price, image FROM products WHERE id IN ($ids)");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['quantity'] = $cart[$row['id']];
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $total += $row['subtotal'];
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
<title>Cart | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<section class="cart-section section-block">
  <div class="container">
    <h2><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>
    <?php if (empty($items)) : ?>
      <div class="empty-state">
          <i class="fas fa-cart-arrow-down fa-4x" style="color: #ccc; margin-bottom:20px;"></i>
          <p>Your cart is empty.</p>
          <a href="products.php" class="btn">Continue Shopping</a>
      </div>
    <?php else : ?>
      <div class="cart-container">
          <div class="cart-items">
            <table class="cart-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Subtotal</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item) : ?>
                  <tr data-id="<?php echo $item['id']; ?>">
                    <td class="cart-product-info">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="img" width="50" style="border-radius:8px; margin-right:10px;">
                        <span><?php echo htmlspecialchars($item['name']); ?></span>
                    </td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                      <input type="number" min="1" class="cart-quantity form-control" style="width:70px;" data-product-id="<?php echo $item['id']; ?>" value="<?php echo (int)$item['quantity']; ?>">
                    </td>
                    <td class="subtotal-val">₹<?php echo number_format($item['subtotal'], 2); ?></td>
                    <td><button class="btn btn-icon remove-item" data-product-id="<?php echo $item['id']; ?>" title="Remove Item"><i class="fas fa-trash"></i></button></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="cart-summary">
              <h3>Order Summary</h3>
              <div class="summary-row">
                  <span>Subtotal</span>
                  <span>₹<?php echo number_format($total, 2); ?></span>
              </div>
              <div class="summary-row">
                  <span>Shipping</span>
                  <span>Free</span>
              </div>
              <hr>
              <div class="summary-row total">
                  <span>Total</span>
                  <span>₹<?php echo number_format($total, 2); ?></span>
              </div>
              <button class="btn btn-large w-100 mt-3" id="checkout-btn">Proceed to Checkout</button>
          </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    $('.cart-quantity').on('change', function() {
        const id = $(this).data('product-id');
        const qty = $(this).val();
        $.post('cart-action.php', { action: 'update', product_id: id, quantity: qty }, function() {
            location.reload();
        });
    });
    $('.remove-item').on('click', function() {
        const id = $(this).data('product-id');
        $.post('cart-action.php', { action: 'remove', product_id: id }, function() {
            location.reload();
        });
    });
    $('#checkout-btn').on('click', function() {
        window.location.href = 'checkout.php';
    });
});
</script>
</body>
</html>
