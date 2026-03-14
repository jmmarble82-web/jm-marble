<?php
$pageTitle = 'Send Enquiry - JM Marble | Get Free Quote';
$pageDescription = 'Send your enquiry for granite chokhat, Jodhpuriya chokhat, marble, or granite stone. Get free quotes from JM Marble, Delhi NCR trusted supplier.';
$pageKeywords = 'granite quote, marble quote, chokhat price, stone enquiry delhi';
$currentPage = 'enquiry';

require_once __DIR__ . '/includes/helpers.php';

$preselectedProduct = isset($_GET['product']) ? $_GET['product'] : '';
$utmSource = isset($_GET['utm_source']) ? $_GET['utm_source'] : '';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Send Enquiry</h1>
        <p>Fill in the form below and we'll get back to you with the best prices</p>
        <div class="breadcrumb">
            <a href="/">Home</a>
            <span class="separator">/</span>
            <span>Enquiry</span>
        </div>
    </div>
</section>

<!-- Enquiry Form Section -->
<section class="enquiry-page-section">
    <div class="container">
        <div class="enquiry-page-form fade-in">
            <h2 style="margin-bottom: 10px;">Request a Free Quote</h2>
            <p style="color: var(--gray); margin-bottom: 30px;">Our team will contact you within 24 hours with the best prices.</p>

            <div id="formAlert"></div>

            <form action="/api/enquiry.php" method="POST" enctype="multipart/form-data" class="admin-form form-light">
                <div class="form-row">
                    <div class="form-group">
                        <label for="eq_name">Your Name *</label>
                        <input type="text" id="eq_name" name="customer_name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="eq_phone">Phone Number *</label>
                        <input type="tel" id="eq_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="eq_city">City</label>
                        <select id="eq_city" name="city">
                            <option value="">Select City</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Gurugram">Gurugram</option>
                            <option value="Noida">Noida</option>
                            <option value="Faridabad">Faridabad</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="eq_requirement">Requirement *</label>
                        <select id="eq_requirement" name="requirement" required>
                            <option value="">Select Requirement</option>
                            <option value="Granite Chokhat" <?php echo $preselectedProduct === 'Granite Chokhat' ? 'selected' : ''; ?>>Granite Chokhat</option>
                            <option value="Jodhpuriya Chokhat" <?php echo $preselectedProduct === 'Jodhpuriya Chokhat' ? 'selected' : ''; ?>>Jodhpuriya Chokhat</option>
                            <option value="Marble" <?php echo $preselectedProduct === 'Marble' ? 'selected' : ''; ?>>Marble</option>
                            <option value="Granite Stone" <?php echo $preselectedProduct === 'Granite Stone' ? 'selected' : ''; ?>>Granite Stone</option>
                            <option value="Custom Work">Custom Work</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="eq_message">Additional Details</label>
                    <textarea id="eq_message" name="message" placeholder="Tell us about your requirement, quantity needed, preferred delivery location, etc." rows="4"><?php echo $preselectedProduct ? "I am interested in " . htmlspecialchars($preselectedProduct) . ". Please share price and details." : ""; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Upload Reference Image (Optional)</label>
                    <div class="file-upload">
                        <input type="file" name="enquiry_image" accept="image/*">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload or drag & drop an image</p>
                        <p style="font-size: 0.8rem;">JPG, PNG, WebP (Max 5MB)</p>
                    </div>
                </div>

                <input type="hidden" name="lead_source" value="<?php echo htmlspecialchars($utmSource ?: 'Website'); ?>">

                <div style="text-align: center; margin-top: 10px;">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Submit Enquiry</button>
                </div>
            </form>

            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--light-gray);">
                <p style="color: var(--gray); margin-bottom: 10px;">Or contact us directly</p>
                <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                    <a href="https://wa.me/919034795377?text=Hi%20JM%20Marble%2C%20I%20want%20to%20enquire%20about%20your%20products." target="_blank" class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
                    <a href="tel:+919034795377" class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
