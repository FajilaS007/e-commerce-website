$(document).ready(function() {
    // ---- Dark Mode Toggle ----
    const toggleDarkMode = () => {
        $('body').toggleClass('dark-mode');
        const isDark = $('body').hasClass('dark-mode');
        localStorage.setItem('darkMode', isDark);
        $('#theme-toggle i').toggleClass('fa-moon', !isDark).toggleClass('fa-sun', isDark);
    };

    if (localStorage.getItem('darkMode') === 'true') {
        $('body').addClass('dark-mode');
        $('#theme-toggle i').removeClass('fa-moon').addClass('fa-sun');
    }

    $('#theme-toggle').on('click', toggleDarkMode);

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

    // ---- Add to Cart ----
    $(document).on('click', '.add-to-cart', function() {
        const btn = $(this);
        const productId = btn.data('product-id');
        const originalText = btn.html();
        
        btn.html('<i class="fas fa-spinner fa-spin"></i> Adding...');
        btn.prop('disabled', true);

        $.post('cart-action.php', { action: 'add', product_id: productId, quantity: 1 }, function(response) {
            btn.html(originalText);
            btn.prop('disabled', false);
            if (response.success) {
                $('#cart-count').text(`(${response.cartCount})`);
                showToast('Item added to cart!');
            } else {
                showToast(response.message || 'Failed to add item.', 'error');
            }
        }, 'json').fail(function() {
            btn.html(originalText);
            btn.prop('disabled', false);
            showToast('An error occurred.', 'error');
        });
    });

    // ---- Wishlist Actions ----
    $(document).on('click', '.add-to-wishlist', function() {
        const btn = $(this);
        const productId = btn.data('product-id');
        
        $.post('wishlist-action.php', { action: 'add', product_id: productId }, function(response) {
            if (response.success) {
                btn.removeClass('add-to-wishlist far').addClass('remove-from-wishlist active fas');
                $('#wishlist-count').text(`(${response.wishlistCount})`);
                showToast('Added to wishlist!');
            }
        }, 'json');
    });

    $(document).on('click', '.remove-from-wishlist', function() {
        const btn = $(this);
        const productId = btn.data('product-id');
        
        $.post('wishlist-action.php', { action: 'remove', product_id: productId }, function(response) {
            if (response.success) {
                btn.removeClass('remove-from-wishlist active fas').addClass('add-to-wishlist far');
                $('#wishlist-count').text(`(${response.wishlistCount})`);
                showToast('Removed from wishlist!');
                // If on wishlist page, remove the card
                if (btn.closest('#wishlist-grid').length) {
                    btn.closest('.product-card').fadeOut(300, function() { $(this).remove(); });
                }
            }
        }, 'json');
    });

    // ---- AJAX Product Search & Filter ----
    if ($('#ajax-product-grid').length) {
        const loadProducts = () => {
            const search = $('#search-input').val();
            const category = $('#category-filter').val();
            const grid = $('#ajax-product-grid');
            
            grid.html('<div class="spinner"><i class="fas fa-spinner fa-spin fa-3x"></i></div>');

            $.getJSON('fetch-products.php', { search: search, category: category }, function(data) {
                grid.empty();
                if (data.length === 0) {
                    grid.html('<p class="empty-state">No products found.</p>');
                    return;
                }
                
                // Get wishlist array from global var defined in products.php
                const wishlistIds = window.userWishlist || [];

                data.forEach(product => {
                    const isWished = wishlistIds.includes(parseInt(product.id));
                    const wishIconClass = isWished ? 'fas remove-from-wishlist active' : 'far add-to-wishlist';
                    const rating = parseFloat(product.rating || 4.5).toFixed(1);
                    const reviewsCount = product.reviews_count || 0;

                    const html = `
                        <div class="product-card" data-id="${product.id}">
                            <div class="product-img-wrapper">
                                <img src="${product.image}" alt="${product.name}" loading="lazy">
                                <button class="wishlist-btn ${wishIconClass}" data-product-id="${product.id}" title="${isWished ? 'Remove from Wishlist' : 'Add to Wishlist'}">
                                    <i class="fa-heart ${wishIconClass.includes('fas') ? 'fas' : 'far'}"></i>
                                </button>
                            </div>
                            <div class="product-info">
                                <span class="category-badge">${product.category_name || 'Organic'}</span>
                                <h3>${product.name}</h3>
                                <div class="rating">
                                    <i class="fas fa-star"></i> ${rating} 
                                    <span>(${reviewsCount})</span>
                                </div>
                                <p class="price">₹${parseFloat(product.price).toFixed(2)}</p>
                                <button class="btn add-to-cart" data-product-id="${product.id}">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    `;
                    grid.append(html);
                });
            });
        };

        $('#search-input').on('keyup', debounce(loadProducts, 500));
        $('#category-filter').on('change', loadProducts);
        
        // Check for URL param
        const urlParams = new URLSearchParams(window.location.search);
        const catId = urlParams.get('cat_id');
        if (catId) {
            $('#category-filter').val(catId);
        }

        // Initial load
        loadProducts();
    }

    // ---- Newsletter Submit ----
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const email = form.find('input[name="email"]').val();
        const btn = form.find('button');
        const originalText = btn.html();

        btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

        $.post('newsletter-action.php', { email: email }, function(response) {
            btn.html(originalText).prop('disabled', false);
            if (response.success) {
                showToast(response.message, 'success');
                form[0].reset();
            } else {
                showToast(response.message, 'error');
            }
        }, 'json');
    });

    // Helper: Debounce function for search input
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
});
