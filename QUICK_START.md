# 🚀 Quick Start Guide - Sanitary Website

## 📦 What's Included

Your complete sanitary and bathroom solutions website with:

✅ **7 Fully Functional Pages**
- Home Page with hero banner and featured products
- About Us with company story and team
- Products catalog with 12+ items and filtering
- Services with 6 categories and pricing packages
- Projects gallery with 12+ filterable projects
- Blog with articles and tips
- Contact page with form, map, and FAQs

✅ **Professional Features**
- Fully responsive design (mobile, tablet, desktop)
- Smooth animations and transitions
- Product inquiry system
- Contact form with validation
- WhatsApp integration
- Embedded Google Maps
- SEO optimized structure

✅ **Modern Technology**
- HTML5 semantic markup
- Bootstrap 5 responsive framework
- Custom CSS with animations
- Pure JavaScript (no jQuery required)
- AOS (Animate On Scroll) library
- Font Awesome icons

## ⚡ Installation (5 Minutes)

### Step 1: Extract Files
Place the `sanitary-website` folder in your web server's directory:
- **XAMPP**: `C:\xampp\htdocs\`
- **WAMP**: `C:\wamp\www\`
- **Other**: Your web root directory

### Step 2: Access the Website
Open your browser and go to:
```
http://localhost/sanitary-website/
```

✅ **Done!** Your website is live!

## 🎨 Customize Your Website (10 Minutes)

### 1️⃣ Update Company Information

**File**: `includes/footer.php` (Lines 35-60)

Change these details:
```html
<!-- Update company name -->
<h5><i class="fas fa-shower"></i> Sanitary Solutions</h5>

<!-- Update phone number -->
<li><a href="tel:+923001234567">+92 (300) 1234567</a></li>

<!-- Update email -->
<li><a href="mailto:info@sanitarysolutions.com">info@sanitarysolutions.com</a></li>

<!-- Update address -->
<li><span>123 Business Street, City, Country</span></li>
```

### 2️⃣ Update WhatsApp Number

**Files to update**:
- `js/main.js` (Line ~90)
- `contact.php` (Line ~85)
- `includes/footer.php` (Line ~53)

Change `+923001234567` to your WhatsApp number.

### 3️⃣ Change Website Colors

**File**: `css/style.css` (Lines 10-15)

```css
:root {
    --primary-color: #1e3a5f;      /* Main blue - change here */
    --secondary-color: #0d7fb8;    /* Lighter blue - change here */
    --accent-color: #17a2b8;       /* Accent blue - change here */
}
```

### 4️⃣ Replace Placeholder Images

Replace these placeholder images with your actual images:

**Products** (`products.php`):
- Replace all `https://via.placeholder.com/...` URLs with your product images
- Place images in `images/products/` folder

**Projects** (`projects.php`):
- Replace gallery placeholder images
- Place images in `images/projects/` folder

**Home Page** (`index.php`):
- Update featured products section with real images
- Update testimonial avatars (if needed)

### 5️⃣ Update Company Text

Edit these files to match your company:

- **Home**: `index.php` - Company intro and features
- **About**: `about.php` - Company story and team details
- **Services**: `services.php` - Your actual services
- **Blog**: `blog.php` - Your articles and tips

## 🔧 Advanced Customization

### Add Google Analytics
Add to `includes/footer.php` before `</body>`:
```html
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_ID');
</script>
```

### Add More Products
**Edit**: `products.php` - Copy any product card and modify:
```html
<div class="col-lg-3 col-md-6 product-item" data-category="wash-basins">
    <div class="product-card">
        <!-- Copy and modify product HTML -->
    </div>
</div>
```

### Add More Blog Posts
**Edit**: `blog.php` - Add new article cards in the main section

### Update Contact Email Destination
**Edit**: `contact.php` - Line ~85 and create `includes/send-email.php` for email functionality

## 📊 File Structure

```
sanitary-website/
├── index.php           ← Home page
├── about.php          ← About page
├── products.php       ← Products catalog
├── services.php       ← Services page
├── projects.php       ← Portfolio/Gallery
├── blog.php           ← Blog articles
├── contact.php        ← Contact page
├── README.md          ← Full documentation
├── css/
│   └── style.css      ← All styling
├── js/
│   └── main.js        ← JavaScript features
├── images/
│   ├── products/      ← Product images
│   ├── projects/      ← Project images
│   └── testimonials/  ← Customer photos
└── includes/
    ├── header.php     ← Navigation menu
    └── footer.php     ← Footer & scripts
```

## ✨ Key Features Explained

### 1. Product Filtering
- Click filter buttons on Products page
- Products auto-filter by category
- Fully responsive on mobile

### 2. Gallery Filtering
- Click category buttons on Projects page
- Gallery items fade in/out smoothly
- Hover shows project details

### 3. Contact Form
- Validates all inputs
- Shows success message on submit
- Can be connected to email system

### 4. Smooth Animations
- Elements animate on scroll
- Hover effects on cards
- Gradient animations on sections

### 5. Mobile Responsive
- Auto-adjusts layout for all screens
- Touch-friendly buttons
- Mobile menu collapses navigation

## 🎯 Important URLs to Update

These are placeholder URLs - replace with your actual details:

1. **Phone Number**: `+923001234567`
   - In `js/main.js`, `contact.php`, `includes/footer.php`

2. **Email**: `info@sanitarysolutions.com`
   - In `contact.php`, `includes/footer.php`

3. **WhatsApp**: Same phone number
   - In `js/main.js`, `contact.php`, `includes/footer.php`

4. **Address**: `123 Business Street, City, Country`
   - In `contact.php`, `includes/footer.php`

5. **Google Map**: Embedded in `contact.php` (Line ~150)
   - Replace coordinates with your business location

## ⚙️ Technical Requirements

- **PHP**: 7.4 or higher
- **Browser**: Modern browsers (Chrome, Firefox, Safari, Edge)
- **Internet**: Required for CDN libraries (Bootstrap, Font Awesome, AOS)

## 🚨 Common Issues & Solutions

### **Issue**: Images not showing
**Solution**: 
- Check image file names match URLs
- Place images in correct folders
- Use relative paths

### **Issue**: Styling looks broken
**Solution**: 
- Check Bootstrap CDN link is active
- Verify CSS file path is correct
- Clear browser cache

### **Issue**: Form not working
**Solution**: 
- Form shows success message locally
- For email: Create `includes/send-email.php`
- Test with console for errors

### **Issue**: Animations not working
**Solution**: 
- Check AOS library is loading
- Scroll down to see animations
- Verify JavaScript is not blocked

## 📱 Testing on Different Devices

### Mobile (iPhone/Android)
- Test with Chrome DevTools (F12)
- Set device type to mobile
- Check responsive breakpoints

### Tablet
- Test with iPad/tablet in DevTools
- Verify touch interactions work

### Desktop
- Test on large screens
- Check layout spacing

## 🔐 Before Going Live

1. ✅ Replace all placeholder images
2. ✅ Update all company information
3. ✅ Test all links and forms
4. ✅ Check mobile responsiveness
5. ✅ Get SSL certificate
6. ✅ Set up email forwarding
7. ✅ Add Google Analytics
8. ✅ Test WhatsApp links
9. ✅ Optimize images for web
10. ✅ Do final review of all pages

## 🎓 Learning Resources

- **Bootstrap 5**: https://getbootstrap.com/docs/5.0/
- **Font Awesome**: https://fontawesome.com/icons
- **AOS Animation**: https://michalsnik.github.io/aos/
- **Google Maps API**: https://developers.google.com/maps

## 💡 Tips & Tricks

1. **Faster Loading**: Compress images before uploading
2. **Better SEO**: Add descriptive alt text to all images
3. **Mobile First**: Test mobile version first
4. **Accessibility**: Ensure good color contrast
5. **Performance**: Minimize CSS/JS files before production

## 🆘 Need Help?

Refer to these files for detailed information:
- `README.md` - Complete documentation
- `css/style.css` - Styling comments
- `js/main.js` - JavaScript function comments

## 🎉 You're All Set!

Your professional sanitary website is ready to use. Start customizing it with your company details and let your business shine online!

---

**Questions?** Check the comments in the HTML/CSS/JS files or refer to the README.md for detailed documentation.

**Happy Coding!** 🚀
