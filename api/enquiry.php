<?php
/**
 * Enquiry API endpoint
 * Handles new lead/enquiry submissions from frontend forms
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Rate limiting (simple session-based)
session_start();
$now = time();
if (isset($_SESSION['last_enquiry']) && ($now - $_SESSION['last_enquiry']) < 30) {
    echo json_encode(['success' => false, 'message' => 'Please wait 30 seconds before submitting another enquiry.']);
    exit;
}

// Get and validate input
$customerName = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$city = isset($_POST['city']) ? trim($_POST['city']) : '';
$requirement = isset($_POST['requirement']) ? trim($_POST['requirement']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$leadSource = isset($_POST['lead_source']) ? trim($_POST['lead_source']) : 'Website';

// Validation
$errors = [];

if (empty($customerName) || strlen($customerName) < 2) {
    $errors[] = 'Please enter a valid name.';
}

if (empty($phone) || !validatePhone($phone)) {
    $errors[] = 'Please enter a valid phone number (minimum 10 digits).';
}

// Simple spam check: honeypot field
if (!empty($_POST['website_url'])) {
    // Bot detected
    echo json_encode(['success' => true, 'message' => 'Thank you for your enquiry!']);
    exit;
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Sanitize inputs
$customerName = sanitizeInput($customerName);
$phone = sanitizeInput($phone);
$city = sanitizeInput($city);
$requirement = sanitizeInput($requirement);
$message = sanitizeInput($message);
$leadSource = sanitizeInput($leadSource);

// Handle image upload
$imagePath = '';
if (isset($_FILES['enquiry_image']) && $_FILES['enquiry_image']['error'] === UPLOAD_ERR_OK) {
    $uploadResult = uploadImage($_FILES['enquiry_image'], 'uploads/enquiry/');
    if (isset($uploadResult['success'])) {
        $imagePath = $uploadResult['path'];
    }
}

// Validate lead source
$validSources = getLeadSources();
if (!in_array($leadSource, $validSources)) {
    $leadSource = 'Website';
}

// Save to database
$db = getDB();

$stmt = $db->prepare("INSERT INTO leads (customer_name, phone, city, requirement, message, image_path, lead_source, status) VALUES (:name, :phone, :city, :requirement, :message, :image, :source, 'New Lead')");

$stmt->bindValue(':name', $customerName);
$stmt->bindValue(':phone', $phone);
$stmt->bindValue(':city', $city);
$stmt->bindValue(':requirement', $requirement);
$stmt->bindValue(':message', $message);
$stmt->bindValue(':image', $imagePath);
$stmt->bindValue(':source', $leadSource);

$result = $stmt->execute();

if ($result) {
    $_SESSION['last_enquiry'] = $now;

    // Generate WhatsApp link for follow-up
    $whatsappMessage = "Hi JM Marble, I just submitted an enquiry on your website.\n\nName: {$customerName}\nRequirement: {$requirement}\nCity: {$city}";
    $whatsappLink = getWhatsAppLink($whatsappMessage);

    $db->close();

    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your enquiry! Our team will contact you within 24 hours.',
        'whatsapp_link' => $whatsappLink
    ]);
} else {
    $db->close();
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again or contact us directly.']);
}
