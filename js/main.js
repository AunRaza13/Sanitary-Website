// ========================================
// SANITARY & BATHROOM SOLUTIONS WEBSITE
// Main JavaScript File
// ========================================

// ========================================
// INITIALIZATION
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    initializeScrollAnimations();
    initializeNavbar();
    initializeWhatsAppButton();
    initializeScrollToTop();
    initializeGalleryFilters();
    initializeFormValidation();
});

// ========================================
// NAVBAR FUNCTIONALITY
// ========================================

function initializeNavbar() {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    
    // Highlight active nav link based on current page
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        
        if (href === currentPage || (currentPage === '' && href === 'index.html')) {
            link.classList.add('active');
        }
    });
    
    // Close mobile menu when link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            const navbarCollapse = document.querySelector('.navbar-collapse');
            if (navbarCollapse.classList.contains('show')) {
                navbarCollapse.classList.remove('show');
            }
        });
    });
    
    // Add navbar shadow on scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 0) {
            navbar.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.3)';
        } else {
            navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
        }
    });
}

// ========================================
// SCROLL ANIMATIONS (Fade in on scroll)
// ========================================

function initializeScrollAnimations() {
    const observerOptions = {
        threshold: 0.1, 
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Animate cards, boxes, and sections
    const animateElements = document.querySelectorAll(
        '.product-card, .feature-box, .intro-card, .testimonial-card, .gallery-item, .contact-info-box'
    );
    
    animateElements.forEach(element => {
        element.style.opacity = '';
        element.style.animation = '';
        observer.observe(element);
    });
}

// ========================================
// WHATSAPP BUTTON
// ========================================

function initializeWhatsAppButton() {
    const whatsappButton = document.querySelector('.whatsapp-button');
    
    if (whatsappButton) {
        whatsappButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // WhatsApp Business Number (replace with actual number)
            const phoneNumber = '923001234567'; // Format: country code + number
            const message = 'Hello! I am interested in your sanitary products. Can you provide more information?';
            const encodedMessage = encodeURIComponent(message);
            
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
            window.open(whatsappUrl, '_blank');
        });
    }
}

// ========================================
// SCROLL TO TOP BUTTON
// ========================================

function initializeScrollToTop() {
    const scrollToTopBtn = document.querySelector('.scroll-to-top');
    
    if (scrollToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });
        
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// ========================================
// GALLERY FILTER FUNCTIONALITY
// ========================================

function initializeGalleryFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterValue = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.display = 'none';
                }
            });
        });
    });
}

// ========================================
// FORM VALIDATION & SUBMISSION
// ========================================

function initializeFormValidation() {
    const contactForm = document.querySelector('#contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.querySelector('#name').value,
                email: document.querySelector('#email').value,
                phone: document.querySelector('#phone').value,
                subject: document.querySelector('#subject').value,
                message: document.querySelector('#message').value
            };
            
            // Basic validation
            if (!validateForm(formData)) {
                showAlert('Please fill in all required fields correctly.', 'danger');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('.btn-submit');
            const originalText = submitBtn.textContent;4
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            
            // Send form data via AJAX
            fetch('includes/send-email.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Message sent successfully! We will contact you soon.', 'success');
                    contactForm.reset();
                } else {
                    showAlert('Error sending message. Please try again.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error sending message. Please try again.', 'danger');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }
}

// ========================================
// FORM VALIDATION HELPER
// ========================================

function validateForm(formData) {
    // Check if fields are empty
    for (let key in formData) {
        if (!formData[key]) return false;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.email)) return false;
    
    // Validate phone (basic)
    const phoneRegex = /^[0-9\+\-\s\(\)]{10,}$/;
    if (!phoneRegex.test(formData.phone)) return false;
    
    return true;
}

// ========================================
// ALERT NOTIFICATION
// ========================================

function showAlert(message, type = 'info') {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert-notification');
    existingAlerts.forEach(alert => alert.remove());
    
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-notification`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.textContent = message;
    alertDiv.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 2000;
        min-width: 300px;
        background:red;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        animation: slideInLeft 0.3s ease;
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        alertDiv.style.animation = 'slideInLeft 0.3s ease reverse';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

// ========================================
// PRODUCT INQUIRY MODAL
// ========================================

function openInquiryModal(productName) {
    const inquiryForm = document.querySelector('#inquiryForm');
    if (inquiryForm) {
        const productInput = inquiryForm.querySelector('input[name="product_name"]');
        if (productInput) {
            productInput.value = productName;
        }
        
        // Show modal using Bootstrap
        const modal = new bootstrap.Modal(document.querySelector('#inquiryModal'));
        modal.show();
    }
}

// ========================================
// IMAGE LAZY LOADING
// ========================================

function initializeLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => {
            img.src = img.dataset.src;
        });
    }
}

// ========================================
// PRODUCT CAROUSEL / SLIDER
// ========================================

class ProductSlider {
    constructor(selector) {
        this.container = document.querySelector(selector);
        if (!this.container) return;
        
        this.items = this.container.querySelectorAll('.carousel-item');
        this.currentIndex = 0;
        this.autoPlayInterval = null;
        
        this.init();
    }
    
    init() {
        if (this.items.length <= 1) return;
        
        // Add navigation buttons
        this.createNavigation();
        
        // Start auto play
        this.startAutoPlay();
        
        // Pause on hover
        this.container.addEventListener('mouseenter', () => this.stopAutoPlay());
        this.container.addEventListener('mouseleave', () => this.startAutoPlay());
    }
    
    createNavigation() {
        const prevBtn = document.createElement('button');
        prevBtn.className = 'carousel-control prev-btn';
        prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        prevBtn.addEventListener('click', () => this.prev());
        
        const nextBtn = document.createElement('button');
        nextBtn.className = 'carousel-control next-btn';
        nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        nextBtn.addEventListener('click', () => this.next());
        
        this.container.appendChild(prevBtn);
        this.container.appendChild(nextBtn);
    }
    
    show(index) {
        this.items.forEach(item => item.classList.remove('active'));
        this.items[index].classList.add('active');
    }
    
    next() {
        this.currentIndex = (this.currentIndex + 1) % this.items.length;
        this.show(this.currentIndex);
    }
    
    prev() {
        this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length;
        this.show(this.currentIndex);
    }
    
    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => this.next(), 5000);
    }
    
    stopAutoPlay() {
        clearInterval(this.autoPlayInterval);
    }
}

// Initialize sliders on page load
window.addEventListener('load', function() {
    initializeLazyLoading();
    new ProductSlider('.hero-slider');
});

// ========================================
// COUNTER ANIMATION (for stats)
// ========================================

function animateCounters() {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current) + '+';
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target + '+';
            }
        };
        
        updateCounter();
    });
}

// ========================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ========================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ========================================
// EXPORT FUNCTIONS FOR GLOBAL USE
// ========================================


// Cart Management System using localStorage
const CartManager = {
    storageKey: 'sanitary_cart',
    
    // Initialize cart on page load
    init() {
        this.updateCartBadge();
        // Update badge whenever storage changes in other tabs
        window.addEventListener('storage', () => this.updateCartBadge());
    },
    
    // Add item to cart
    addToCart(productId, productName, price = 0, quantity = 1) {
        let cart = this.getCart();
        
        // Check if product already exists
        const existingItem = cart.find(item => item.productId === productId);
        
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            cart.push({
                productId: productId,
                name: productName,
                price: price,
                quantity: quantity,
                image: document.querySelector(`[data-product-id="${productId}"] img`)?.src || 'https://via.placeholder.com/100',
                addedDate: new Date().toISOString()
            });
        }
        
        this.saveCart(cart);
        this.showCartNotification(`${productName} added to cart!`);
        return true;
    },
    
    // Get all cart items
    getCart() {
        const cart = localStorage.getItem(this.storageKey);
        return cart ? JSON.parse(cart) : [];
    },
    
    // Save cart to localStorage
    saveCart(cart) {
        localStorage.setItem(this.storageKey, JSON.stringify(cart));
        this.updateCartBadge();
    },
    
    // Remove item from cart
    removeFromCart(productId) {
        let cart = this.getCart();
        cart = cart.filter(item => item.productId !== productId);
        this.saveCart(cart);
    },
    
    // Update item quantity
    updateQuantity(productId, quantity) {
        let cart = this.getCart();
        const item = cart.find(item => item.productId === productId);
        if (item) {
            item.quantity = Math.max(1, quantity);
            this.saveCart(cart);
        }
    },
    
    // Update cart badge
    updateCartBadge() {
        const cart = this.getCart();
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        const badge = document.getElementById('cartBadge');
        
        if (badge) {
            if (totalItems > 0) {
                badge.textContent = totalItems;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }
    },
    
    // Calculate total price
    getTotalPrice() {
        const cart = this.getCart();
        return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },
    
    // Clear cart
    clearCart() {
        localStorage.removeItem(this.storageKey);
        this.updateCartBadge();
    },
    
    // Show notification
    showCartNotification(message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.innerHTML = `
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">
                <i class="fas fa-check-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        document.body.appendChild(notification);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
};

// Initialize cart on page load
document.addEventListener('DOMContentLoaded', () => {
    CartManager.init();
});



window.openInquiryModal = openInquiryModal;
window.animateCounters = animateCounters;