<?php
$pageTitle = 'Contact Us - JM Marble | Get in Touch';
$pageDescription = 'Contact JM Marble for granite, marble, and chokhat enquiries. Call +91 90347 95377 or visit us. Serving Delhi, Gurugram, Noida, Faridabad.';
$pageKeywords = 'contact JM Marble, granite supplier contact, marble dealer phone, stone work enquiry';
$currentPage = 'contact';

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with us for any enquiries or requirements</p>
        <div class="breadcrumb">
            <a href="/">Home</a>
            <span class="separator">/</span>
            <span>Contact</span>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info-cards fade-in">
                <div class="contact-info-card">
                    <div class="icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h3>Call Us</h3>
                        <p><a href="tel:+919034795377">+91 90347 95377</a></p>
                        <p style="font-size: 0.85rem;">Available Mon-Sat, 9 AM - 7 PM</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="icon" style="background: var(--whatsapp-green);"><i class="fab fa-whatsapp"></i></div>
                    <div>
                        <h3>WhatsApp</h3>
                        <p><a href="https://wa.me/919034795377" target="_blank">+91 90347 95377</a></p>
                        <p style="font-size: 0.85rem;">Chat with us anytime for quick response</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="icon" style="background: var(--gold);"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h3>Our Location</h3>
                        <p>Delhi NCR, India</p>
                        <p style="font-size: 0.85rem;">Serving Delhi, Gurugram, Noida, Faridabad</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="icon" style="background: var(--primary);"><i class="fas fa-clock"></i></div>
                    <div>
                        <h3>Working Hours</h3>
                        <p>Monday - Saturday</p>
                        <p style="font-size: 0.85rem;">9:00 AM - 7:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper fade-in">
                <h2>Send Us a Message</h2>
                <p style="color: var(--gray); margin-bottom: 25px;">Fill out the form and we'll get back to you shortly.</p>

                <form action="/api/enquiry.php" method="POST" class="contact-form admin-form form-light">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ct_name">Your Name *</label>
                            <input type="text" id="ct_name" name="customer_name" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label for="ct_phone">Phone Number *</label>
                            <input type="tel" id="ct_phone" name="phone" placeholder="Enter phone number" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="ct_city">City</label>
                            <select id="ct_city" name="city">
                                <option value="">Select City</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Gurugram">Gurugram</option>
                                <option value="Noida">Noida</option>
                                <option value="Faridabad">Faridabad</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ct_requirement">Requirement</label>
                            <select id="ct_requirement" name="requirement">
                                <option value="">Select Requirement</option>
                                <option value="Granite Chokhat">Granite Chokhat</option>
                                <option value="Jodhpuriya Chokhat">Jodhpuriya Chokhat</option>
                                <option value="Marble">Marble</option>
                                <option value="Granite Stone">Granite Stone</option>
                                <option value="Custom Work">Custom Work</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ct_message">Message</label>
                        <textarea id="ct_message" name="message" placeholder="Tell us about your requirement..." rows="4"></textarea>
                    </div>

                    <input type="hidden" name="lead_source" value="Website">
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Google Map -->
<section class="map-section">
    <div class="container">
        <div class="map-container fade-in">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.89796785094!2d77.04417!3d28.5273!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7494e204dce!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="JM Marble Location"></iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
