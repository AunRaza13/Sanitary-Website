<?php
$pageTitle = "Contact Us - Sanitary Solutions | Get in Touch";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 20px;">
    <div class="container">
        <h1 class="display-5 fw-bold mb-4">Contact Us</h1>
        <p class="lead">Get in touch with us for inquiries and support</p>
    </div>
</section>

<!-- Contact Information -->
<section style="padding: 80px 20px;">
    <div class="container">
        <div class="row g-5 mb-5">
            <!-- Email -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up">
                <div class="contact-info-box">
                    <i class="fas fa-envelope"></i>
                    <h5>Email Us</h5>
                    <p>
                        <a href="mailto:info@sanitarysolutions.com" style="color: var(--secondary-color); text-decoration: none;">info@sanitarysolutions.com</a>
                    </p>
                    <small class="text-muted">Response within 24 hours</small>
                </div>
            </div>
            
            <!-- Phone -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-box">
                    <i class="fas fa-phone"></i>
                    <h5>Call Us</h5>
                    <p>
                        <a href="tel:+923001234567" style="color: var(--secondary-color); text-decoration: none;">+92 (300) 1234567</a>
                    </p>
                    <small class="text-muted">Available 9 AM - 6 PM</small>
                </div>
            </div>
            
            <!-- WhatsApp -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-box">
                    <i class="fab fa-whatsapp"></i>
                    <h5>WhatsApp</h5>
                    <p>
                        <a href="https://wa.me/923001234567" target="_blank" style="color: var(--secondary-color); text-decoration: none;">+92 (300) 1234567</a>
                    </p>
                    <small class="text-muted">Quick response</small>
                </div>
            </div>
            
            <!-- Location -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Visit Us</h5>
                    <p>123 Business Street<br>City, Country</p>
                    <small class="text-muted">Monday - Saturday</small>
                </div>
            </div>
        </div>
        
        <!-- Contact Form and Map -->
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-6" data-aos="fade-right">
                <h3 class="mb-4">Send us a Message</h3>
                <form id="contactForm" class="contact-form">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="privacy" required>
                            <label class="form-check-label" for="privacy">
                                I agree to the privacy policy
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>
            
            <!-- Map -->
            <div class="col-lg-6" data-aos="fade-left">
                <h3 class="mb-4">Location</h3>
                <div style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.15); height: 500px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.898950889747!2d74.3587!3d31.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0!2zMzHCsDMxJzEzLjQiTiA3NMKwMjEnMzEuMiJF!5e0!3m2!1sen!2s!4v1234567890" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Business Hours -->
<section style="background-color: var(--light-bg); padding: 60px 20px;">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6" data-aos="fade-up">
                <h3 class="mb-4">Business Hours</h3>
                <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);">
                    <table class="w-100">
                        <tbody>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Monday</strong></td>
                                <td class="text-end">9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Tuesday</strong></td>
                                <td class="text-end">9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Wednesday</strong></td>
                                <td class="text-end">9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Thursday</strong></td>
                                <td class="text-end">9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Friday</strong></td>
                                <td class="text-end">9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="py-2"><strong>Saturday</strong></td>
                                <td class="text-end">10:00 AM - 4:00 PM</td>
                            </tr>
                            <tr>
                                <td class="py-2"><strong>Sunday</strong></td>
                                <td class="text-end"><span class="badge bg-danger">Closed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="mb-4">Why Contact Us?</h3>
                <ul style="list-style: none; padding: 0;">
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Product Inquiry</strong> - Ask about specific products and specifications
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Bulk Orders</strong> - Get special pricing for large quantity orders
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Installation Services</strong> - Schedule professional installation
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Technical Support</strong> - Get help with product issues
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Consultation</strong> - Free bathroom design consultation
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Partnership Opportunities</strong> - Explore business collaboration
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section style="padding: 80px 20px;">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item" data-aos="fade-up">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What are your delivery timeframes?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We typically deliver within 3-7 business days for orders within the city and 7-14 days for outside areas. Expedited delivery is available at additional cost.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 2 -->
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="50">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Do you offer installation services?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we offer professional installation services. Our skilled technicians can handle complete bathroom installations. Contact us for a free quote.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 3 -->
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What is your warranty policy?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                All our products come with a 2-year manufacturer's warranty covering manufacturing defects. Installation workmanship is also guaranteed.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 4 -->
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="150">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Do you provide bulk discounts?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We offer competitive bulk discounts for contractors, dealers, and large projects. Contact us with your requirements for a custom quote.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ 5 -->
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How can I track my order?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                After placing your order, we'll provide you with a tracking number via email. You can track your shipment status anytime.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 60px 20px;">
    <div class="container text-center">
        <h2 class="mb-4">Have More Questions?</h2>
        <p class="lead mb-4">Our team is ready to help. Reach out via phone, email, or WhatsApp</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="tel:+923001234567" class="btn btn-light btn-lg">
                <i class="fas fa-phone me-2"></i>Call Now
            </a>
            <a href="https://wa.me/923001234567" target="_blank" class="btn btn-outline-light btn-lg">
                <i class="fab fa-whatsapp me-2"></i>WhatsApp
            </a>
        </div>
    </div>
</section>

<script>
// Handle form submission
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value
    };
    
    // Validate form
    let isValid = true;
    for (let key in formData) {
        if (!formData[key]) {
            isValid = false;
            break;
        }
    }
    
    if (!isValid) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.email)) {
        alert('Please enter a valid email address');
        return;
    }
    
    // Phone validation
    const phoneRegex = /^[0-9\+\-\s\(\)]{10,}$/;
    if (!phoneRegex.test(formData.phone)) {
        alert('Please enter a valid phone number');
        return;
    }
    
    // Show success message
    alert('Thank you! Your message has been sent successfully. We will contact you soon.');
    
    // Reset form
    this.reset();
});
</script>

<?php include 'includes/footer.php'; ?>
