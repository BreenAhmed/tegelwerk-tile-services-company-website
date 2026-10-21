# 📧 Contact Form Email Setup Guide

## ✅ **What's Been Set Up:**

1. **Contact Form Processing Script** (`process-contact.php`)
2. **Email Configuration File** (`config/email-config.php`)
3. **Form JavaScript** (added to `contact.php`)
4. **Success/Error Message Display**

## 🔧 **Step 1: Configure Your Email Address**

Edit the file `config/email-config.php`:

```php
<?php
// Change this to your actual email address
define('CONTACT_EMAIL', 'your-actual-email@gmail.com');

// Optional: Your company name
define('COMPANY_NAME', 'Tegelzetter Bedrijf Hozan');

// Optional: Your website URL
define('WEBSITE_URL', 'http://localhost/tegelwerk');
?>
```

**Replace `'your-actual-email@gmail.com'` with your real email address.**

## 📧 **Step 2: Test the Contact Form**

1. **Fill out the contact form** on your website
2. **Submit the form**
3. **Check your email** for:
   - **Form submission notification** (sent to your email)
   - **Confirmation email** (sent to the person who submitted the form)

## ⚠️ **Important Notes:**

### **For Local Development (XAMPP):**
- The `mail()` function requires a mail server
- **XAMPP doesn't include a mail server by default**
- You may need to install and configure a local mail server

### **For Production (Live Website):**
- The `mail()` function should work if your hosting provider has mail services enabled
- **More reliable option:** Use SMTP with PHPMailer (see Alternative Solutions below)

## 🚀 **Alternative Solutions (More Reliable):**

### **Option A: External Email Service (Recommended)**
Use services like **Formspree** or **Netlify Forms**:

1. **Formspree** (Free tier available):
   - Go to [formspree.io](https://formspree.io)
   - Create account and get your form endpoint
   - Change form action to: `action="https://formspree.io/f/YOUR_FORM_ID"`

2. **Netlify Forms** (Free tier available):
   - Deploy to Netlify
   - Add `data-netlify="true"` to your form
   - Forms are automatically processed

### **Option B: SMTP with PHPMailer (Professional)**
For reliable email delivery:

1. **Install PHPMailer:**
   ```bash
   composer require phpmailer/phpmailer
   ```

2. **Configure SMTP settings** in your hosting provider
3. **Use Gmail, Outlook, or other SMTP servers**

## 🔍 **Troubleshooting:**

### **If emails aren't sending:**
1. **Check XAMPP mail configuration**
2. **Verify your email address** in `config/email-config.php`
3. **Check browser console** for JavaScript errors
4. **Test with external email service** (Formspree)

### **If you get errors:**
1. **Check file permissions** (should be 644)
2. **Verify PHP mail function** is enabled
3. **Check XAMPP error logs**

## 📱 **Testing:**

1. **Open your website** in browser
2. **Go to Contact page**
3. **Fill out the form** with test data
4. **Submit and check** for success message
5. **Check your email** for notifications

## 🎯 **Next Steps:**

1. **Set your email address** in `config/email-config.php`
2. **Test the form** locally
3. **Consider external email service** for production
4. **Customize email templates** if needed

---

**Need Help?** Check your XAMPP error logs or consider using an external email service for more reliable delivery.


