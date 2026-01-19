<?php
/**
 * Configuration File - Sanitary Solutions Website
 * 
 * This file contains all configurable settings for the website.
 * Update these values with your actual business information.
 */

// ========================================
// COMPANY INFORMATION
// ========================================

define('COMPANY_NAME', 'Sanitary Solutions');
define('COMPANY_EMAIL', 'info@sanitarysolutions.com');
define('COMPANY_PHONE', '+92 (300) 1234567');
define('COMPANY_WHATSAPP', '+923001234567'); // Format: Country code + number (without spaces)
define('COMPANY_ADDRESS', '123 Business Street, City, Country');
define('COMPANY_CITY', 'City Name');
define('COMPANY_COUNTRY', 'Country Name');

// ========================================
// BUSINESS HOURS
// ========================================

define('BUSINESS_HOURS', [
    'Monday' => '9:00 AM - 6:00 PM',
    'Tuesday' => '9:00 AM - 6:00 PM',
    'Wednesday' => '9:00 AM - 6:00 PM',
    'Thursday' => '9:00 AM - 6:00 PM',
    'Friday' => '9:00 AM - 6:00 PM',
    'Saturday' => '10:00 AM - 4:00 PM',
    'Sunday' => 'Closed'
]);

// ========================================
// WEBSITE SETTINGS
// ========================================

define('WEBSITE_URL', 'http://localhost/sanitary-website/');
define('WEBSITE_TITLE', 'Sanitary Solutions | Premium Bathroom Products');
define('WEBSITE_DESCRIPTION', 'Leading provider of premium sanitary products and bathroom solutions for residential and commercial projects');
define('WEBSITE_KEYWORDS', 'sanitary products, bathroom fittings, WC, wash basins, taps, plumbing');

// ========================================
// COLOR SCHEME
// ========================================

define('PRIMARY_COLOR', '#1e3a5f');      // Dark Blue
define('SECONDARY_COLOR', '#0d7fb8');   // Medium Blue
define('ACCENT_COLOR', '#17a2b8');      // Light Blue
define('LIGHT_BG_COLOR', '#f8f9fa');    // Light Background

// ========================================
// EMAIL CONFIGURATION
// ========================================

// For production, configure your email sending
define('EMAIL_FROM_ADDRESS', 'noreply@sanitarysolutions.com');
define('EMAIL_FROM_NAME', 'Sanitary Solutions');
define('EMAIL_RECIPIENT', 'info@sanitarysolutions.com');

// SMTP Configuration (if using SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-password');

// ========================================
// SOCIAL MEDIA LINKS
// ========================================

define('SOCIAL_MEDIA', [
    'facebook' => 'https://facebook.com/sanitarysolutions',
    'instagram' => 'https://instagram.com/sanitarysolutions',
    'linkedin' => 'https://linkedin.com/company/sanitary-solutions',
    'whatsapp' => 'https://wa.me/923001234567',
    'twitter' => 'https://twitter.com/sanitarysolutions'
]);

// ========================================
// GOOGLE MAPS
// ========================================

// Get your API key from: https://developers.google.com/maps/documentation/javascript/get-api-key
define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY');

// Map coordinates (latitude, longitude)
define('MAP_LATITUDE', 31.5204);
define('MAP_LONGITUDE', 74.3587);
define('MAP_ZOOM', 15);

// ========================================
// ANALYTICS
// ========================================

// Google Analytics ID (e.g., GA-XXXXXXXXX-X)
define('GOOGLE_ANALYTICS_ID', '');

// Google Tag Manager ID (e.g., GTM-XXXXXXXX)
define('GOOGLE_TAG_MANAGER_ID', '');

// ========================================
// PAGINATION
// ========================================

define('ITEMS_PER_PAGE', 12);
define('BLOG_POSTS_PER_PAGE', 10);

// ========================================
// PRODUCT CATEGORIES
// ========================================

define('PRODUCT_CATEGORIES', [
    'bathroom-fittings' => 'Bathroom Fittings',
    'wash-basins' => 'Wash Basins',
    'water-closets' => 'Water Closets',
    'faucets' => 'Faucets & Taps',
    'showers' => 'Showers & Accessories',
    'pipes' => 'Pipes & Plumbing'
]);

// ========================================
// SERVICE PACKAGES
// ========================================

define('SERVICE_PACKAGES', [
    'basic' => [
        'name' => 'Basic Package',
        'price' => '5000',
        'currency' => '₹',
        'description' => 'Product Supply + Basic Installation + 1 Year Warranty'
    ],
    'professional' => [
        'name' => 'Professional Package',
        'price' => '15000',
        'currency' => '₹',
        'description' => 'Product Supply + Full Installation + Design Consultation + 2 Year Warranty'
    ],
    'enterprise' => [
        'name' => 'Enterprise Package',
        'price' => 'Custom',
        'currency' => '₹',
        'description' => 'Bulk Supply + Project Management + Dedicated Support + Extended Warranty'
    ]
]);

// ========================================
// FEATURED PRODUCTS (Homepage)
// ========================================

define('FEATURED_PRODUCTS', [
    [
        'id' => 1,
        'name' => 'Premium Ceramic Wash Basin',
        'category' => 'wash-basins',
        'image' => 'https://via.placeholder.com/300x250?text=Wash+Basin',
        'description' => 'High-quality ceramic wash basin with elegant design suitable for modern bathrooms',
        'price' => '₹3,500'
    ],
    [
        'id' => 2,
        'name' => 'Modern WC with Soft Seat',
        'category' => 'water-closets',
        'image' => 'https://via.placeholder.com/300x250?text=Water+Closet',
        'description' => 'Contemporary water closet with dual flush system and durable soft-close seat',
        'price' => '₹8,500'
    ],
    [
        'id' => 3,
        'name' => 'Stainless Steel Faucet',
        'category' => 'faucets',
        'image' => 'https://via.placeholder.com/300x250?text=Faucet+%26+Tap',
        'description' => 'Durable stainless steel faucet with water-saving technology and chrome finish',
        'price' => '₹2,500'
    ],
    [
        'id' => 4,
        'name' => 'Rainfall Shower Head',
        'category' => 'showers',
        'image' => 'https://via.placeholder.com/300x250?text=Shower+Head',
        'description' => 'Premium rainfall shower head offering luxurious bathing experience with adjustable spray',
        'price' => '₹5,500'
    ]
]);

// ========================================
// TESTIMONIALS (Homepage)
// ========================================

define('TESTIMONIALS', [
    [
        'name' => 'Ahmed Khan',
        'company' => 'Real Estate Developer',
        'rating' => 5,
        'message' => 'Excellent quality products and outstanding customer service. Highly recommended for anyone looking for premium bathroom solutions.'
    ],
    [
        'name' => 'Fatima Ali',
        'company' => 'Interior Designer',
        'rating' => 5,
        'message' => 'Fast delivery, competitive pricing, and reliable products. We have been ordering from them for over 5 years now.'
    ],
    [
        'name' => 'Hassan Malik',
        'company' => 'Contractor',
        'rating' => 5,
        'message' => 'Perfect range of products at unbeatable prices. Their team is always helpful and responsive to our queries.'
    ]
]);

// ========================================
// STATISTICS (Homepage)
// ========================================

define('STATISTICS', [
    'happy_clients' => 500,
    'products_sold' => 1000,
    'years_experience' => 15,
    'product_categories' => 50
]);

// ========================================
// SECURITY
// ========================================

// Enable/disable form submission
define('ENABLE_CONTACT_FORM', true);

// Spam protection: Recaptcha (optional)
define('RECAPTCHA_ENABLED', false);
define('RECAPTCHA_SITE_KEY', 'YOUR_RECAPTCHA_SITE_KEY');
define('RECAPTCHA_SECRET_KEY', 'YOUR_RECAPTCHA_SECRET_KEY');

// ========================================
// DATABASE (For future expansion)
// ========================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sanitary_website');

// ========================================
// FILE UPLOAD SETTINGS
// ========================================

define('UPLOAD_DIR', 'images/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ========================================
// HELPER FUNCTIONS
// ========================================

/**
 * Get formatted phone number for display
 */
function getPhoneDisplay() {
    return COMPANY_PHONE;
}

/**
 * Get WhatsApp URL for links
 */
function getWhatsAppURL($message = '') {
    $phone = str_replace([' ', '(', ')', '-', '+'], '', COMPANY_WHATSAPP);
    $encoded_message = !empty($message) ? urlencode($message) : '';
    return "https://wa.me/{$phone}" . (!empty($encoded_message) ? "?text={$encoded_message}" : '');
}

/**
 * Get email mailto link
 */
function getEmailLink() {
    return 'mailto:' . COMPANY_EMAIL;
}

/**
 * Get phone tel link
 */
function getPhoneLink() {
    return 'tel:' . str_replace([' ', '(', ')', '-'], '', COMPANY_PHONE);
}

?>
