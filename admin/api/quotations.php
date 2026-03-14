<?php
/**
 * Quotations API endpoint for admin
 */
require_once __DIR__ . '/../../includes/auth.php';
requireLoginAPI();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

header('Content-Type: application/json');

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'generate') {
        $customerName = trim($_POST['customer_name'] ?? '');
        $leadId = !empty($_POST['lead_id']) ? intval($_POST['lead_id']) : null;
        $transportCharges = floatval($_POST['transport_charges'] ?? 0);
        $items = $_POST['items'] ?? [];

        if (empty($customerName)) {
            echo json_encode(['success' => false, 'message' => 'Customer name is required']);
            exit;
        }

        if (empty($items)) {
            echo json_encode(['success' => false, 'message' => 'At least one item is required']);
            exit;
        }

        // Calculate totals
        $subtotal = 0;
        $cleanItems = [];
        foreach ($items as $item) {
            $qty = floatval($item['qty'] ?? 1);
            $price = floatval($item['price'] ?? 0);
            $itemTotal = $qty * $price;
            $subtotal += $itemTotal;

            $cleanItems[] = [
                'name' => sanitizeInput($item['name'] ?? ''),
                'size' => sanitizeInput($item['size'] ?? ''),
                'qty' => $qty,
                'price' => $price,
                'total' => $itemTotal
            ];
        }

        $totalAmount = $subtotal + $transportCharges;

        $stmt = $db->prepare("INSERT INTO quotations (lead_id, customer_name, items, transport_charges, total_amount) VALUES (:lead_id, :name, :items, :transport, :total)");
        $stmt->bindValue(':lead_id', $leadId, $leadId ? SQLITE3_INTEGER : SQLITE3_NULL);
        $stmt->bindValue(':name', sanitizeInput($customerName));
        $stmt->bindValue(':items', json_encode($cleanItems));
        $stmt->bindValue(':transport', $transportCharges);
        $stmt->bindValue(':total', $totalAmount);
        $stmt->execute();

        $quotationId = $db->lastInsertRowID();

        // If linked to a lead, update status
        if ($leadId) {
            $stmt = $db->prepare("UPDATE leads SET status = 'Quotation Sent', updated_at = CURRENT_TIMESTAMP WHERE id = :id");
            $stmt->bindValue(':id', $leadId, SQLITE3_INTEGER);
            $stmt->execute();
        }

        $db->close();
        echo json_encode(['success' => true, 'message' => 'Quotation generated', 'quotation_id' => $quotationId]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
