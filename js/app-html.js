// Core client-side JS for static HTML OrganicMart site
$(document).ready(function() {
    // ---- State Retrieval Helpers ----
    const getCart = () => JSON.parse(localStorage.getItem('organic_mart_cart')) || {};
    const saveCart = (cart) => localStorage.setItem('organic_mart_cart', JSON.stringify(cart));
    
    const getWishlist = () => JSON.parse(localStorage.getItem('organic_mart_wishlist')) || [];
    const saveWishlist = (wishlist) => localStorage.setItem('organic_mart_wishlist', JSON.stringify(wishlist));
    
    const getCurrentUser = () => JSON.parse(localStorage.getItem('organic_mart_current_user')) || null;
    const saveCurrentUser = (user) => localStorage.setItem('organic_mart_current_user', JSON.stringify(user));
    
    const getUsers = () => JSON.parse(localStorage.getItem('organic_mart_users')) || [
        // Default mock user
        { name: "Demo User", email: "user@example.com", password: "password123" }
    ];
    const saveUsers = (users) => localStorage.setItem('organic_mart_users', JSON.stringify(users));

    // ---- Toast Notification ----
    const showToast = (message, type = 'success') => {
        const toast = $(`<div class="toast toast-${type}">${message}</div>`);
        $('body').append(toast);
        setTimeout(() => {
            toast.addClass('show');
            setTimeout(() => {
                toast.removeClass('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }, 10);
    };

    // ---- Inject Template Header & Footer ----
    const currentUser = getCurrentUser();
    const cart = getCart();
    const wishlist = getWishlist();

    const totalCartCount = Object.values(cart).reduce((sum, qty) => sum + parseInt(qty), 0);
    const wishlistCount = wishlist.length;

    let userAreaHTML = '';
    if (currentUser) {
        userAreaHTML = `
            <div style="display: inline-block; position: relative; margin-left: 10px;">
                <span style="color: rgba(255,255,255,0.9); font-weight: 500; margin-right: 10px;">
                    <i class="fas fa-user-circle"></i> Hi, ${escapeHtml(currentUser.name)}
                </span>
                <a href="#" id="html-logout" title="Logout" style="color: #ffcccc; margin-left: 5px; text-decoration: none;"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        `;
    } else {
        userAreaHTML = `<a href="login.html" style="margin-left: 10px;"><i class="fas fa-user"></i> Login</a>`;
    }

    const headerHTML = `
    <header class="navbar">
      <div class="logo"><a href="index.html">🌱 OrganicMart</a></div>
      <nav>
        <a href="index.html">Home</a>
        <a href="products.html">Products</a>
        <a href="categories.html">Categories</a>
        <a href="wishlist.html" title="Wishlist"><i class="fas fa-heart"></i> <span id="wishlist-count">(${wishlistCount})</span></a>
        <a href="cart.html" title="Cart"><i class="fas fa-shopping-cart"></i> <span id="cart-count">(${totalCartCount})</span></a>
        <a href="contact.html">Contact</a>
        <span id="user-nav-area">${userAreaHTML}</span>
        <button id="theme-toggle" class="theme-btn" title="Toggle Dark/Light Mode" style="margin-left: 10px;"><i class="fas fa-moon"></i></button>
      </nav>
    </header>
    `;

    const footerHTML = `
    <footer class="main-footer">
      <div class="footer-container">
        <div class="footer-col">
            <h3>🌱 OrganicMart</h3>
            <p>Eat Healthy • Live Healthy. Providing the best organic products directly from the farm to your doorstep.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Quick Links</h3>
            <a href="about.html">About Us</a>
            <a href="products.html">Shop Now</a>
            <a href="terms.html">Terms & Conditions</a>
            <a href="privacy.html">Privacy Policy</a>
        </div>
        <div class="footer-col newsletter-col">
            <h3>Newsletter</h3>
            <p>Subscribe to get updates on new products and offers.</p>
            <form id="newsletter-form">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Subscribe</button>
            </form>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© ${new Date().getFullYear()} OrganicMart | All Rights Reserved.</p>
      </div>
    </footer>
    `;

    // Inject header and footer elements
    if ($('#header-placeholder').length) {
        $('#header-placeholder').replaceWith(headerHTML);
    }
    if ($('#footer-placeholder').length) {
        $('#footer-placeholder').replaceWith(footerHTML);
    }

    // ---- Dark Mode Toggle ----
    const initDarkMode = () => {
        if (localStorage.getItem('darkMode') === 'true') {
            $('body').addClass('dark-mode');
            $('#theme-toggle i').removeClass('fa-moon').addClass('fa-sun');
        }
    };
    initDarkMode();

    $(document).on('click', '#theme-toggle', function() {
        $('body').toggleClass('dark-mode');
        const isDark = $('body').hasClass('dark-mode');
        localStorage.setItem('darkMode', isDark);
        $('#theme-toggle i').toggleClass('fa-moon', !isDark).toggleClass('fa-sun', isDark);
    });

    // ---- Update Counts UI ----
    const updateHeaderCounts = () => {
        const c = getCart();
        const w = getWishlist();
        const total = Object.values(c).reduce((sum, qty) => sum + parseInt(qty), 0);
        $('#cart-count').text(`(${total})`);
        $('#wishlist-count').text(`(${w.length})`);
    };

    // ---- Logout Handler ----
    $(document).on('click', '#html-logout', function(e) {
        e.preventDefault();
        saveCurrentUser(null);
        showToast('Logged out successfully.');
        setTimeout(() => {
            window.location.href = 'index.html';
        }, 1000);
    });

    // ---- Add to Cart Handler ----
    $(document).on('click', '.add-to-cart', function() {
        const btn = $(this);
        const productId = parseInt(btn.data('product-id'));
        const originalText = btn.html();
        
        btn.html('<i class="fas fa-spinner fa-spin"></i> Adding...');
        btn.prop('disabled', true);

        setTimeout(() => {
            const c = getCart();
            c[productId] = (c[productId] || 0) + 1;
            saveCart(c);
            updateHeaderCounts();
            
            btn.html(originalText);
            btn.prop('disabled', false);
            showToast('Item added to cart!');
        }, 400);
    });

    // ---- Wishlist Actions ----
    $(document).on('click', '.add-to-wishlist', function() {
        const btn = $(this);
        const productId = parseInt(btn.data('product-id'));
        let w = getWishlist();
        
        if (!w.includes(productId)) {
            w.push(productId);
            saveWishlist(w);
        }
        btn.removeClass('add-to-wishlist far').addClass('remove-from-wishlist active fas');
        btn.find('i').removeClass('far').addClass('fas');
        updateHeaderCounts();
        showToast('Added to wishlist!');
    });

    $(document).on('click', '.remove-from-wishlist', function() {
        const btn = $(this);
        const productId = parseInt(btn.data('product-id'));
        let w = getWishlist();
        
        w = w.filter(id => id !== productId);
        saveWishlist(w);
        
        btn.removeClass('remove-from-wishlist active fas').addClass('add-to-wishlist far');
        btn.find('i').removeClass('fas').addClass('far');
        updateHeaderCounts();
        showToast('Removed from wishlist!');
        
        if ($('#wishlist-grid').length) {
            btn.closest('.product-card').fadeOut(300, function() { 
                $(this).remove();
                if ($('#wishlist-grid').children().length === 0) {
                    $('.wishlist-section .container').html(`
                        <h2><i class="fas fa-heart"></i> Your Wishlist</h2>
                        <div class="empty-state">
                            <i class="far fa-heart fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
                            <p>Your wishlist is currently empty.</p>
                            <a href="products.html" class="btn">Explore Products</a>
                        </div>
                    `);
                }
            });
        }
    });

    // ---- Newsletter Submit ----
    $(document).on('submit', '#newsletter-form', function(e) {
        e.preventDefault();
        const form = $(this);
        const email = form.find('input[name="email"]').val();
        const btn = form.find('button');
        const originalText = btn.html();

        btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

        setTimeout(() => {
            btn.html(originalText).prop('disabled', false);
            showToast('Subscribed successfully! Thank you.', 'success');
            form[0].reset();
        }, 800);
    });

    // ---- Dynamic Page Renders ----

    // 1. Home Page Featured Products
    if ($('#featured-products-grid').length) {
        const grid = $('#featured-products-grid');
        grid.empty();
        // Sort products by rating descending, then reviews count descending, limit 4
        const featured = [...productsData]
            .sort((a, b) => (b.rating - a.rating) || (b.reviews_count - a.reviews_count))
            .slice(0, 4);

        featured.forEach(p => {
            grid.append(renderProductCard(p));
        });
    }

    // 2. Categories List Page
    if ($('#categories-page-grid').length) {
        const grid = $('#categories-page-grid');
        grid.empty();
        categoriesData.forEach(c => {
            grid.append(`
                <a href="products.html?cat_id=${c.id}" class="category-card" style="text-decoration:none;">
                    <img src="${c.image}" alt="${escapeHtml(c.name)}">
                    <h3>${escapeHtml(c.name)}</h3>
                </a>
            `);
        });
    }

    // 3. Products Filter & Search Page
    if ($('#ajax-product-grid').length) {
        // Load category options into filter dropdown
        const catFilter = $('#category-filter');
        catFilter.empty().append('<option value="0">All Categories</option>');
        categoriesData.forEach(c => {
            catFilter.append(`<option value="${c.id}">${escapeHtml(c.name)}</option>`);
        });

        // Check for category filter in URL
        const urlParams = new URLSearchParams(window.location.search);
        const catId = urlParams.get('cat_id');
        if (catId) {
            catFilter.val(catId);
        }

        // Search and filter executor
        const performProductFilter = () => {
            const searchVal = $('#search-input').val().toLowerCase().trim();
            const catVal = parseInt(catFilter.val());
            const grid = $('#ajax-product-grid');
            
            grid.html('<div class="spinner"><i class="fas fa-spinner fa-spin fa-3x"></i></div>');

            setTimeout(() => {
                const filtered = productsData.filter(p => {
                    const matchesSearch = p.name.toLowerCase().includes(searchVal) || p.description.toLowerCase().includes(searchVal);
                    const matchesCategory = catVal === 0 || p.category_id === catVal;
                    return matchesSearch && matchesCategory;
                });

                grid.empty();
                if (filtered.length === 0) {
                    grid.html('<p class="empty-state">No products found.</p>');
                    return;
                }

                filtered.forEach(p => {
                    grid.append(renderProductCard(p));
                });
            }, 300);
        };

        $('#search-input').on('keyup', debounce(performProductFilter, 300));
        catFilter.on('change', performProductFilter);

        // Initial Load
        performProductFilter();
    }

    // 4. Cart List Page
    if ($('#cart-page-container').length) {
        renderCartPage();
    }

    function renderCartPage() {
        const c = getCart();
        const container = $('#cart-page-container');
        container.empty();

        const productIds = Object.keys(c).map(id => parseInt(id));
        const cartItems = productsData.filter(p => productIds.includes(p.id)).map(p => {
            return {
                ...p,
                quantity: parseInt(c[p.id]),
                subtotal: p.price * parseInt(c[p.id])
            };
        });

        if (cartItems.length === 0) {
            container.html(`
                <div class="empty-state">
                    <i class="fas fa-cart-arrow-down fa-4x" style="color: #ccc; margin-bottom:20px;"></i>
                    <p>Your cart is empty.</p>
                    <a href="products.html" class="btn">Continue Shopping</a>
                </div>
            `);
            return;
        }

        let total = 0;
        let tbodyHTML = '';
        
        cartItems.forEach(item => {
            total += item.subtotal;
            tbodyHTML += `
                <tr data-id="${item.id}">
                    <td class="cart-product-info">
                        <img src="${item.image}" alt="${escapeHtml(item.name)}" width="50" style="border-radius:8px; margin-right:10px;">
                        <span>${escapeHtml(item.name)}</span>
                    </td>
                    <td>₹${item.price.toFixed(2)}</td>
                    <td>
                      <input type="number" min="1" class="cart-quantity-input form-control" style="width:70px;" data-product-id="${item.id}" value="${item.quantity}">
                    </td>
                    <td class="subtotal-val">₹${item.subtotal.toFixed(2)}</td>
                    <td><button class="btn btn-icon remove-cart-item-btn" data-product-id="${item.id}" title="Remove Item"><i class="fas fa-trash"></i></button></td>
                </tr>
            `;
        });

        const cartLayoutHTML = `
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
                    ${tbodyHTML}
                  </tbody>
                </table>
              </div>
              <div class="cart-summary">
                  <h3>Order Summary</h3>
                  <div class="summary-row">
                      <span>Subtotal</span>
                      <span>₹${total.toFixed(2)}</span>
                  </div>
                  <div class="summary-row">
                      <span>Shipping</span>
                      <span>Free</span>
                  </div>
                  <hr>
                  <div class="summary-row total">
                      <span>Total</span>
                      <span>₹${total.toFixed(2)}</span>
                  </div>
                  <button class="btn btn-large w-100 mt-3" id="checkout-btn">Proceed to Checkout</button>
              </div>
          </div>
        `;

        container.html(cartLayoutHTML);
    }

    // Bind Cart modifications
    $(document).on('change', '.cart-quantity-input', function() {
        const id = parseInt($(this).data('product-id'));
        const qty = Math.max(1, parseInt($(this).val()) || 1);
        const c = getCart();
        c[id] = qty;
        saveCart(c);
        updateHeaderCounts();
        renderCartPage();
    });

    $(document).on('click', '.remove-cart-item-btn', function() {
        const id = parseInt($(this).data('product-id'));
        const c = getCart();
        delete c[id];
        saveCart(c);
        updateHeaderCounts();
        renderCartPage();
        showToast('Item removed from cart!');
    });

    $(document).on('click', '#checkout-btn', function() {
        window.location.href = 'checkout.html';
    });

    // 5. Wishlist Page Renders
    if ($('#wishlist-page-container').length) {
        renderWishlistPage();
    }

    function renderWishlistPage() {
        const w = getWishlist();
        const container = $('#wishlist-page-container');
        container.empty();

        const wishItems = productsData.filter(p => w.includes(p.id));

        if (wishItems.length === 0) {
            container.html(`
                <div class="empty-state">
                    <i class="far fa-heart fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
                    <p>Your wishlist is currently empty.</p>
                    <a href="products.html" class="btn">Explore Products</a>
                </div>
            `);
            return;
        }

        let gridHTML = '<div class="product-grid" id="wishlist-grid">';
        wishItems.forEach(item => {
            gridHTML += renderProductCard(item);
        });
        gridHTML += '</div>';

        container.html(gridHTML);
    }

    // 6. Checkout Page Renders
    if ($('#checkout-page-container').length) {
        renderCheckoutPage();
    }

    function renderCheckoutPage() {
        const c = getCart();
        const container = $('#checkout-page-container');
        container.empty();

        const productIds = Object.keys(c).map(id => parseInt(id));
        const cartItems = productsData.filter(p => productIds.includes(p.id)).map(p => {
            return {
                ...p,
                quantity: parseInt(c[p.id]),
                subtotal: p.price * parseInt(c[p.id])
            };
        });

        if (cartItems.length === 0) {
            container.html(`
              <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: var(--box-shadow);">
                  <i class="fas fa-shopping-basket fa-3x" style="color: #ccc; margin-bottom: 20px;"></i>
                  <h3>Your cart is empty!</h3>
                  <p style="margin-top: 15px; color: #666;">You need to add some products to your cart before proceeding to checkout.</p>
                  <br>
                  <a href="products.html" class="btn">Return to Shop</a>
              </div>
            `);
            return;
        }

        let total = 0;
        let summaryItemsHTML = '';
        cartItems.forEach(item => {
            total += item.subtotal;
            summaryItemsHTML += `
                <div class="summary-item">
                    <div>
                        <strong>${escapeHtml(item.name)}</strong> x ${item.quantity}
                    </div>
                    <div>₹${item.subtotal.toFixed(2)}</div>
                </div>
            `;
        });

        // Set default values for forms if user logged in
        const cUser = getCurrentUser();
        const fnameVal = cUser ? cUser.name.split(' ')[0] : '';
        const lnameVal = cUser ? cUser.name.split(' ').slice(1).join(' ') : '';
        const emailVal = cUser ? cUser.email : '';

        const checkoutHTML = `
          <div class="checkout-container">
              <div class="checkout-form-section">
                  <h3 style="margin-bottom: 25px;">Billing Details</h3>
                  <form id="checkout-form">
                      <div class="form-row">
                          <div class="form-group">
                              <label for="fname">First Name</label>
                              <input type="text" id="fname" name="fname" value="${escapeHtml(fnameVal)}" required>
                          </div>
                          <div class="form-group">
                              <label for="lname">Last Name</label>
                              <input type="text" id="lname" name="lname" value="${escapeHtml(lnameVal)}" required>
                          </div>
                      </div>
                      <div class="form-group">
                          <label for="email">Email Address</label>
                          <input type="email" id="email" name="email" value="${escapeHtml(emailVal)}" required>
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
                      
                      <button type="submit" class="btn btn-large w-100" style="margin-top: 30px;" id="place-order-btn">Place Order (₹${total.toFixed(2)})</button>
                  </form>
              </div>
              
              <div class="order-summary-section">
                  <h3 style="margin-bottom: 25px;">Order Summary</h3>
                  <div class="summary-items">
                      ${summaryItemsHTML}
                  </div>
                  <div class="summary-item" style="border-top: 2px solid #eee; padding-top: 15px; margin-top: 15px;">
                      <div><strong>Subtotal</strong></div>
                      <div>₹${total.toFixed(2)}</div>
                  </div>
                  <div class="summary-item">
                      <div><strong>Shipping</strong></div>
                      <div>Free</div>
                  </div>
                  <div class="summary-total">
                      <div>Total</div>
                      <div>₹${total.toFixed(2)}</div>
                  </div>
              </div>
          </div>
        `;
        container.html(checkoutHTML);
    }

    $(document).on('submit', '#checkout-form', function(e) {
        e.preventDefault();
        const btn = $('#place-order-btn');
        btn.html('<i class="fas fa-spinner fa-spin"></i> Placing Order...').prop('disabled', true);

        setTimeout(() => {
            showToast('Order placed successfully! Thank you for shopping.', 'success');
            // Clear cart
            saveCart({});
            updateHeaderCounts();
            
            // Redirect to home
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 2000);
        }, 1500);
    });

    // 7. Auth Page Forms
    // Login
    if ($('#login-form').length) {
        $('#login-form').on('submit', function(e) {
            e.preventDefault();
            const email = $('#email').val().trim();
            const password = $('#password').val();
            const btn = $('#login-btn');
            const errorDiv = $('#login-error');

            errorDiv.hide();
            btn.text('Logging in...').prop('disabled', true);

            setTimeout(() => {
                const users = getUsers();
                const matchedUser = users.find(u => u.email === email && u.password === password);

                if (matchedUser) {
                    saveCurrentUser({ name: matchedUser.name, email: matchedUser.email });
                    showToast('Login successful!');
                    setTimeout(() => {
                        window.location.href = 'index.html';
                    }, 1000);
                } else {
                    errorDiv.text('Invalid email or password.').show();
                    btn.text('Login').prop('disabled', false);
                }
            }, 800);
        });
    }

    // Register
    if ($('#register-form').length) {
        $('#register-form').on('submit', function(e) {
            e.preventDefault();
            const name = $('#name').val().trim();
            const email = $('#email').val().trim();
            const password = $('#password').val();
            const confirm = $('#confirm_password').val();
            const btn = $('#register-btn');
            const errorDiv = $('#register-error');

            errorDiv.hide();

            if (password !== confirm) {
                errorDiv.text('Passwords do not match.').show();
                return;
            }

            btn.text('Registering...').prop('disabled', true);

            setTimeout(() => {
                const users = getUsers();
                const alreadyExists = users.some(u => u.email === email);

                if (alreadyExists) {
                    errorDiv.text('Email is already registered.').show();
                    btn.text('Register').prop('disabled', false);
                    return;
                }

                // Create and save user
                users.push({ name, email, password });
                saveUsers(users);

                // Set session
                saveCurrentUser({ name, email });
                showToast('Registration successful!');
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 1000);

            }, 800);
        });
    }

    // ---- Rendering Helper: Product Card ----
    function renderProductCard(p) {
        const w = getWishlist();
        const isWished = w.includes(p.id);
        const wishIconClass = isWished ? 'fas remove-from-wishlist active' : 'far add-to-wishlist';
        const catObj = categoriesData.find(c => c.id === p.category_id);
        const catName = catObj ? catObj.name : "Organic";
        
        return `
            <div class="product-card" data-id="${p.id}">
                <div class="product-img-wrapper">
                    <img src="${p.image}" alt="${escapeHtml(p.name)}" loading="lazy">
                    <button class="wishlist-btn ${wishIconClass}" data-product-id="${p.id}" title="${isWished ? 'Remove from Wishlist' : 'Add to Wishlist'}">
                        <i class="fa-heart ${isWished ? 'fas' : 'far'}"></i>
                    </button>
                </div>
                <div class="product-info">
                    <span class="category-badge">${escapeHtml(catName)}</span>
                    <h3>${escapeHtml(p.name)}</h3>
                    <div class="rating">
                        <i class="fas fa-star"></i> ${p.rating.toFixed(1)} 
                        <span>(${p.reviews_count})</span>
                    </div>
                    <p class="price">₹${p.price.toFixed(2)}</p>
                    <button class="btn add-to-cart" data-product-id="${p.id}">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
        `;
    }

    // ---- Helper Utility Functions ----
    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
});
