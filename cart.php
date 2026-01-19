<?php
$pageTitle = "Shopping Cart - Sanitary Solutions";
include 'includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero" style="padding: 60px 20px;">
    <div class="container">
        <h1 class="display-5 fw-bold mb-4">Shopping Cart</h1>
        <p class="lead">Review and manage your selected products</p>
    </div>
</section>

<!-- Cart Content Section -->
<section style="padding: 60px 20px; background: linear-gradient(135deg, #fff 0%, #f0f8ff 100%);">
    <div class="container">
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-gradient">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>Your Cart Items
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="cartItemsContainer">
                            <!-- Cart items will be loaded here by JavaScript -->
                            <p class="text-center text-muted py-5">
                                <i class="fas fa-shopping-cart fa-3x mb-3 opacity-50"></i><br>
                                Your cart is empty. <a href="products.php">Continue shopping</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="col-lg-4">
                <div class="card shadow-lg sticky-top" style="top: 80px;">
                    <div class="card-header bg-gradient">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span>Subtotal:</span>
                            <strong id="subtotal">$0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span>Shipping:</span>
                            <strong id="shipping">$0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pb-4 border-bottom" style="font-size: 1.2rem;">
                            <span><strong>Total:</strong></span>
                            <strong class="text-primary" id="total">$0.00</strong>
                        </div>
                        <button class="btn btn-primary btn-lg w-100 mb-2 mx-0" id="checkoutBtn" onclick="proceedToCheckout()">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Applied Coupons -->
                <div class="card shadow-lg mt-4">
                    <div class="card-header bg-gradient">
                        <h6 class="mb-0">
                            <i class="fas fa-tag me-2"></i>Coupon Code
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" class="form-control" id="couponCode" placeholder="Enter coupon code" />
                            <button class="btn btn-outline-primary" type="button" onclick="applyCoupon()">
                                Apply
                            </button>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Apply promotional codes to get discounts
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cart Management Script -->
<script>
// Load and display cart items
function loadCart() {
    const cart = CartManager.getCart();
    const container = document.getElementById('cartItemsContainer');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x mb-3" style="opacity: 0.5; color: #999;"></i>
                <p class="text-muted">Your cart is empty.</p>
                <a href="products.php" class="btn btn-primary mt-3">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>
        `;
        updateSummary();
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-hover">';
    html += '<thead class="table-light"><tr>';
    html += '<th>Product</th>';
    html += '<th>Price</th>';
    html += '<th>Quantity</th>';
    html += '<th>Total</th>';
    html += '<th>Action</th>';
    html += '</tr></thead><tbody>';
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        html += `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <img src="${item.image}" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <div>
                            <h6 class="mb-0">${item.name}</h6>
                            <small class="text-muted">ID: ${item.productId}</small>
                        </div>
                    </div>
                </td>
                <td>$${item.price.toFixed(2)}</td>
                <td>
                    <div class="input-group" style="width: 150px;">
                        <button class="btn btn-sm btn-outline-secondary" onclick="decreaseQuantity('${item.productId}')">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="form-control form-control-sm text-center" value="${item.quantity}" 
                               onchange="updateQuantity('${item.productId}', this.value)" style="width: 50px;">
                        <button class="btn btn-sm btn-outline-secondary" onclick="increaseQuantity('${item.productId}')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </td>
                <td>
                    <strong>$${itemTotal.toFixed(2)}</strong>
                </td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="removeItem('${item.productId}')">
                        <i class="fas fa-trash-alt"></i> Remove
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    
    // Add clear cart button
    html += `
        <div class="mt-4 text-center">
            <button class="btn btn-outline-danger" onclick="clearCartConfirm()">
                <i class="fas fa-trash-alt me-2"></i>Clear Cart
            </button>
        </div>
    `;
    
    container.innerHTML = html;
    updateSummary();
}

// Update quantity
function updateQuantity(productId, quantity) {
    quantity = parseInt(quantity);
    if (quantity < 1) quantity = 1;
    CartManager.updateQuantity(productId, quantity);
    loadCart();
}

// Increase quantity
function increaseQuantity(productId) {
    const cart = CartManager.getCart();
    const item = cart.find(i => i.productId === productId);
    if (item) {
        updateQuantity(productId, item.quantity + 1);
    }
}

// Decrease quantity
function decreaseQuantity(productId) {
    const cart = CartManager.getCart();
    const item = cart.find(i => i.productId === productId);
    if (item && item.quantity > 1) {
        updateQuantity(productId, item.quantity - 1);
    }
}

// Remove item from cart
function removeItem(productId) {
    if (confirm('Are you sure you want to remove this item?')) {
        CartManager.removeFromCart(productId);
        CartManager.showCartNotification('Item removed from cart');
        loadCart();
    }
}

// Clear cart
function clearCartConfirm() {
    if (confirm('Are you sure you want to clear your entire cart?')) {
        CartManager.clearCart();
        CartManager.showCartNotification('Cart cleared');
        loadCart();
    }
}

// Update order summary
function updateSummary() {
    const cart = CartManager.getCart();
    const subtotal = CartManager.getTotalPrice();
    
    // Calculate shipping (free for orders over $100)
    const shipping = subtotal >= 100 ? 0 : subtotal > 0 ? 10 : 0;
    const total = subtotal + shipping;
    
    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('shipping').textContent = shipping > 0 ? '$' + shipping.toFixed(2) : 'FREE';
    document.getElementById('total').textContent = '$' + total.toFixed(2);
    
    // Disable checkout if cart is empty
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (cart.length === 0) {
        checkoutBtn.disabled = true;
        checkoutBtn.classList.add('opacity-50');
    } else {
        checkoutBtn.disabled = false;
        checkoutBtn.classList.remove('opacity-50');
    }
}

// Apply coupon
function applyCoupon() {
    const couponCode = document.getElementById('couponCode').value.trim().toUpperCase();
    
    if (!couponCode) {
        alert('Please enter a coupon code');
        return;
    }
    
    // Sample coupon codes
    const coupons = {
        'SAVE10': 0.10,
        'SAVE20': 0.20,
        'WELCOME': 0.15,
        'FREESHIP': 0 // Special handling needed
    };
    
    if (coupons[couponCode]) {
        alert(`Coupon applied! Discount: ${(coupons[couponCode] * 100).toFixed(0)}%`);
        // Note: Full discount implementation would require backend
    } else {
        alert('Invalid coupon code');
    }
}

// Proceed to checkout
function proceedToCheckout() {
    const cart = CartManager.getCart();
    
    if (cart.length === 0) {
        alert('Your cart is empty');
        return;
    }
    
    // For now, show an alert with cart details
    const total = CartManager.getTotalPrice();
    alert(`Ready to checkout!\n\nTotal Items: ${cart.length}\nTotal Amount: $${total.toFixed(2)}\n\nNote: Full checkout functionality would integrate with a payment gateway.`);
    
    // In a real application, you would:
    // 1. Validate the cart
    // 2. Create an order in the database
    // 3. Redirect to payment gateway (Stripe, PayPal, etc.)
    // 4. Process payment
    // 5. Send confirmation email
}

// Load cart on page load
document.addEventListener('DOMContentLoaded', () => {
    loadCart();
});
</script>

<!-- Add to Cart Button Styling -->
<style>
.bg-gradient {
    background: linear-gradient(135deg, #1e3a5f 0%, #0d7fb8 100%) !important;
    color: white;
}

.card-header.bg-gradient h5,
.card-header.bg-gradient h6 {
    color: white;
    margin-bottom: 0;
}

.cart-notification {
    animation: slideInRight 0.3s ease;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.sticky-top {
    top: 80px !important;
}
</style>

<?php
include 'includes/footer.php';
?>
