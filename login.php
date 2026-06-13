<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.auth-container { max-width: 400px; margin: 60px auto; background: var(--bg-white); padding: 40px; border-radius: 15px; box-shadow: var(--box-shadow); text-align: left; }
.auth-container h2 { text-align: center; color: var(--primary-color); margin-bottom: 30px; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
.form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: var(--bg-light); color: var(--text-dark); outline: none; }
.form-group input:focus { border-color: var(--primary-color); }
.auth-links { text-align: center; margin-top: 20px; }
.auth-links a { color: var(--primary-color); text-decoration: none; font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }
.error-msg { color: var(--danger-color); background: #fce4e4; padding: 10px; border-radius: 5px; margin-bottom: 20px; display: none; text-align: center; }
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="section-block bg-light" style="min-height: 80vh; padding-top: 20px;">
  <div class="container">
      <div class="auth-container">
          <h2><i class="fas fa-sign-in-alt"></i> Welcome Back</h2>
          <div id="login-error" class="error-msg"></div>
          <form id="login-form">
              <input type="hidden" name="action" value="login">
              <div class="form-group">
                  <label for="email">Email Address</label>
                  <input type="email" id="email" name="email" required placeholder="Enter your email">
              </div>
              <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" id="password" name="password" required placeholder="Enter your password">
              </div>
              <button type="submit" class="btn btn-large w-100" id="login-btn">Login</button>
          </form>
          <div class="auth-links">
              <p>Don't have an account? <a href="register.php">Register here</a></p>
          </div>
      </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#login-btn');
        $btn.text('Logging in...').prop('disabled', true);
        
        $.post('auth-action.php', $(this).serialize(), function(response) {
            if (response.success) {
                window.location.href = response.redirect;
            } else {
                $('#login-error').text(response.message).show();
                $btn.text('Login').prop('disabled', false);
            }
        }, 'json').fail(function() {
            $('#login-error').text('An error occurred. Please try again.').show();
            $btn.text('Login').prop('disabled', false);
        });
    });
});
</script>
</body>
</html>
