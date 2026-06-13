<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact | OrganicMart</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.contact-section {
    padding: 60px 0;
    background: var(--bg-light);
}
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 50px;
    align-items: start;
}
.contact-info {
    background: var(--bg-white);
    padding: 40px;
    border-radius: 15px;
    box-shadow: var(--box-shadow);
}
.contact-info h3 {
    color: var(--primary-color);
    font-size: 1.8rem;
    margin-bottom: 20px;
    font-weight: 700;
}
.contact-info p.contact-desc {
    color: #666;
    line-height: 1.6;
    margin-bottom: 30px;
}
.contact-details {
    display: flex;
    flex-direction: column;
    gap: 25px;
}
.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}
.contact-item i {
    color: var(--primary-color);
    font-size: 1.3rem;
    background: rgba(40, 143, 78, 0.1);
    padding: 12px;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.contact-item-text h4 {
    font-size: 1.1rem;
    margin-bottom: 5px;
    font-weight: 600;
    color: var(--text-dark);
}
.contact-item-text p {
    margin: 0;
    color: #666;
    font-size: 0.95rem;
}
.contact-form-container {
    background: var(--bg-white);
    padding: 40px;
    border-radius: 15px;
    box-shadow: var(--box-shadow);
}
.contact-form-container h3 {
    color: var(--primary-color);
    font-size: 1.8rem;
    margin-bottom: 10px;
    font-weight: 700;
}
.contact-form-container p.contact-subtitle {
    color: #666;
    margin-bottom: 30px;
    font-size: 0.95rem;
}
.form-group {
    margin-bottom: 22px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text-dark);
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: var(--bg-light);
    color: var(--text-dark);
    outline: none;
    font-size: 0.95rem;
    transition: border-color var(--transition-speed);
}
.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--primary-color);
}
.success-msg {
    color: #27ae60;
    background: #e8f8f0;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
    text-align: center;
    display: none;
    border: 1px solid #c2ebd9;
}
@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .contact-info, .contact-form-container {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="contact-section">
  <div class="container">
      <div class="contact-grid">
          
          <!-- Contact Info Column -->
          <div class="contact-info">
              <h3>Get in Touch</h3>
              <p class="contact-desc">Have questions about our products, delivery, or organic farming? Reach out to us! We are here to help you live a healthier life.</p>
              
              <div class="contact-details">
                  <div class="contact-item">
                      <i class="fas fa-location-dot"></i>
                      <div class="contact-item-text">
                          <h4>Our Location</h4>
                          <p>123 Organic Way, Farmville, Green State, 560001</p>
                      </div>
                  </div>
                  <div class="contact-item">
                      <i class="fas fa-phone"></i>
                      <div class="contact-item-text">
                          <h4>Call Us</h4>
                          <p>+91 98765 43210</p>
                      </div>
                  </div>
                  <div class="contact-item">
                      <i class="fas fa-envelope"></i>
                      <div class="contact-item-text">
                          <h4>Email Us</h4>
                          <p>support@organicmart.com</p>
                      </div>
                  </div>
                  <div class="contact-item">
                      <i class="fas fa-clock"></i>
                      <div class="contact-item-text">
                          <h4>Business Hours</h4>
                          <p>Monday - Saturday: 9:00 AM - 7:00 PM<br>Sunday: Closed</p>
                      </div>
                  </div>
              </div>
          </div>
          
          <!-- Contact Form Column -->
          <div class="contact-form-container">
              <h3>Send a Message</h3>
              <p class="contact-subtitle">Fill out the form below and we will get back to you as soon as possible.</p>
              
              <div id="contact-result" class="success-msg"></div>
              
              <form id="contact-form">
                  <div class="form-group">
                      <label for="name">Your Name</label>
                      <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                  </div>
                  <div class="form-group">
                      <label for="email">Your Email</label>
                      <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                  </div>
                  <div class="form-group">
                      <label for="message">Your Message</label>
                      <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                  </div>
                  <button type="submit" class="btn btn-large w-100" id="contact-btn">
                      <i class="fas fa-paper-plane"></i> Send Message
                  </button>
              </form>
          </div>
          
      </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Handle Form Submission with jQuery -->
<script>
$(document).ready(function() {
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#contact-btn');
        const originalText = $btn.html();
        
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);
        $('#contact-result').hide();

        // Simulate contact form submission
        setTimeout(function() {
            $btn.html(originalText).prop('disabled', false);
            $('#contact-result').html('<i class="fas fa-circle-check"></i> Thank you! Your message has been sent successfully.').fadeIn();
            $('#contact-form')[0].reset();
            
            // Trigger toast notification if the custom showToast function exists
            if (typeof showToast === 'function') {
                showToast('Message sent successfully!');
            }
        }, 1200);
    });
});
</script>
</body>
</html>

