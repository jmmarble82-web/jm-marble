# JM Marble - Premium Stone Solutions Website

A complete business website for JM Marble - a granite, marble, and chokhat supplier in Delhi NCR, India.

## Technology Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** SQLite
- **Hosting:** Hostinger compatible

## Features

### Frontend
- Responsive design (mobile, tablet, desktop)
- Home page with hero, categories, products, reviews, enquiry form, map
- Products page with category filters
- Project gallery with lightbox
- Enquiry form with image upload
- About Us and Contact pages
- Floating WhatsApp and Call buttons
- SEO optimized with meta tags, alt tags, structured markup

### Admin Dashboard (`/admin`)
- Secure admin authentication
- Lead management with status tracking, notes, reminders
- Product CRUD (add, edit, delete with images)
- Project gallery management
- Quotation generator with printable PDF
- Lead export to CSV/Excel
- Lead source tracking (Facebook Ads, Google Ads, WhatsApp, Website)
- Dashboard with stats and pending reminders

### Integrations
- WhatsApp chat button (+91 90347 95377)
- Google Maps location
- Google Analytics (placeholder ready)
- Lead source tracking via UTM parameters

## Deployment (Hostinger)

1. Upload all files to your Hostinger `public_html` directory
2. Ensure PHP 7.4+ is available
3. Ensure SQLite3 PHP extension is enabled
4. The database will auto-initialize on first visit
5. Access admin panel at `/admin/login.php`

### Admin Credentials
- **Email:** admin@jmmarble.com
- **Password:** Jmmarble@2026

## Directory Structure

```
jm-marble/
├── admin/              # Admin dashboard
│   ├── api/            # Admin API endpoints
│   ├── includes/       # Admin header/footer
│   ├── index.php       # Dashboard
│   ├── leads.php       # Lead management
│   ├── products.php    # Product management
│   ├── projects.php    # Project management
│   ├── quotations.php  # Quotation generator
│   ├── login.php       # Admin login
│   └── logout.php      # Admin logout
├── api/                # Public API endpoints
│   └── enquiry.php     # Enquiry submission
├── assets/
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── images/         # Static images
├── database/           # SQLite database (auto-created)
├── includes/           # PHP includes
│   ├── auth.php        # Authentication
│   ├── db.php          # Database & schema
│   ├── helpers.php     # Helper functions
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── uploads/            # User uploads
├── .htaccess           # Apache config
├── index.php           # Home page
├── products.php        # Products page
├── gallery.php         # Project gallery
├── enquiry.php         # Enquiry form
├── about.php           # About page
├── contact.php         # Contact page
└── 404.php             # Error page
```

## Lead Source Tracking

Add UTM parameters to your ad URLs:
- Facebook: `?utm_source=facebook`
- Google: `?utm_source=google`
- WhatsApp: `?utm_source=whatsapp`
