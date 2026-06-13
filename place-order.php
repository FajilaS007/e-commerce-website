<?php
session_start();
include 'db.php';

// In a real application, you would save the order to the database,
// process the payment through a gateway like Stripe or PayPal,
// and send a confirmation email.

// Clear the cart
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Success | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="section-block bg-light">
  <div class="container text-center">
    <div style="max-width: 600px; margin: 40px auto; background: white; padding: 50px 40px; border-radius: 15px; box-shadow: var(--box-shadow);">
        <i class="fas fa-check-circle" style="color: var(--primary-color); font-size: 5rem; margin-bottom: 20px;"></i>
        <h2 style="margin-bottom: 15px; color: var(--primary-color);">Order Placed Successfully!</h2>
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
            Thank you for shopping at OrganicMart. Your order has been received and is being processed. 
            We will send you an email confirmation shortly.
        </p>
        <a href="products.php" class="btn btn-large">Continue Shopping</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
