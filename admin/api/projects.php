<?php
/**
 * Projects API endpoint for admin
 */
require_once __DIR__ . '/../../includes/auth.php';
requireLoginAPI();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

header('Content-Type: application/json');

$db = getDB();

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
            $title = trim($input['title'] ?? '');
            $description = trim($input['description'] ?? '');
            $category = trim($input['category'] ?? '');

            if (empty($title)) {
                echo json_encode(['success' => false, 'message' => 'Title is required']);
                exit;
            }

            // Handle image uploads
            $uploadedImages = [];
            if (isset($_FILES['project_images'])) {
                $files = $_FILES['project_images'];
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];
                        $result = uploadImage($file, 'uploads/projects/');
                        if (isset($result['success'])) {
                            $uploadedImages[] = '/' . $result['path'];
                        }
                    }
                }
            }

            $stmt = $db->prepare("INSERT INTO projects (title, description, category, images) VALUES (:title, :desc, :cat, :images)");
            $stmt->bindValue(':title', sanitizeInput($title));
            $stmt->bindValue(':desc', sanitizeInput($description));
            $stmt->bindValue(':cat', sanitizeInput($category));
            $stmt->bindValue(':images', json_encode($uploadedImages));
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Project added successfully']);
            break;

        case 'delete':
            $projectId = intval($input['project_id']);

            $stmt = $db->prepare("DELETE FROM projects WHERE id = :id");
            $stmt->bindValue(':id', $projectId, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Project deleted']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method']);
