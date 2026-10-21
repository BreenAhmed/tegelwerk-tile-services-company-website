# Tegelzetter Bedrijf Hozan - Professional Tile Installation Website

A modern, responsive website for Tegelzetter Bedrijf Hozan, a professional tile installation company specializing in ceramic tile installation services.

## 🎨 Design Features

- **Color Scheme**: Matches your company logo exactly
  - **Primary Black**: `#000000` (background)
  - **Bright Teal/Cyan**: `#00CED1` (accent color)
  - **Dark Charcoal Grey**: `#2F2F2F` (secondary elements)
  - **White**: `#FFFFFF` (text and highlights)

- **Logo Recreation**: CSS-based recreation of your geometric logo using clip-path and positioning
- **Modern Typography**: Inter font family for clean, professional appearance
- **Responsive Design**: Mobile-first approach with smooth animations

## 🚀 Features

### Navigation
- **Fixed Navigation Bar** with backdrop blur effect
- **Logo Display** with animated geometric shapes
- **Smooth Scrolling** to all sections
- **Mobile Hamburger Menu** for responsive navigation

### Language Support
- **Bilingual Support**: English and Dutch
- **Language Toggle Button** in the navigation
- **Dynamic Content Switching** for all text elements
- **Proper HTML lang attributes** for SEO

### Sections
1. **Hero Section**
   - Animated tile pattern background
   - Call-to-action button
   - Professional messaging

2. **About Us**
   - Company description
   - Statistics showcase (500+ projects, 15+ years, 100% satisfaction)
   - Professional image placeholder

3. **Services**
   - Residential tile installation
   - Commercial projects
   - Tile repair & maintenance
   - Custom design services

4. **Our Work**
   - Portfolio showcase
   - Project examples with descriptions
   - Hover effects and animations

5. **Contact**
   - Contact information display
   - Interactive contact form
   - Form validation and notifications

6. **Footer**
   - Company logo and links
   - Social media icons
   - Copyright information

## 🛠️ Technical Features

- **CSS Grid & Flexbox** for modern layouts
- **CSS Custom Properties** for consistent theming
- **Intersection Observer API** for scroll animations
- **Form Validation** with user feedback
- **Notification System** for form submissions
- **Parallax Effects** for enhanced user experience
- **Mobile-First Responsive Design**

## 📱 Responsive Design

- **Desktop**: Full layout with side-by-side content
- **Tablet**: Adjusted grid layouts and spacing
- **Mobile**: Stacked layouts with hamburger navigation
- **Touch-Friendly**: Optimized for mobile interactions

## 🚀 Getting Started

### Prerequisites
- Modern web browser
- Local web server (optional, for development)

### Installation
1. Download all files to your web server directory
2. Ensure all files are in the same folder:
   - `index.html`
   - `styles.css`
   - `script.js`
   - `README.md`

### Running the Website
- **Local Development**: Open `index.html` in your browser
- **Web Server**: Upload files to your hosting provider
- **Live Preview**: Use a local development server for best experience

## 🎯 Customization

### Colors
All colors are defined in CSS custom properties at the top of `styles.css`:
```css
:root {
    --primary-black: #000000;
    --primary-teal: #00CED1;
    --primary-cyan: #00FFFF;
    --dark-grey: #2F2F2F;
    --charcoal: #36454F;
}
```

### Content
- **Text Content**: Update text in `index.html` using the `data-en` and `data-nl` attributes
- **Images**: Replace placeholder divs with actual images
- **Contact Information**: Update phone, email, and address in the contact section

### Logo
The logo is recreated using CSS. To modify:
- Adjust sizes in `.logo-graphic` and `.logo-shape` classes
- Modify colors using the CSS custom properties
- Adjust positioning with the `top`, `left`, `right`, `bottom` properties

## 📧 Contact Form

The contact form includes:
- **Form Validation**: Required fields and email format checking
- **User Feedback**: Success/error notifications
- **Responsive Design**: Works on all device sizes
- **Accessibility**: Proper labels and form structure

**Note**: The form currently shows a success message. To make it functional, you'll need to:
1. Set up a backend server
2. Configure form submission handling
3. Add email sending functionality

## 🌐 Browser Support

- **Modern Browsers**: Chrome, Firefox, Safari, Edge (latest versions)
- **Mobile Browsers**: iOS Safari, Chrome Mobile
- **Fallbacks**: Graceful degradation for older browsers

## 📱 Mobile Features

- **Touch-Optimized**: Large touch targets and smooth scrolling
- **Responsive Images**: Automatically scaled for different screen sizes
- **Mobile Navigation**: Collapsible hamburger menu
- **Performance**: Optimized animations and transitions

## 🔧 Development

### File Structure
```
tegelwerk/
├── index.html          # Main HTML structure
├── styles.css          # All styling and animations
├── script.js           # JavaScript functionality
└── README.md           # This documentation
```

### CSS Architecture
- **CSS Custom Properties** for consistent theming
- **BEM-like naming** for maintainable styles
- **Mobile-first media queries**
- **Modular section styling**

### JavaScript Features
- **ES6+ syntax** with modern browser support
- **Event-driven architecture**
- **Modular function organization**
- **Performance optimizations**

## 🚀 Deployment

### Web Hosting
1. Upload all files to your web server
2. Ensure proper file permissions
3. Test all functionality on the live site

### Performance Optimization
- **Minify CSS and JavaScript** for production
- **Optimize images** for web use
- **Enable gzip compression** on your server
- **Use a CDN** for external resources

## 📞 Support

For technical support or customization requests:
- Review the code comments for guidance
- Check browser console for any errors
- Ensure all files are properly uploaded
- Verify file permissions on your server

## 🔄 Updates and Maintenance

### Regular Updates
- **Content Updates**: Modify text in `index.html`
- **Style Changes**: Update colors and layouts in `styles.css`
- **Functionality**: Add new features in `script.js`

### Version Control
- Keep backups of your working files
- Test changes on a staging environment
- Document any custom modifications

---

**Built with ❤️ for Tegelzetter Bedrijf Hozan**

This website showcases your professional tile installation services with a modern, responsive design that perfectly matches your company branding.
