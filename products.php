<?php
$pageTitle = "Products - Sanitary Solutions | Bathroom & Plumbing Products";
include 'includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero" style="padding: 60px 20px;">
    <div class="container">
        <h1 class="display-5 fw-bold mb-4">Our Product Range</h1>
        <p class="lead">Complete solutions for all your bathroom and sanitary needs</p>
    </div>
</section>

<!-- Product Categories Filter -->
<section style="padding: 40px 20px; background-color: var(--light-bg);">
    <div class="container">
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All Products</button>
            <button class="filter-btn" data-filter="bathroom-fittings">Bathroom Fittings</button>
            <button class="filter-btn" data-filter="wash-basins">Wash Basins</button>
            <button class="filter-btn" data-filter="water-closets">Water Closets</button>
            <button class="filter-btn" data-filter="faucets">Faucets & Taps</button>
            <button class="filter-btn" data-filter="showers">Showers</button>
            <button class="filter-btn" data-filter="pipes">Pipes & Plumbing</button>
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="products-section">
    <div class="container">
        <div class="row g-4">
            
            <!-- BATHROOM FITTINGS PRODUCTS -->
            
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="bathroom-fittings" data-aos="fade-up">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Chrome Mirror Cabinet">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Chrome Mirror Cabinet', 'Bathroom Fittings')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Bathroom Fittings</span>
                        <h5>Chrome Mirror Cabinet</h5>
                        <p>Modern stainless steel mirror cabinet with shelves for bathroom storage and decoration</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Chrome Mirror Cabinet')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="bathroom-fittings" data-aos="fade-up" data-aos-delay="50">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Towel Rack">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Stainless Steel Towel Rack', 'Bathroom Fittings')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Bathroom Fittings</span>
                        <h5>Stainless Steel Towel Rack</h5>
                        <p>Premium quality towel rack in chrome finish suitable for modern and traditional bathrooms</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Stainless Steel Towel Rack')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- WASH BASINS PRODUCTS -->
            
            <!-- Product 3 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="wash-basins" data-aos="fade-up" data-aos-delay="100">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Ceramic Wash Basin">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('White Ceramic Wash Basin', 'Wash Basins')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Wash Basins</span>
                        <h5>White Ceramic Wash Basin</h5>
                        <p>Classic white ceramic basin with durable glaze, fits standard pedestals</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('White Ceramic Wash Basin')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="wash-basins" data-aos="fade-up" data-aos-delay="150">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Corner Wash Basin">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Corner Wash Basin', 'Wash Basins')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Wash Basins</span>
                        <h5>Corner Wash Basin</h5>
                        <p>Space-saving corner wash basin perfect for small bathrooms and compact designs</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Corner Wash Basin')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- WATER CLOSETS PRODUCTS -->
            
            <!-- Product 5 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="water-closets" data-aos="fade-up" data-aos-delay="200">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="One Piece Water Closet">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('One Piece Water Closet', 'Water Closets')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Water Closets</span>
                        <h5>One Piece Water Closet</h5>
                        <p>Modern one-piece WC with dual flush and soft close seat for comfort and hygiene</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('One Piece Water Closet')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 6 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="water-closets" data-aos="fade-up" data-aos-delay="250">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Two Piece Water Closet">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Two Piece Water Closet', 'Water Closets')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Water Closets</span>
                        <h5>Two Piece Water Closet</h5>
                        <p>Traditional two-piece WC with separate tank, easy installation and maintenance</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Two Piece Water Closet')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- FAUCETS & TAPS PRODUCTS -->
            
            <!-- Product 7 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="faucets" data-aos="fade-up" data-aos-delay="300">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Chrome Single Tap">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Chrome Single Tap', 'Faucets & Taps')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Faucets & Taps</span>
                        <h5>Chrome Single Tap</h5>
                        <p>Modern single handle tap with water-saving aerator in chrome finish</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Chrome Single Tap')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 8 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="faucets" data-aos="fade-up" data-aos-delay="350">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Mixer Tap">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Hot & Cold Mixer Tap', 'Faucets & Taps')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Faucets & Taps</span>
                        <h5>Hot & Cold Mixer Tap</h5>
                        <p>Dual handle mixer tap with temperature control and spray function</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Hot & Cold Mixer Tap')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- SHOWERS PRODUCTS -->
            
            <!-- Product 9 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="showers" data-aos="fade-up" data-aos-delay="400">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Rainfall Shower">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Rainfall Shower Head', 'Showers')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Showers</span>
                        <h5>Rainfall Shower Head</h5>
                        <p>Luxury rainfall shower head with multiple spray patterns and water-saving technology</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Rainfall Shower Head')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 10 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="showers" data-aos="fade-up" data-aos-delay="450">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Hand Shower">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Hand Shower', 'Showers')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Showers</span>
                        <h5>Hand Shower with Hose</h5>
                        <p>Adjustable hand shower with 1.5m hose and wall mounting bracket</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Hand Shower with Hose')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- PIPES & PLUMBING PRODUCTS -->
            
            <!-- Product 11 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="pipes" data-aos="fade-up" data-aos-delay="500">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="PVC Pipes">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('PVC Pipes', 'Pipes & Plumbing')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Pipes & Plumbing</span>
                        <h5>Quality PVC Pipes</h5>
                        <p>Durable PVC pipes available in various sizes for plumbing applications</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Quality PVC Pipes')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 12 -->
            <div class="col-lg-3 col-md-6 product-item" data-category="pipes" data-aos="fade-up" data-aos-delay="550">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Brass Fittings">
                        <div class="product-image-overlay">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="showProductDetails('Brass Fittings', 'Pipes & Plumbing')">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Pipes & Plumbing</span>
                        <h5>Brass Pipe Fittings</h5>
                        <p>High-quality brass fittings for reliable water supply connections</p>
                        <button class="btn btn-sm btn-primary" onclick="openInquiryModal('Brass Pipe Fittings')">Inquire Now</button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalTitle">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=400&fit=crop" class="img-fluid" alt="Product">
                    </div>
                    <div class="col-md-6">
                        <p id="productModalDescription"></p>
                        <h6>Specifications:</h6>
                        <ul id="productModalSpecs"></ul>
                        <p><strong>Price:</strong> Contact us for pricing</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="inquireProduct()">Send Inquiry</button>
            </div>
        </div>
    </div>
</div>

<!-- Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Product Inquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="inquiryForm">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="product_name" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitInquiry()">Send Inquiry</button>
            </div>
        </div>
    </div>
</div>

<script>
// Product details data
const productDetails = {
    'Chrome Mirror Cabinet': {
        specs: ['Stainless Steel Frame', 'Mirror Glass', '60 x 45 cm', 'Water Resistant']
    },
    'Stainless Steel Towel Rack': {
        specs: ['Stainless Steel', 'Chrome Finish', '50 cm Width', 'Wall Mounted']
    },
    'White Ceramic Wash Basin': {
        specs: ['Pure White Ceramic', 'Standard Size', 'Glazed Finish', 'Easy to Clean']
    },
    'Corner Wash Basin': {
        specs: ['Ceramic', 'Corner Design', '40 x 40 cm', 'Space Saving']
    },
    'One Piece Water Closet': {
        specs: ['Ceramic', 'Dual Flush', 'Soft Close Seat', 'Water Saving']
    },
    'Two Piece Water Closet': {
        specs: ['Ceramic', 'Separate Tank', 'Traditional Design', 'Standard Size']
    },
    'Chrome Single Tap': {
        specs: ['Chrome Finish', 'Single Handle', 'Water Saving Aerator', '6-7 mm']
    },
    'Hot & Cold Mixer Tap': {
        specs: ['Dual Handle', 'Temperature Control', 'Chrome Finish', 'Ceramic Cartridge']
    },
    'Rainfall Shower Head': {
        specs: ['Large Coverage', 'Multiple Spray Patterns', 'Water Saving', '20 cm Diameter']
    },
    'Hand Shower with Hose': {
        specs: ['1.5 m Hose', 'Adjustable Spray', 'Wall Bracket Included', 'Chrome Finish']
    },
    'Quality PVC Pipes': {
        specs: ['Various Sizes Available', 'Durable & Reliable', 'UV Resistant', 'Long Lifespan']
    },
    'Brass Pipe Fittings': {
        specs: ['High Quality Brass', 'Various Sizes', 'Corrosion Resistant', 'Standard Thread']
    }
};

function showProductDetails(productName, category) {
    document.getElementById('productModalTitle').textContent = productName;
    const specs = productDetails[productName]?.specs || [];
    const specsHTML = specs.map(spec => `<li>${spec}</li>`).join('');
    document.getElementById('productModalSpecs').innerHTML = specsHTML;
}

function openInquiryModal(productName) {
    const form = document.getElementById('inquiryForm');
    form.querySelector('input[name="product_name"]').value = productName;
    const modal = new bootstrap.Modal(document.getElementById('inquiryModal'));
    modal.show();
}

function inquireProduct() {
    const modal = new bootstrap.Modal(document.getElementById('inquiryModal'));
    modal.show();
}

function submitInquiry() {
    const form = document.getElementById('inquiryForm');
    if (form.checkValidity() === false) {
        alert('Please fill in all required fields');
        return;
    }
    
    alert('Inquiry submitted successfully! We will contact you soon.');
    form.reset();
    const modal = bootstrap.Modal.getInstance(document.getElementById('inquiryModal'));
    modal.hide();
}

// Add to Cart functionality
function addProductToCart(productId, productName, price = 49.99) {
    CartManager.addToCart(
        productId, 
        productName, 
        price, 
        1
    );
}

// Initialize product cards with cart buttons
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach((card, index) => {
        const productName = card.querySelector('h5').textContent;
        const productId = 'prod-' + index;
        
        // Add product ID to card for reference
        card.setAttribute('data-product-id', productId);
        
        // Find the product body and add cart button if it doesn't exist
        const productBody = card.querySelector('.product-body');
        const existingButtons = productBody.querySelectorAll('button, a.btn');
        let hasCartButton = false;
        
        // Check if cart button already exists
        existingButtons.forEach(btn => {
            if (btn.textContent.includes('Cart')) {
                hasCartButton = true;
            }
        });
        
        // Add cart button if not present
        if (!hasCartButton && productBody) {
            const cartBtn = document.createElement('button');
            cartBtn.className = 'btn btn-sm btn-warning';
            cartBtn.innerHTML = '<i class="fas fa-shopping-cart me-1"></i>Add to Cart';
            cartBtn.onclick = (e) => {
                e.preventDefault();
                addProductToCart(productId, productName, 49.99);
            };
            
            // Find the last button and add cart button after it
            const lastBtn = productBody.querySelector('button:last-of-type');
            if (lastBtn) {
                lastBtn.parentNode.insertBefore(cartBtn, lastBtn.nextSibling);
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
