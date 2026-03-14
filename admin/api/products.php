<?php
/**
 * Products API endpoint for admin
 */
require_once __DIR__ . '/../../includes/auth.php';
requireLoginAPI();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

header('Content-Type: application/json');

$db = getDB();

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    if ($action === 'get' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $product = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        $db->close();
        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        exit;
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = isset($input['action']) ? $input['action'] : '';
    } else {
        $input = $_POST;
        $action = isset($_POST['action']) ? $_POST['action'] : '';
    }

    switch ($action) {
        case 'create':
        case 'update':
            $name = trim($input['name'] ?? '');
            $description = trim($input['description'] ?? '');
            $category = trim($input['category'] ?? '');
            $sizes = trim($input['sizes'] ?? '');
            $isFeatured = isset($input['is_featured']) ? 1 : 0;
            $isTopSelling = isset($input['is_top_selling']) ? 1 : 0;

            if (empty($name) || empty($category)) {
                echo json_encode(['success' => false, 'message' => 'Name and category are required']);
                exit;
            }

            // Handle image uploads
            $uploadedImages = [];
            if (isset($_FILES['product_images'])) {
                $files = $_FILES['product_images'];
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];
                        $result = uploadImage($file, 'uploads/products/');
                        if (isset($result['success'])) {
                            $uploadedImages[] = '/' . $result['path'];
                        }
                    }
                }
            }

            if ($action === 'update' && !empty($input['id'])) {
                $productId = intval($input['id']);

                // Get existing images
                $stmt = $db->prepare("SELECT images FROM products WHERE id = :id");
                $stmt->bindValue(':id', $productId, SQLITE3_INTEGER);
                $existing = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
                $existingImages = $existing ? json_decode($existing['images'], true) : [];

                if (!empty($uploadedImages)) {
                    $allImages = array_merge($existingImages ?: [], $uploadedImages);
                } else {
                    $allImages = $existingImages ?: [];
                }

                $stmt = $db->prepare("UPDATE products SET name = :name, description = :desc, category = :cat, sizes = :sizes, images = :images, is_featured = :featured, is_top_selling = :top, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
                $stmt->bindValue(':id', $productId, SQLITE3_INTEGER);
            } else {
                $allImages = $uploadedImages;
                $stmt = $db->prepare("INSERT INTO products (name, description, category, sizes, images, is_featured, is_top_selling) VALUES (:name, :desc, :cat, :sizes, :images, :featured, :top)");
            }

            $stmt->bindValue(':name', sanitizeInput($name));
            $stmt->bindValue(':desc', sanitizeInput($description));
            $stmt->bindValue(':cat', sanitizeInput($category));
            $stmt->bindValue(':sizes', sanitizeInput($sizes));
            $stmt->bindValue(':images', json_encode($allImages));
            $stmt->bindValue(':featured', $isFeatured, SQLITE3_INTEGER);
            $stmt->bindValue(':top', $isTopSelling, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Product saved successfully']);
            break;

        case 'delete':
            $productId = intval($input['product_id']);

            $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
            $stmt->bindValue(':id', $productId, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Product deleted']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method']);
