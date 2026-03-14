<?php
$pageTitle = 'Project Gallery - JM Marble | Our Completed Work';
$pageDescription = 'View our completed granite chokhat installations, marble flooring projects, and stone work across Delhi NCR. Quality craftsmanship in every project.';
$pageKeywords = 'granite chokhat installation, marble flooring project, stone work gallery, JM Marble projects';
$currentPage = 'gallery';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDB();

$projects = [];
$result = $db->query("SELECT * FROM projects ORDER BY created_at DESC");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $projects[] = $row;
}

$db->close();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Project Gallery</h1>
        <p>Explore our completed granite, marble, and chokhat installation projects</p>
        <div class="breadcrumb">
            <a href="/">Home</a>
            <span class="separator">/</span>
            <span>Gallery</span>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="projects-section">
    <div class="container">
        <!-- Gallery Filters -->
        <div class="gallery-filters">
            <button class="gallery-filter-btn active" data-filter="all">All Projects</button>
            <button class="gallery-filter-btn" data-filter="Granite Chokhat">Granite Chokhat</button>
            <button class="gallery-filter-btn" data-filter="Jodhpuriya Chokhat">Jodhpuriya Chokhat</button>
            <button class="gallery-filter-btn" data-filter="Marble">Marble</button>
            <button class="gallery-filter-btn" data-filter="Granite Stone">Granite Stone</button>
        </div>

        <?php if (empty($projects)): ?>
            <div style="text-align: center; padding: 60px 0;">
                <i class="fas fa-images" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
                <h3>Gallery coming soon</h3>
                <p style="color: var(--gray);">We are updating our project gallery. Please check back later.</p>
            </div>
        <?php else: ?>
            <div class="project-grid">
                <?php foreach ($projects as $project): ?>
                <div class="project-card fade-in" data-category="<?php echo htmlspecialchars($project['category']); ?>" data-lightbox="">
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
                        <p><?php echo htmlspecialchars($project['description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="enquiry-section">
    <div class="container">
        <div class="section-title">
            <h2>Want Similar Work Done?</h2>
            <p>Contact us to discuss your project requirements</p>
        </div>
        <div style="text-align: center;">
            <a href="/enquiry" class="btn btn-gold btn-lg"><i class="fas fa-file-alt"></i> Get Free Quote</a>
            <a href="https://wa.me/919034795377?text=Hi%20JM%20Marble%2C%20I%20saw%20your%20project%20gallery%20and%20want%20similar%20work%20done." target="_blank" class="btn btn-whatsapp btn-lg" style="margin-left: 15px;"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
