document.addEventListener('DOMContentLoaded', function() {
    // Show reviews button
    document.querySelectorAll('.btn-show-reviews-modern').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.product-reviews-popup-modern').forEach(function(popup) {
                popup.style.display = 'none';
            });
            var prodId = btn.getAttribute('data-prod');
            var popup = document.getElementById('reviews-for-' + prodId);
            if (popup) popup.style.display = 'block';
        });
    });
    // Close reviews popup
    document.querySelectorAll('.btn-close-reviews-modern').forEach(function(btn) {
        btn.addEventListener('click', function() {
            btn.closest('.product-reviews-popup-modern').style.display = 'none';
        });
    });
    // Close popup if click outside
    document.addEventListener('click', function(e) {
        document.querySelectorAll('.product-reviews-popup-modern').forEach(function(popup) {
            if (popup.style.display === 'block' && !popup.contains(e.target) && !e.target.classList.contains('btn-show-reviews-modern')) {
                popup.style.display = 'none';
            }
        });
    });

    document.querySelectorAll('.add-to-cart-btn-modern').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = btn.getAttribute('data-product');
            const qtyInput = document.getElementById('qty-' + productId);
            const qty = qtyInput ? parseInt(qtyInput.value) || 1 : 1;
            fetch('../php/add_to_cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'product_id=' + encodeURIComponent(productId) + '&qty=' + encodeURIComponent(qty)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'OK') {
                    showCartPopup(data.cartProducts);
                }
            });
        });
    });
});

// Show popup with current cart products
function showCartPopup(cartProducts) {
    let overlay = document.createElement('div');
    overlay.id = 'cart-popup-overlay';

    let cartList = '';
    if (cartProducts.length > 0) {
        cartList = '<div class="cart-popup-products-list"><strong>Products already in cart:</strong><ul>';
        cartProducts.forEach(function(prod) {
            cartList += `<li>
                <img src="../images/${prod.image}" alt="${prod.name}" class="cart-popup-product-img">
                <span class="cart-popup-product-name">${prod.name}</span>
                <span class="cart-popup-product-qty">x${prod.quantity}</span>
            </li>`;
        });
        cartList += '</ul></div>';
    }

    overlay.innerHTML = `
        <div class="cart-popup-content">
            <button class="cart-popup-close" title="Close">&times;</button>
            <h3>Product added to cart!</h3>
            ${cartList}
            <div class="cart-popup-btns">
                <button onclick="window.location.href='cart.php'" class="btn">Go to Cart</button>
                <button id="continue-shopping-btn" class="btn" style="background:#eee;color:#7c4a03;">Continue Shopping</button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);

    document.getElementById('continue-shopping-btn').onclick = function() {
        overlay.remove();
    };
    overlay.querySelector('.cart-popup-close').onclick = function() {
        overlay.remove();
    };
}

document.addEventListener('DOMContentLoaded', function() {
    // Show edit product modal
    document.querySelectorAll('.btn-edit-product').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = btn.dataset.id;
            document.getElementById('edit_name').value = btn.dataset.name;
            document.getElementById('edit_price').value = btn.dataset.price;
            document.getElementById('edit_image').value = btn.dataset.image;
            document.getElementById('edit_description').value = btn.dataset.description;
            document.getElementById('edit-product-modal').style.display = 'flex';
        });
    });

    var closeEditModal = document.getElementById('close-edit-modal');
    if (closeEditModal) {
        closeEditModal.onclick = function() {
            document.getElementById('edit-product-modal').style.display = 'none';
        };
    }

    var editProfileLink = document.getElementById('edit-profile-link');
    if (editProfileLink) {
        editProfileLink.onclick = function(e) {
            e.preventDefault();
            document.getElementById('edit-profile-modal').style.display = 'flex';
            document.getElementById('new_name').value = '';
        };
    }

    var closeEditProfileModal = document.getElementById('close-edit-profile-modal');
    if (closeEditProfileModal) {
        closeEditProfileModal.onclick = function() {
            document.getElementById('edit-profile-modal').style.display = 'none';
        };
    }

    // Un singur window.onclick pentru ambele modale
    window.onclick = function(event) {
        var editProductModal = document.getElementById('edit-product-modal');
        if (editProductModal && event.target === editProductModal) {
            editProductModal.style.display = 'none';
        }
        var editProfileModal = document.getElementById('edit-profile-modal');
        if (editProfileModal && event.target === editProfileModal) {
            editProfileModal.style.display = 'none';
        }
    };
});