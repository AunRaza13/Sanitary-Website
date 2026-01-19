# 🔧 Troubleshooting Guide

Common issues and solutions for the Sanitary Solutions Website.

## 🖥️ Website Won't Load

### Issue 1: "Page not found" or 404 error

**Symptoms**: 
- Website shows 404 error
- Can't access http://localhost/sanitary-website/

**Solutions**:

1. **Check folder location**
   - Ensure folder is in web root (htdocs for XAMPP)
   - Folder should be: `C:\xampp\htdocs\sanitary-website`
   - Not in a subfolder

2. **Check web server is running**
   - XAMPP: Start Apache from control panel
   - WAMP: Start Apache from taskbar
   - Verify in browser: http://localhost

3. **Check file path**
   - Try: http://localhost/sanitary-website/index.php
   - Check if index.php file exists in folder

4. **Clear browser cache**
   - Ctrl+Shift+Delete (Windows/Linux)
   - Cmd+Shift+Delete (Mac)
   - Or use Incognito/Private window

---

## 🎨 Styling Issues

### Issue 2: Website looks broken or unstyled

**Symptoms**:
- No colors, plain white background
- No styling applied
- Buttons look like plain text

**Solutions**:

1. **Check Bootstrap CDN**
   - Open Developer Tools (F12)
   - Check Console tab for errors
   - Look for failed CSS loading

2. **Check Internet Connection**
   - Bootstrap 5 is loaded from CDN
   - Requires internet connection
   - If offline, local copy needed

3. **Check CSS file**
   - Verify `css/style.css` exists
   - Check file path is correct
   - Size should be > 50KB

4. **Clear cache and reload**
   - Ctrl+F5 (hard refresh)
   - Or Ctrl+Shift+Delete then reload

5. **Check browser console**
   - F12 → Console tab
   - Look for red error messages
   - Note any missing files

---

### Issue 3: Images not showing

**Symptoms**:
- Image placeholders instead of actual images
- Broken image icons (X)
- All images missing

**Solutions**:

1. **Check image files exist**
   - Products: `images/products/` folder
   - Projects: `images/projects/` folder
   - Files should be .jpg, .png, etc.

2. **Check image file names**
   - Verify file names match URLs in HTML
   - File names are case-sensitive
   - No spaces in file names

3. **Check image paths**
   - Relative paths: `images/products/image.jpg`
   - Not absolute paths: `C:\xampp\...`
   - Test with placeholder images first

4. **Image format issues**
   - Supported: .jpg, .png, .gif, .webp
   - Not supported: .bmp, .tiff
   - Verify file extension

5. **File permissions**
   - Right-click image → Properties
   - Ensure readable permissions
   - Change permissions if needed

---

## 📱 Mobile & Responsive Issues

### Issue 4: Website doesn't look good on mobile

**Symptoms**:
- Text is too small
- Layout is broken on mobile
- Can't scroll properly
- Buttons don't align

**Solutions**:

1. **Check viewport meta tag**
   - Should be in `<head>` of every page
   - Look for: `<meta name="viewport" content="width=device-width, initial-scale=1.0">`
   - This is in includes/header.php

2. **Test on multiple devices**
   - Use Chrome DevTools (F12)
   - Click device icon (mobile simulator)
   - Test different screen sizes

3. **Bootstrap classes**
   - Verify Bootstrap classes used correctly
   - col-lg-3 col-md-6 (for responsive columns)
   - Check grid system

4. **Check CSS media queries**
   - In style.css around line 600+
   - Verify breakpoints match
   - 768px, 576px for mobile

5. **Touch interactions**
   - Make buttons large enough
   - Spacing between clickable elements
   - No hover-only content

---

## 🔗 Links & Navigation Issues

### Issue 5: Links not working

**Symptoms**:
- Clicking links does nothing
- 404 errors on links
- Navigation menu not working
- Links point to wrong pages

**Solutions**:

1. **Check file names**
   - Verify file exists: products.php, about.php, etc.
   - Check spelling and case
   - Should be lowercase

2. **Check link href**
   - Should be: `href="products.php"`
   - Not: `href="products.html"` or `href="products.php?"`
   - Relative paths work best

3. **Check menu in header.php**
   - All links should be present
   - File names should match actual files
   - No typos in file names

4. **Test locally first**
   - Test with: http://localhost/sanitary-website/products.php
   - Not: http://localhost/products.php
   - Folder path is important

5. **Check for hash links**
   - For anchor links: href="#productSection"
   - Element must have matching id
   - Example: id="productSection"

---

## 📧 Contact Form Issues

### Issue 6: Contact form not working

**Symptoms**:
- Form doesn't submit
- No confirmation message
- Email not received
- Form resets but nothing happens

**Solutions**:

1. **Check form validation**
   - Fill all required fields (marked with *)
   - Enter valid email address
   - Enter valid phone number (10+ digits)

2. **Browser console errors**
   - Press F12 → Console tab
   - Look for red error messages
   - Check JavaScript for syntax errors

3. **Check JavaScript file**
   - Verify `js/main.js` loaded
   - Check file size > 10KB
   - No syntax errors in console

4. **Test locally first**
   - Contact form shows success alert locally
   - For email: need PHP mail configuration
   - Or create send-email.php file

5. **For production email**
   - Create `includes/send-email.php`
   - Configure email settings
   - Test SMTP connection

6. **Form not submitting**
   - Check form ID: `id="contactForm"`
   - Check input names match JavaScript
   - Verify JavaScript event listeners attached

---

## ⚙️ JavaScript Issues

### Issue 7: Animations and features not working

**Symptoms**:
- No hover effects
- Animations not playing
- Buttons don't respond
- Product filtering not working
- Gallery doesn't filter

**Solutions**:

1. **Check JavaScript loads**
   - F12 → Console tab
   - Look for JavaScript errors
   - Check js/main.js in Network tab

2. **Check AOS library**
   - Animations on scroll not working
   - Verify AOS CDN link in footer
   - Load AOS CSS and JS

3. **Check jQuery dependency**
   - Some code might expect jQuery
   - Include jQuery if needed
   - Or rewrite without jQuery

4. **Console errors**
   - F12 → Console tab
   - Fix any red errors
   - Check file references

5. **Try console test**
   - Type: `console.log('test')`
   - If it works, JavaScript is running
   - Check for specific errors

---

## 🌍 WhatsApp & External Links

### Issue 8: WhatsApp links not working

**Symptoms**:
- WhatsApp links do nothing
- Wrong number opens
- Links don't open WhatsApp

**Solutions**:

1. **Check WhatsApp number format**
   - Should include country code: +923001234567
   - No spaces or special characters
   - In js/main.js around line 90
   - In contact.php
   - In includes/footer.php

2. **Test number format**
   - Country code: 92 (for Pakistan)
   - Number: 3001234567 (without leading 0)
   - Full format: +923001234567

3. **Test WhatsApp URL**
   - Manual test: https://wa.me/923001234567
   - Replace number with your actual number
   - Should open WhatsApp

4. **Browser settings**
   - Check if WhatsApp link permission blocked
   - Allow opening external apps
   - Check browser security settings

5. **Mobile devices**
   - Test on actual mobile device
   - WhatsApp app must be installed
   - Desktop browser may have limitations

---

## 🗺️ Google Maps Issues

### Issue 9: Map not showing on contact page

**Symptoms**:
- Blank iframe on contact page
- "Oops! Something went wrong" message
- Map loads but shows error

**Solutions**:

1. **Check iframe embed**
   - Verify iframe code in contact.php
   - Should have src attribute
   - Check for typos in URL

2. **Update coordinates**
   - Replace test coordinates with real location
   - Latitude: around 31.5204 (example)
   - Longitude: around 74.3587 (example)
   - Get from Google Maps

3. **Check Google Maps API**
   - Some features need API key
   - Basic embed doesn't need key
   - Get key from: https://developers.google.com/maps

4. **Internet connection**
   - Maps require internet
   - Check browser allows Google access
   - Not available offline

5. **Browser console**
   - F12 → Console
   - Look for Google Maps errors
   - Check iframe src is valid

---

## 🔐 Security & Permission Issues

### Issue 10: Permission denied or 403 error

**Symptoms**:
- "Access Denied" error
- "403 Forbidden" message
- Can't write to folders
- Form won't submit

**Solutions**:

1. **Check folder permissions**
   - Right-click folder → Properties
   - Security tab → Edit
   - Enable Read & Write for users
   - Windows: Add "Users" and grant permissions

2. **Check file permissions**
   - Right-click file → Properties
   - Ensure "Read" and "Write" enabled
   - Apply to all files in folder

3. **Check upload folder**
   - If exists: `images/uploads/`
   - Must be writable for file uploads
   - Set permissions to 755 or 777

4. **Check configuration files**
   - config.php file readable
   - includes/ folder accessible
   - No permission restrictions

---

## 📊 Performance Issues

### Issue 11: Website is slow

**Symptoms**:
- Takes > 5 seconds to load
- Images load slowly
- Animations are laggy
- Mobile is very slow

**Solutions**:

1. **Compress images**
   - Large images = slow loading
   - Use online tool: tinypng.com, compressor.io
   - Target size: < 100KB per image
   - Use .webp format if possible

2. **Minimize CSS/JS**
   - Remove unnecessary code
   - Minify files for production
   - Combine multiple CSS files

3. **Check network tab**
   - F12 → Network tab
   - Reload page
   - See which files load slowly
   - Check file sizes

4. **Optimize HTML**
   - Remove unused code
   - Minimize inline CSS
   - Defer JavaScript loading

5. **Check server response**
   - Server should respond < 600ms
   - Check with: https://tools.pingdom.com
   - Contact hosting provider if slow

---

## 🔍 Browser Compatibility Issues

### Issue 12: Website works in one browser but not another

**Symptoms**:
- Works in Chrome but not Firefox
- Mobile safari has issues
- IE doesn't support features
- Some CSS doesn't apply

**Solutions**:

1. **Test in multiple browsers**
   - Chrome, Firefox, Safari, Edge
   - Mobile browsers
   - Older versions if needed

2. **Check browser support**
   - Some CSS features not in older browsers
   - Check: caniuse.com
   - Add vendor prefixes if needed

3. **Use CSS prefixes**
   - -webkit- for Chrome/Safari
   - -moz- for Firefox
   - -ms- for IE/Edge

4. **Check CSS Grid/Flexbox**
   - Older browsers don't support
   - Use fallback layouts
   - Bootstrap handles most compatibility

5. **JavaScript compatibility**
   - Some JS features not in older browsers
   - Use polyfills for compatibility
   - Check console for errors

---

## 🆘 Getting More Help

### If still having issues:

1. **Check browser console** (F12)
   - Most errors shown here
   - Screenshot of errors
   - Note exact error messages

2. **Check file sizes**
   - CSS > 50KB
   - JS > 10KB
   - Missing = problem likely

3. **Verify folder structure**
   - css/ folder with style.css
   - js/ folder with main.js
   - images/ folder with subfolders
   - includes/ folder with header.php, footer.php

4. **Test with fresh files**
   - Extract clean copy
   - Test without modifications
   - Add customizations slowly

5. **Check documentation**
   - README.md - Full documentation
   - QUICK_START.md - Quick setup
   - Comments in code files

6. **Ask for help**
   - Include error messages
   - Describe what you changed
   - Include screenshots
   - Describe steps to reproduce

---

## 📝 Common Error Messages

### "403 Forbidden"
- File/folder permissions issue
- Solution: Change permissions to 755 or 777

### "404 Not Found"
- File doesn't exist
- Solution: Check file name and path

### "500 Internal Server Error"
- PHP syntax error
- Solution: Check PHP code, look at error logs

### "Connection refused"
- Web server not running
- Solution: Start Apache/Nginx

### "Cannot find module / require"
- Missing file
- Solution: Check file path and name

### "Uncaught SyntaxError"
- JavaScript syntax error
- Solution: Check JS file for errors

### "Mixed Content: The page was loaded over HTTPS, but requested an insecure resource"
- HTTP content on HTTPS page
- Solution: Use HTTPS for all resources

---

## 💡 Quick Diagnostic Checklist

When something doesn't work:

- [ ] Check browser console (F12)
- [ ] Check file path is correct
- [ ] Check file exists in folder
- [ ] Clear browser cache (Ctrl+F5)
- [ ] Test in different browser
- [ ] Check internet connection
- [ ] Check web server is running
- [ ] Check file permissions
- [ ] Look at specific error message
- [ ] Check for typos

---

**Still stuck?** Check the comments in the actual code files - they have helpful explanations!
