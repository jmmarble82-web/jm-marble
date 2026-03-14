<?php
$pageTitle = 'Products - JM Marble | Granite, Marble & Chokhat Collection';
$pageDescription = 'Browse our premium collection of granite chokhat, Jodhpuriya chokhat, marble, and granite stone. Best quality products at competitive prices in Delhi NCR.';
$pageKeywords = 'granite chokhat, jodhpuriya chokhat, marble flooring, granite stone, stone products delhi';
$currentPage = 'products';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDB();

$category = isset($_GET['category']) ? $_GET['category'] : '';

$query = "SELECT * FROM products";
$params = [];
if ($category && in_array($category, getProductCategories())) {
    $query .= " WHERE category = :category";
    $params[':category'] = $category;
}
$query .= " ORDER BY is_featured DESC, created_at DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$result = $stmt->execute();

$products = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $products[] = $row;
}

$db->close();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo $category ? htmlspecialchars($category) : 'Our Products'; ?></h1>
        <p>Premium quality granite, marble, and chokhat products for your home</p>
        <div class="breadcrumb">
            <a href="/">Home</a>
            <span class="separator">/</span>
            <span>Products</span>
            <?php if ($category): ?>
                <span class="separator">/</span>
                <span><?php echo htmlspecialchars($category); ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section" style="background: var(--white);">
    <div class="container">
        <!-- Category Filters -->
        <div class="gallery-filters">
            <a href="/products" class="gallery-filter-btn <?php echo !$category ? 'active' : ''; ?>">All Products</a>
            <?php foreach (getProductCategories() as $cat): ?>
                <a href="/products?category=<?php echo urlencode($cat); ?>" class="gallery-filter-btn <?php echo $category === $cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
            <div style="text-align: center; padding: 60px 0;">
                <i class="fas fa-box-open" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
                <h3>No products found</h3>
                <p style="color: var(--gray);">Please check back later or <a href="/enquiry" style="color: var(--accent);">send us an enquiry</a>.</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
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
                        <?php if ($product['is_featured']): ?>
                            <span class="product-badge">Featured</span>
                        <?php elseif ($product['is_top_selling']): ?>
                            <span class="product-badge" style="background: var(--gold);">Top Selling</span>
                        <?php endif; ?>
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
                            <a href="https://wa.me/919034795377?text=Hi%2C%20I%20am%20interested%20in%20<?php echo urlencode($product['name']); ?>.%20Please%20share%20price%20and%20details." target="_blank" class="btn btn-whatsapp btn-sm"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="enquiry-section">
    <div class="container">
        <div class="section-title">
            <h2>Can't Find What You're Looking For?</h2>
            <p>Contact us with your custom requirements and we'll provide the best solution</p>
        </div>
        <div style="text-align: center;">
            <a href="/enquiry" class="btn btn-gold btn-lg"><i class="fas fa-file-alt"></i> Send Custom Enquiry</a>
            <a href="https://wa.me/919034795377?text=Hi%20JM%20Marble%2C%20I%20have%20a%20custom%20requirement." target="_blank" class="btn btn-whatsapp btn-lg" style="margin-left: 15px;"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
