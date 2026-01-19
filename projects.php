<?php
$pageTitle = "Projects - Sanitary Solutions | Gallery";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 20px;">
    <div class="container">
        <h1 class="display-5 fw-bold mb-4">Our Projects</h1>
        <p class="lead">Showcase of completed residential and commercial bathroom projects</p>
    </div>
</section>

<!-- Gallery Filters -->
<section style="padding: 40px 20px; background-color: var(--light-bg);">
    <div class="container">
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="residential">Residential</button>
            <button class="filter-btn" data-filter="commercial">Commercial</button>
            <button class="filter-btn" data-filter="hotels">Hotels & Hospitality</button>
            <button class="filter-btn" data-filter="offices">Offices</button>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section style="padding: 80px 20px;">
    <div class="container">
        <div class="row g-4">
            
            <!-- RESIDENTIAL PROJECTS -->
            
            <!-- Project 1 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="residential" data-aos="fade-up">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Modern Bath">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Modern Bathroom Renovation</h5>
                            <p>Premium fixtures and contemporary design</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="residential" data-aos="fade-up" data-aos-delay="50">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Luxury Bath">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Luxury Master Bathroom</h5>
                            <p>Spa-like experience with premium products</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="residential" data-aos="fade-up" data-aos-delay="100">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Compact Bath">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Compact Bathroom Solution</h5>
                            <p>Efficient design for small spaces</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 4 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="residential" data-aos="fade-up" data-aos-delay="150">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Family Bath">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Family Bathroom Setup</h5>
                            <p>Durable and practical design</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- COMMERCIAL PROJECTS -->
            
            <!-- Project 5 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="commercial" data-aos="fade-up" data-aos-delay="200">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Office Restroom">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Office Complex Restroom</h5>
                            <p>Professional and hygienic facilities</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 6 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="offices" data-aos="fade-up" data-aos-delay="250">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Corporate Bathrooms">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Corporate Office Bathrooms</h5>
                            <p>Modern and well-equipped facilities</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- HOTELS PROJECTS -->
            
            <!-- Project 7 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="hotels" data-aos="fade-up" data-aos-delay="300">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="5 Star Hotel Bath">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>5-Star Hotel Bathrooms</h5>
                            <p>Luxurious guest amenities</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 8 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="hotels" data-aos="fade-up" data-aos-delay="350">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Resort Bathroom">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Resort Bathroom Suite</h5>
                            <p>Premium guest experience</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 9 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="hotels" data-aos="fade-up" data-aos-delay="400">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Hotel Common Area">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Hotel Common Restrooms</h5>
                            <p>High-traffic facilities design</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- COMMERCIAL PROJECTS -->
            
            <!-- Project 10 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="commercial" data-aos="fade-up" data-aos-delay="450">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Shopping Mall">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Shopping Mall Bathrooms</h5>
                            <p>Public facilities with premium finish</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 11 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="commercial" data-aos="fade-up" data-aos-delay="500">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Hospital">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Hospital Facilities</h5>
                            <p>Hygienic and accessible design</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 12 -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="commercial" data-aos="fade-up" data-aos-delay="550">
                <div class="gallery-item" style="height: 300px;">
                    <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=400&h=300&fit=crop" alt="Restaurant">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Restaurant Restroom</h5>
                            <p>Elegant and clean design</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Project Statistics -->
<section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 60px 20px;">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3" data-aos="fade-up">
                <h3 class="counter" data-target="150">0</h3>
                <p class="fs-5">Projects Completed</p>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <h3 class="counter" data-target="500">0</h3>
                <p class="fs-5">Satisfied Clients</p>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <h3 class="counter" data-target="2000">0</h3>
                <p class="fs-5">Bathrooms Installed</p>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <h3 class="counter" data-target="15">0</h3>
                <p class="fs-5">Years Experience</p>
            </div>
        </div>
    </div>
</section>

<script>
    // Initialize counter animation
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

<!-- Testimonials from Projects -->
<section style="background-color: var(--light-bg); padding: 80px 20px;">
    <div class="container">
        <h2 class="section-title">Client Feedback</h2>
        <p class="section-subtitle">What our clients say about our project work</p>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="testimonial-card" style="background: white; color: var(--dark-text);">
                    <div class="testimonial-stars">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="testimonial-text">"They transformed our bathroom completely. Excellent workmanship and quality of materials. Highly satisfied with the results."</p>
                    <p class="testimonial-author">Ayesha Malik</p>
                    <p class="testimonial-company">Homeowner</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card" style="background: white; color: var(--dark-text);">
                    <div class="testimonial-stars">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="testimonial-text">"Professional team, on-time delivery, and excellent after-sales service. We've entrusted them with multiple projects."</p>
                    <p class="testimonial-author">Real Estate Developer</p>
                    <p class="testimonial-company">Commercial Client</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card" style="background: white; color: var(--dark-text);">
                    <div class="testimonial-stars">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="testimonial-text">"Their expertise in design and installation is outstanding. They delivered beyond our expectations at the hotel renovation project."</p>
                    <p class="testimonial-author">Hotel Manager</p>
                    <p class="testimonial-company">4-Star Hotel</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 60px 20px;">
    <div class="container text-center">
        <h2 class="mb-4">Start Your Project Today</h2>
        <p class="lead mb-4">Contact us to discuss your bathroom or sanitary project</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="contact.php" class="btn btn-light btn-lg">Get In Touch</a>
            <a href="services.php" class="btn btn-outline-light btn-lg">View Services</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
