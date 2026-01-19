<?php
$pageTitle = "Home - Sanitary Solutions | Premium Bathroom Products";
include 'includes/header.php';
?>

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="display-4 fw-bold mb-4">Premium Sanitary & Bathroom Solutions</h1>
            <p class="lead mb-5">Leading provider of high-quality bathroom products and sanitary solutions for residential and commercial projects</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart"></i> Browse Products
                </a>
                <a href="services.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-tools"></i> Our Services
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope"></i> Get Quote
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     COMPANY INTRO SECTION
     ============================================ -->
<section class="intro-section">
    <div class="container">
        <h2 class="section-title">Why Choose Us</h2>
        <p class="section-subtitle">We provide premium quality sanitary products with excellent customer service and competitive pricing</p>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up">
                <div class="intro-card">
                    <i class="fas fa-check-circle"></i>
                    <h4>Premium Quality</h4>
                    <p>Certified products meeting international quality standards for durability and performance</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="intro-card">
                    <i class="fas fa-truck"></i>
                    <h4>Fast Delivery</h4>
                    <p>Quick shipping across the country with reliable logistics and tracking facilities</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="intro-card">
                    <i class="fas fa-headset"></i>
                    <h4>24/7 Support</h4>
                    <p>Dedicated customer service team ready to assist with inquiries and technical support</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="intro-card">
                    <i class="fas fa-tag"></i>
                    <h4>Best Prices</h4>
                    <p>Competitive pricing with volume discounts for bulk orders and contractors</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FEATURED PRODUCTS SECTION
     ============================================ -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        <p class="section-subtitle">Explore our most popular sanitary products and bathroom solutions</p>

        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Ceramic Wash Basin">
                        <div class="product-image-overlay">
                            <a href="products.php#washbasins">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Wash Basins</span>
                        <h5>Premium Ceramic Wash Basin</h5>
                        <p>High-quality ceramic wash basin with elegant design suitable for modern bathrooms</p>
                        <a href="products.php" class="btn btn-sm btn-primary">Inquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Water Closet">
                        <div class="product-image-overlay">
                            <a href="products.php#waterclosets">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Water Closets</span>
                        <h5>Modern WC with Soft Seat</h5>
                        <p>Contemporary water closet with dual flush system and durable soft-close seat</p>
                        <a href="products.php" class="btn btn-sm btn-primary">Inquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Faucet & Tap">
                        <div class="product-image-overlay">
                            <a href="products.php#faucets">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Faucets & Taps</span>
                        <h5>Stainless Steel Faucet</h5>
                        <p>Durable stainless steel faucet with water-saving technology and chrome finish</p>
                        <a href="products.php" class="btn btn-sm btn-primary">Inquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Shower Head">
                        <div class="product-image-overlay">
                            <a href="products.php#showers">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-category">Showers</span>
                        <h5>Rainfall Shower Head</h5>
                        <p>Premium rainfall shower head offering luxurious bathing experience with adjustable spray</p>
                        <a href="products.php" class="btn btn-sm btn-primary">Inquire Now</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- ============================================
     FEATURES SECTION
     ============================================ -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Our Expertise</h2>
        <p class="section-subtitle">With years of experience in the sanitary industry, we provide comprehensive solutions</p>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Quality Assured</h4>
                    <p>All products are certified and tested to meet international standards and regulations</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4>Expert Installation</h4>
                    <p>Professional installation and maintenance services available for all products</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Trusted Partner</h4>
                    <p>Serving over 500+ satisfied clients including contractors, dealers, and homeowners</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>Eco-Friendly</h4>
                    <p>Sustainable products designed to conserve water and protect the environment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     STATISTICS SECTION
     ============================================ -->
<section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 80px 20px;">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up">
                <h3 class="counter" data-target="500">0</h3>
                <p class="fs-5">Happy Clients</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <h3 class="counter" data-target="1000">0</h3>
                <p class="fs-5">Products Sold</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <h3 class="counter" data-target="15">0</h3>
                <p class="fs-5">Years Experience</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <h3 class="counter" data-target="50">0</h3>
                <p class="fs-5">Product Categories</p>
            </div>
        </div>
    </div>
</section>

<script>
    // Trigger counter animation when section comes into view
    const statsSection = document.querySelector('[style*="background: linear-gradient"]');
    if (statsSection) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        });
        observer.observe(statsSection);
    }
</script>

<!-- ============================================
     TESTIMONIALS SECTION
     ============================================ -->
<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title" style="color: white;">What Our Clients Say</h2>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Excellent quality products and outstanding customer service. Highly recommended for anyone looking for premium bathroom solutions."</p>
                    <p class="testimonial-author">Ahmed Khan</p>
                    <p class="testimonial-company">Real Estate Developer</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Fast delivery, competitive pricing, and reliable products. We've been ordering from them for over 5 years now."</p>
                    <p class="testimonial-author">Fatima Ali</p>
                    <p class="testimonial-company">Interior Designer</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Perfect range of products at unbeatable prices. Their team is always helpful and responsive to our queries."</p>
                    <p class="testimonial-author">Hassan Malik</p>
                    <p class="testimonial-company">Contractor</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CALL TO ACTION SECTION
     ============================================ -->
<section class="products-section" style="background-color: var(--light-bg); padding: 60px 20px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-4">Ready to Transform Your Bathroom?</h2>
                <p class="lead mb-4">Get in touch with our team to discuss your sanitary product needs. We offer bulk discounts for large orders.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> Free consultation</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> Volume discounts available</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> Professional installation service</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> 2-year warranty on products</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <h4 class="mb-4">Quick Inquiry Form</h4>
                    <form id="quickInquiryForm">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="mb-3">
                            <input type="tel" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <div class="mb-3">
                            <select class="form-control" required>
                                <option value="">Select Product Category</option>
                                <option value="bathroom-fittings">Bathroom Fittings</option>
                                <option value="wash-basins">Wash Basins</option>
                                <option value="water-closets">Water Closets</option>
                                <option value="faucets">Faucets & Taps</option>
                                <option value="showers">Showers & Accessories</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>