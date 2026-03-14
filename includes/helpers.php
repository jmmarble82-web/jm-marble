<?php
/**
 * Helper functions for JM Marble
 */

function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validatePhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($phone) >= 10;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generateCSRFToken() {
    if (!isset($_SESSION)) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (!isset($_SESSION)) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function formatDate($date) {
    return date('d M Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('d M Y h:i A', strtotime($datetime));
}

function getWhatsAppLink($message = '') {
    $phone = '919034795377';
    $encodedMsg = urlencode($message);
    return "https://wa.me/{$phone}?text={$encodedMsg}";
}

function uploadImage($file, $directory = 'uploads/products/') {
    $uploadDir = __DIR__ . '/../' . $directory;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['error' => 'Invalid file type. Only JPG, PNG, WebP, and GIF are allowed.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File too large. Maximum size is 5MB.'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_') . '.' . $extension;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'path' => $directory . $filename];
    }

    return ['error' => 'Failed to upload file.'];
}

function getLeadSources() {
    return ['Website', 'Facebook Ads', 'Google Ads', 'WhatsApp', 'Referral', 'Other'];
}

function getLeadStatuses() {
    return ['New Lead', 'Contacted', 'Quotation Sent', 'Negotiation', 'Order Confirmed', 'Lost'];
}

function getProductCategories() {
    return ['Granite Chokhat', 'Jodhpuriya Chokhat', 'Marble', 'Granite Stone'];
}

function getRequirementOptions() {
    return ['Granite Chokhat', 'Jodhpuriya Chokhat', 'Marble', 'Granite Stone', 'Custom Work'];
}

function getServiceAreas() {
    return ['Delhi', 'Gurugram', 'Noida', 'Faridabad'];
}
