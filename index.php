<?php
$pageTitle = 'JM Marble - Premium Granite, Marble & Chokhat Supplier in Delhi NCR';
$pageDescription = 'JM Marble offers premium quality granite chokhat, Jodhpuriya chokhat, marble flooring, and granite stone in Delhi, Gurugram, Noida, Faridabad. Get free quotes now!';
$pageKeywords = 'granite chokhat delhi, marble supplier delhi, jodhpuriya chokhat delhi, granite stone supplier, marble flooring delhi NCR';
$currentPage = 'home';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDB();

// Fetch top selling products
$topProducts = [];
$result = $db->query("SELECT * FROM products WHERE is_top_selling = 1 ORDER BY created_at DESC LIMIT 4");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $topProducts[] = $row;
}

// Fetch featured projects
$featuredProjects = [];
$result = $db->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 4");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $featuredProjects[] = $row;
}

// Fetch reviews
$reviews = [];
$result = $db->query("SELECT * FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 4");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $reviews[] = $row;
}

$db->close();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Premium <span>Granite & Marble</span> Solutions for Your Home</h1>
            <p class="hero-subtitle">Delhi NCR's Trusted Stone Supplier</p>
            <p>Transform your space with our premium quality granite chokhat, Jodhpuriya chokhat, marble flooring, and granite stone. Serving Delhi, Gurugram, Noida & Faridabad.</p>
            <div class="hero-buttons">
                <a href="/products" class="btn btn-gold btn-lg"><i class="fas fa-th-large"></i> View Products</a>
                <a href="/enquiry" class="btn btn-primary btn-lg"><i class="fas fa-file-alt"></i> Get Free Quote</a>
                <a href="https://wa.me/919034795377?text=Hi%20JM%20Marble%2C%20I%20am%20interested%20in%20your%20products." target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <h3>500+</h3>
                    <p>Projects Completed</p>
                </div>
                <div class="hero-stat">
                    <h3>1000+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="hero-stat">
                    <h3>10+</h3>
                    <p>Years Experience</p>
                </div>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-image-placeholder">
                <i class="fas fa-gem"></i>
            </div>
        </div>
    </div>
</section>

<!-- Product Categories -->
<section class="categories" id="categories">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Our Product Categories</h2>
            <p>Explore our wide range of premium granite, marble, and chokhat products</p>
        </div>

        <div class="category-grid">
            <a href="/products?category=Granite+Chokhat" class="category-card fade-in">
                <div class="category-card-image">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="category-card-body">
                    <h3>Granite Chokhat</h3>
                    <p>Premium granite door frames with polished finish for elegant entrances</p>
                </div>
            </a>

            <a href="/products?category=Jodhpuriya+Chokhat" class="category-card fade-in">
                <div class="category-card-image">
                    <i class="fas fa-archway"></i>
                </div>
                <div class="category-card-body">
                    <h3>Jodhpuriya Chokhat</h3>
                    <p>Traditional Jodhpur stone chokhat with intricate hand carvings</p>
                </div>
            </a>

            <a href="/products?category=Marble" class="category-card fade-in">
                <div class="category-card-image">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="category-card-body">
                    <h3>Marble</h3>
                    <p>Premium Italian and Indian marble for flooring and countertops</p>
                </div>
            </a>

            <a href="/products?category=Granite+Stone" class="category-card fade-in">
                <div class="category-card-image">
                    <i class="fas fa-cubes"></i>
                </div>
                <div class="category-card-body">
                    <h3>Granite Stone</h3>
                    <p>Durable granite stone for flooring, elevation, and countertops</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Top Selling Products -->
<section class="products-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Top Selling Products</h2>
            <p>Our most popular granite, marble, and chokhat products loved by customers</p>
        </div>

        <div class="product-grid">
            <?php foreach ($topProducts as $product): ?>
            <div class="product-card fade-in">
                <div class="product-card-image">
                    <?php
                    $images = json_decode($product['images'], true);
                    if (!empty($images) && isset($images[0])):
                    ?>
                        <img src="<?php echo htmlspecialchars($images[0]); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                    <?php else: ?>
                        <i class="fas fa-image"></i>
                    <?php endif; ?>
                    <span class="product-badge">Top Selling</span>
                </div>
                <div class="product-card-body">
                    <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <?php if (!empty($product['sizes'])): ?>
                    <div class="product-sizes">
                        <?php foreach (explode(',', $product['sizes']) as $size): ?>
                            <span><?php echo htmlspecialchars(trim($size)); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <div class="product-card-actions">
                        <a href="/enquiry?product=<?php echo urlencode($product['name']); ?>" class="btn btn-primary btn-sm">Get Quote</a>
                        <a href="https://wa.me/919034795377?text=Hi%2C%20I%20am%20interested%20in%20<?php echo urlencode($product['name']); ?>" target="_blank" class="btn btn-whatsapp btn-sm"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="/products" class="btn btn-outline"><i class="fas fa-th-large"></i> View All Products</a>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="projects-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Our Recent Projects</h2>
            <p>See our completed granite chokhat, marble flooring, and stone installation work</p>
        </div>

        <div class="project-grid">
            <?php foreach ($featuredProjects as $project): ?>
            <div class="project-card fade-in" data-lightbox="">
                <div class="project-card-image">
                    <?php
                    $images = json_decode($project['images'], true);
                    if (!empty($images) && isset($images[0])):
                    ?>
                        <img src="<?php echo htmlspecialchars($images[0]); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" loading="lazy">
                    <?php else: ?>
                        <i class="fas fa-hard-hat"></i>
                    <?php endif; ?>
                </div>
                <div class="project-card-overlay">
                    <span class="project-category-tag"><?php echo htmlspecialchars($project['category']); ?></span>
                    <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="/gallery" class="btn btn-outline"><i class="fas fa-images"></i> View Full Gallery</a>
        </div>
    </div>
</section>

<!-- Customer Reviews -->
<section class="reviews-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>What Our Customers Say</h2>
            <p>Trusted by hundreds of satisfied customers across Delhi NCR</p>
        </div>

        <div class="review-grid">
            <?php foreach ($reviews as $review): ?>
            <div class="review-card fade-in">
                <div class="review-stars">
                    <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                        <i class="fas fa-star"></i>
                    <?php endfor; ?>
                    <?php for ($i = $review['rating']; $i < 5; $i++): ?>
                        <i class="far fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($review['review_text']); ?></p>
                <p class="review-author"><?php echo htmlspecialchars($review['customer_name']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Quick Enquiry Section -->
<section class="enquiry-section" id="enquiry">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Request a Free Quote</h2>
            <p>Fill in the form below and we will get back to you with the best prices</p>
        </div>

        <form class="enquiry-form fade-in" action="/api/enquiry.php" method="POST">
            <div class="form-group">
                <label for="home_name">Your Name *</label>
                <input type="text" id="home_name" name="customer_name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="home_phone">Phone Number *</label>
                <input type="tel" id="home_phone" name="phone" placeholder="Enter phone number" required>
            </div>
            <div class="form-group">
                <label for="home_city">City</label>
                <select id="home_city" name="city">
                    <option value="">Select City</option>
                    <option value="Delhi">Delhi</option>
                    <option value="Gurugram">Gurugram</option>
                    <option value="Noida">Noida</option>
                    <option value="Faridabad">Faridabad</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="home_requirement">Requirement</label>
                <select id="home_requirement" name="requirement">
                    <option value="">Select Requirement</option>
                    <option value="Granite Chokhat">Granite Chokhat</option>
                    <option value="Jodhpuriya Chokhat">Jodhpuriya Chokhat</option>
                    <option value="Marble">Marble</option>
                    <option value="Granite Stone">Granite Stone</option>
                    <option value="Custom Work">Custom Work</option>
                </select>
            </div>
            <div class="form-group full-width">
                <label for="home_message">Message (Optional)</label>
                <textarea id="home_message" name="message" placeholder="Tell us about your requirement..." rows="3"></textarea>
            </div>
            <input type="hidden" name="lead_source" value="Website">
            <button type="submit" class="btn btn-gold btn-lg"><i class="fas fa-paper-plane"></i> Submit Enquiry</button>
        </form>
    </div>
</section>

<!-- Google Map -->
<section class="map-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Our Location</h2>
            <p>Visit us or we deliver across Delhi NCR</p>
        </div>
        <div class="map-container fade-in">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.89796785094!2d77.04417!3d28.5273!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7494e204dce!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="JM Marble Location"></iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
