# Sanitary & Bathroom Solutions Website

A comprehensive, responsive website for a sanitary and bathroom solutions business built with HTML5, CSS3, Bootstrap 5, and JavaScript.

## 📋 Project Overview

This is a professional website designed for a sanitary products and bathroom solutions company. It features:

- **7 Main Pages**: Home, About Us, Products, Services, Projects/Gallery, Blog, and Contact
- **Responsive Design**: Works seamlessly on mobile, tablet, and desktop devices
- **Modern Aesthetics**: Clean, professional design with smooth animations
- **Product Showcase**: Complete product catalog with filtering capabilities
- **Gallery**: Project portfolio with filterable gallery
- **Blog Section**: Articles and tips about bathrooms and sanitary products
- **Contact Integration**: Multiple contact options including WhatsApp, email, and phone

## 🎯 Features

### 1. **Home Page**
- Hero banner with call-to-action buttons
- Company introduction section
- Featured products section
- Why Choose Us section with 4 key benefits
- Features/expertise section
- Statistics section with counters
- Testimonials section
- Quick inquiry form

### 2. **About Us Page**
- Company background and story
- Mission & Vision statements
- Core values (6 key values)
- Team section with bios
- Certifications and achievements
- Call-to-action

### 3. **Products Page**
- Complete product catalog with 12+ products
- Product filtering by category:
  - Bathroom Fittings
  - Wash Basins
  - Water Closets
  - Faucets & Taps
  - Showers & Accessories
  - Pipes & Plumbing
- Product cards with images, descriptions, and inquire buttons
- Product details modal
- Inquiry form modal

### 4. **Services Page**
- 6 main service categories
- Detailed service descriptions with benefits
- Service packages (Basic, Professional, Enterprise)
- Why Choose Our Services section
- Professional service delivery highlights

### 5. **Projects/Gallery Page**
- Filterable gallery with multiple project types
- Project categories:
  - Residential
  - Commercial
  - Hotels & Hospitality
  - Offices
- Project statistics with counters
- Client testimonials

### 6. **Blog Page**
- 5+ blog articles
- Recent articles widget
- Category filtering
- Featured article section
- Quick tips section

### 7. **Contact Page**
- Contact information boxes (email, phone, WhatsApp, location)
- Contact form with validation
- Embedded Google Map
- Business hours table
- FAQ section with accordion
- Multiple ways to contact (phone, email, WhatsApp)

## 🛠️ Technology Stack

- **HTML5** - Semantic markup
- **CSS3** - Custom styling with gradients, animations, and transitions
- **Bootstrap 5** - Responsive grid system and components
- **JavaScript** - Interactivity and animations
- **AOS (Animate On Scroll)** - Scroll animations
- **Font Awesome 6** - Icons
- **Google Maps** - Embedded location map

## 📁 Project Structure

```
sanitary-website/
├── index.php              # Home page
├── about.php             # About Us page
├── products.php          # Products & Catalog
├── services.php          # Services page
├── projects.php          # Portfolio/Gallery
├── blog.php              # Blog articles
├── contact.php           # Contact page
├── css/
│   └── style.css         # Main stylesheet
├── js/
│   └── main.js           # JavaScript functionality
├── images/
│   ├── products/         # Product images
│   ├── projects/         # Project images
│   └── testimonials/     # Customer photos
└── includes/
    ├── header.php        # Navigation header
    └── footer.php        # Footer with scripts
```

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- Web server (Apache/Nginx)
- XAMPP, WAMP, or similar local development environment

### Installation

1. **Extract Files**
   - Extract the project to your web server's root directory
   - For XAMPP: `C:\xampp\htdocs\sanitary-website`

2. **Access the Website**
   - Open browser and navigate to: `http://localhost/sanitary-website/`

3. **Configure Contact Details**
   - Edit `includes/footer.php` - Update company phone, email, address
   - Edit `js/main.js` - Update WhatsApp number (line ~90)
   - Edit `contact.php` - Update contact information and embedded map

4. **Add Images**
   - Add product images to `images/products/`
   - Add project images to `images/projects/`
   - Replace placeholder images with actual images

## 📝 Customization Guide

### Change Company Information

**Footer & Contact (includes/footer.php)**
```php
<p>Company Name: Sanitary Solutions</p>
<li class="mb-2"><i class="fas fa-phone text-accent"></i> <a href="tel:+923001234567">+92 (300) 1234567</a></li>
<li class="mb-2"><i class="fas fa-envelope text-accent"></i> <a href="mailto:info@sanitarysolutions.com">info@sanitarysolutions.com</a></li>
```

### Update Colors

Edit `css/style.css` - Line 10-15:
```css
:root {
    --primary-color: #1e3a5f;      /* Change this */
    --secondary-color: #0d7fb8;    /* Change this */
    --accent-color: #17a2b8;       /* Change this */
}
```

### Add New Products

Edit `products.php` - Add new product cards following the existing structure

### Update Blog Posts

Edit `blog.php` - Add new article cards in the blog posts section

### Change Brand Colors & Logo

1. Update color variables in `css/style.css`
2. Update logo in `includes/header.php` (line 30)

## 🔧 Configuration

### WhatsApp Integration
Update WhatsApp number in:
- `js/main.js` (line ~90)
- `includes/footer.php`

Example: `+923001234567` (Country code + number)

### Contact Form Email
To enable email sending, create `includes/send-email.php`:
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $to = 'info@sanitarysolutions.com';
    $subject = 'New Inquiry: ' . $data['subject'];
    $message = "Name: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\n\n{$data['message']}";
    
    if (mail($to, $subject, $message)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>
```

## 🎨 Design Features

### Color Scheme
- **Primary**: #1e3a5f (Dark Blue)
- **Secondary**: #0d7fb8 (Medium Blue)
- **Accent**: #17a2b8 (Light Blue)
- **Light Background**: #f8f9fa

### Typography
- Font Family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif
- Responsive font sizes
- Professional hierarchy

### Animations
- Fade-in animations on scroll (AOS)
- Smooth transitions on hover
- Gradient backgrounds
- Icon animations

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

## ✅ SEO Optimization

- Semantic HTML5 tags
- Meta descriptions and keywords
- Proper heading hierarchy
- Alt text for images
- Mobile-friendly design
- Fast loading speed
- Structured data support

## 🔒 Security

- Form validation on client-side
- Input sanitization recommended for production
- HTTPS recommended for production deployment
- No sensitive data stored in code

## 📞 Support Features

- **24/7 Contact Options**: Email, Phone, WhatsApp
- **Live Chat Ready**: Can be integrated with third-party services
- **FAQ Section**: For common questions
- **Contact Form**: For inquiries and support

## 📈 Future Enhancements

- [ ] Admin panel for content management
- [ ] Shopping cart functionality
- [ ] Payment gateway integration
- [ ] Live chat support
- [ ] Customer reviews and ratings
- [ ] Email newsletter subscription
- [ ] Multi-language support
- [ ] SEO optimizations
- [ ] Analytics integration

## 📄 License

This website template is provided for use by the client. All content, design, and code are proprietary.

## 👨‍💼 Created By

**Sanitary Solutions**
Premium Bathroom & Sanitary Products Provider

---

**Version**: 1.0  
**Last Updated**: January 2025  
**Compatibility**: PHP 7.4+, Modern Browsers

## 📞 Contact Information

- **Email**: info@sanitarysolutions.com
- **Phone**: +92 (300) 1234567
- **WhatsApp**: +92 (300) 1234567
- **Address**: 123 Business Street, City, Country

---

For technical support or customization inquiries, please contact the development team.
