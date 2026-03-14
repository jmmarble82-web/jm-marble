<?php
/**
 * Database connection and initialization for JM Marble
 * Uses SQLite for portability and easy Hostinger deployment
 */

define('DB_PATH', __DIR__ . '/../database/jmmarble.db');

function getDB() {
    $dbDir = dirname(DB_PATH);
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0755, true);
    }

    $db = new SQLite3(DB_PATH);
    $db->busyTimeout(5000);
    $db->exec('PRAGMA journal_mode = WAL');
    $db->exec('PRAGMA foreign_keys = ON');

    return $db;
}

function initDatabase() {
    $db = getDB();

    // Products table
    $db->exec("CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        category TEXT NOT NULL,
        sizes TEXT,
        images TEXT,
        is_featured INTEGER DEFAULT 0,
        is_top_selling INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Leads table
    $db->exec("CREATE TABLE IF NOT EXISTS leads (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        city TEXT,
        requirement TEXT,
        message TEXT,
        image_path TEXT,
        lead_source TEXT DEFAULT 'Website',
        status TEXT DEFAULT 'New Lead',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Lead notes table
    $db->exec("CREATE TABLE IF NOT EXISTS lead_notes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        lead_id INTEGER NOT NULL,
        note TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
    )");

    // Lead reminders table
    $db->exec("CREATE TABLE IF NOT EXISTS lead_reminders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        lead_id INTEGER NOT NULL,
        reminder_date DATE NOT NULL,
        reminder_text TEXT,
        is_completed INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
    )");

    // Projects table
    $db->exec("CREATE TABLE IF NOT EXISTS projects (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        category TEXT,
        images TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Quotations table
    $db->exec("CREATE TABLE IF NOT EXISTS quotations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        lead_id INTEGER,
        customer_name TEXT NOT NULL,
        items TEXT NOT NULL,
        transport_charges REAL DEFAULT 0,
        total_amount REAL DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE SET NULL
    )");

    // Reviews table
    $db->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_name TEXT NOT NULL,
        rating INTEGER DEFAULT 5,
        review_text TEXT,
        is_approved INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Admin settings table
    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        key TEXT PRIMARY KEY,
        value TEXT
    )");

    // Insert default admin credentials if not exists
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM settings WHERE key = 'admin_email'");
    $result = $stmt->execute()->fetchArray();
    if ($result['cnt'] == 0) {
        $db->exec("INSERT INTO settings (key, value) VALUES ('admin_email', 'admin@jmmarble.com')");
        $hashedPassword = password_hash('Jmmarble@2026', PASSWORD_DEFAULT);
        $db->exec("INSERT INTO settings (key, value) VALUES ('admin_password', '$hashedPassword')");
    }

    // Insert sample products if empty
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM products");
    $result = $stmt->execute()->fetchArray();
    if ($result['cnt'] == 0) {
        insertSampleData($db);
    }

    $db->close();
}

function insertSampleData($db) {
    // Sample products
    $products = [
        ['Rajasthani Granite Chokhat', 'Premium quality Rajasthani granite chokhat with polished finish. Perfect for main doors and room entrances.', 'Granite Chokhat', '7x3 ft, 7x4 ft, 8x4 ft', '[]', 1, 1],
        ['Jodhpuriya Chokhat Classic', 'Traditional Jodhpur stone chokhat with intricate carvings. Durable and elegant for all door frames.', 'Jodhpuriya Chokhat', '7x3 ft, 7x4 ft', '[]', 1, 0],
        ['Italian White Marble', 'Premium Italian white marble for flooring and countertops. High gloss finish with natural veining.', 'Marble', '2x2 ft, 3x3 ft, 4x2 ft', '[]', 1, 1],
        ['Black Galaxy Granite', 'Imported Black Galaxy granite stone for kitchen countertops and flooring. Scratch resistant and durable.', 'Granite Stone', '2x2 ft, 3x2 ft, 4x2 ft', '[]', 0, 1],
        ['Makrana White Marble', 'Famous Makrana white marble, same as used in Taj Mahal. Premium quality for luxury interiors.', 'Marble', '2x2 ft, 3x3 ft, 4x3 ft', '[]', 1, 0],
        ['Red Granite Chokhat', 'Beautiful red granite chokhat with mirror polish. Adds royal look to your entrance.', 'Granite Chokhat', '7x3 ft, 7x4 ft', '[]', 0, 1],
        ['Jodhpuriya Designer Chokhat', 'Designer Jodhpuriya chokhat with floral pattern carving. Premium sandstone quality.', 'Jodhpuriya Chokhat', '7x3 ft, 7x4 ft, 8x4 ft', '[]', 0, 0],
        ['Tan Brown Granite', 'Natural Tan Brown granite for flooring and elevation. Weather resistant and long lasting.', 'Granite Stone', '2x2 ft, 3x2 ft, 4x2 ft', '[]', 0, 1],
    ];

    $stmt = $db->prepare("INSERT INTO products (name, description, category, sizes, images, is_featured, is_top_selling) VALUES (:name, :desc, :cat, :sizes, :images, :featured, :top)");
    foreach ($products as $p) {
        $stmt->bindValue(':name', $p[0]);
        $stmt->bindValue(':desc', $p[1]);
        $stmt->bindValue(':cat', $p[2]);
        $stmt->bindValue(':sizes', $p[3]);
        $stmt->bindValue(':images', $p[4]);
        $stmt->bindValue(':featured', $p[5]);
        $stmt->bindValue(':top', $p[6]);
        $stmt->execute();
        $stmt->reset();
    }

    // Sample reviews
    $reviews = [
        ['Rajesh Kumar', 5, 'Excellent quality granite chokhat! JM Marble delivered on time and the installation was perfect. Highly recommended for anyone looking for premium stone work.'],
        ['Priya Sharma', 5, 'Beautiful marble flooring done by JM Marble team. Very professional work and reasonable prices. Will definitely recommend to friends and family.'],
        ['Amit Verma', 4, 'Good quality Jodhpuriya chokhat. The carving work is very detailed and beautiful. Happy with the purchase.'],
        ['Sunita Devi', 5, 'JM Marble provided excellent service for our complete home granite work. From chokhat to flooring, everything was top quality.'],
    ];

    $stmt = $db->prepare("INSERT INTO reviews (customer_name, rating, review_text) VALUES (:name, :rating, :text)");
    foreach ($reviews as $r) {
        $stmt->bindValue(':name', $r[0]);
        $stmt->bindValue(':rating', $r[1]);
        $stmt->bindValue(':text', $r[2]);
        $stmt->execute();
        $stmt->reset();
    }

    // Sample projects
    $projects = [
        ['Granite Chokhat Installation - Delhi', 'Complete granite chokhat installation for a residential project in South Delhi. 12 doors with premium Rajasthani granite.', 'Granite Chokhat', '[]'],
        ['Marble Flooring - Gurugram Villa', 'Italian marble flooring for a luxury villa in Gurugram. 2500 sq ft area covered with premium marble.', 'Marble', '[]'],
        ['Jodhpuriya Chokhat - Noida', 'Traditional Jodhpuriya chokhat installation for a farmhouse in Noida. 8 designer chokhats with floral patterns.', 'Jodhpuriya Chokhat', '[]'],
        ['Granite Elevation - Faridabad', 'Complete granite stone elevation work for a commercial building in Faridabad. Modern design with premium granite.', 'Granite Stone', '[]'],
    ];

    $stmt = $db->prepare("INSERT INTO projects (title, description, category, images) VALUES (:title, :desc, :cat, :images)");
    foreach ($projects as $p) {
        $stmt->bindValue(':title', $p[0]);
        $stmt->bindValue(':desc', $p[1]);
        $stmt->bindValue(':cat', $p[2]);
        $stmt->bindValue(':images', $p[3]);
        $stmt->execute();
        $stmt->reset();
    }
}

// Auto-initialize database
initDatabase();
