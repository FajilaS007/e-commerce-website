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
<title>Checkout | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.checkout-container { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 20px; text-align: left; }
.checkout-form-section, .order-summary-section { background: var(--bg-white); padding: 30px; border-radius: 15px; box-shadow: var(--box-shadow); }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: var(--bg-light); color: var(--text-dark); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.payment-methods { display: flex; flex-direction: column; gap: 15px; margin-top: 15px; }
.payment-method { border: 1px solid #ddd; padding: 15px; border-radius: 8px; display: flex; align-items: center; cursor: pointer; transition: 0.3s; }
.payment-method:hover { border-color: var(--primary-color); }
.payment-method input { margin-right: 15px; }
.payment-method i { font-size: 1.5rem; margin-left: auto; color: #555; }
.summary-item { display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
.summary-item:last-child { border-bottom: none; }
.summary-total { display: flex; justify-content: space-between; font-size: 1.3rem; font-weight: bold; color: var(--primary-color); margin-top: 20px; }
@media (max-width: 768px) { .checkout-container { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="section-block bg-light">
  <div class="container text-center">
    <div class="section-title">
        <h2><i class="fas fa-credit-card" style="color: var(--primary-color);"></i> Secure Checkout</h2>
        <p>Complete your order securely.</p>
    </div>
    
    <?php if (empty($items)): ?>
      <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: var(--box-shadow);">
          <i class="fas fa-shopping-basket fa-3x" style="color: #ccc; margin-bottom: 20px;"></i>
          <h3>Your cart is empty!</h3>
          <p style="margin-top: 15px; color: #666;">You need to add some products to your cart before proceeding to checkout.</p>
          <br>
          <a href="products.php" class="btn">Return to Shop</a>
      </div>
    <?php else: ?>
      <div class="checkout-container">
          <div class="checkout-form-section">
              <h3 style="margin-bottom: 25px;">Billing Details</h3>
              <form id="checkout-form" action="place-order.php" method="POST">
                  <div class="form-row">
                      <div class="form-group">
                          <label for="fname">First Name</label>
                          <input type="text" id="fname" name="fname" required>
                      </div>
                      <div class="form-group">
                          <label for="lname">Last Name</label>
                          <input type="text" id="lname" name="lname" required>
                      </div>
                  </div>
                  <div class="form-group">
                      <label for="email">Email Address</label>
                      <input type="email" id="email" name="email" required>
                  </div>
                  <div class="form-group">
                      <label for="address">Street Address</label>
                      <input type="text" id="address" name="address" required>
                  </div>
                  <div class="form-row">
                      <div class="form-group">
                          <label for="city">City</label>
                          <input type="text" id="city" name="city" required>
                      </div>
                      <div class="form-group">
                          <label for="zip">Zip / Postal Code</label>
                          <input type="text" id="zip" name="zip" required>
                      </div>
                  </div>
                  
                  <h3 style="margin: 30px 0 20px;">Payment Method</h3>
                  <div class="payment-methods">
                      <label class="payment-method">
                          <input type="radio" name="payment" value="card" checked>
                          <span>Credit / Debit Card</span>
                          <i class="fab fa-cc-visa"></i>
                      </label>
                      <label class="payment-method">
                          <input type="radio" name="payment" value="upi">
                          <span>UPI / Net Banking</span>
                          <i class="fas fa-mobile-alt"></i>
                      </label>
                      <label class="payment-method">
                          <input type="radio" name="payment" value="cod">
                          <span>Cash on Delivery</span>
                          <i class="fas fa-money-bill-wave"></i>
                      </label>
                  </div>
                  
                  <button type="submit" class="btn btn-large w-100" style="margin-top: 30px;">Place Order (₹<?php echo number_format($total, 2); ?>)</button>
              </form>
          </div>
          
          <div class="order-summary-section">
              <h3 style="margin-bottom: 25px;">Order Summary</h3>
              <div class="summary-items">
                  <?php foreach ($items as $item): ?>
                      <div class="summary-item">
                          <div>
                              <strong><?php echo htmlspecialchars($item['name']); ?></strong> x <?php echo $item['quantity']; ?>
                          </div>
                          <div>₹<?php echo number_format($item['subtotal'], 2); ?></div>
                      </div>
                  <?php endforeach; ?>
              </div>
              <div class="summary-item" style="border-top: 2px solid #eee; padding-top: 15px; margin-top: 15px;">
                  <div><strong>Subtotal</strong></div>
                  <div>₹<?php echo number_format($total, 2); ?></div>
              </div>
              <div class="summary-item">
                  <div><strong>Shipping</strong></div>
                  <div>Free</div>
              </div>
              <div class="summary-total">
                  <div>Total</div>
                  <div>₹<?php echo number_format($total, 2); ?></div>
              </div>
          </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
