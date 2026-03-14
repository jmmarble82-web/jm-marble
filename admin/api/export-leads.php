<?php
/**
 * Export Leads to CSV/Excel format
 */
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = getDB();

// Apply filters if present
$query = "SELECT * FROM leads WHERE 1=1";
$params = [];

if (!empty($_GET['status'])) {
    $query .= " AND status = :status";
    $params[':status'] = $_GET['status'];
}
if (!empty($_GET['city'])) {
    $query .= " AND city = :city";
    $params[':city'] = $_GET['city'];
}

$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$result = $stmt->execute();

$leads = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $leads[] = $row;
}

$db->close();

// Generate CSV
$filename = 'jm_marble_leads_' . date('Y-m-d_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');

$output = fopen('php://output', 'w');

// UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header row
fputcsv($output, [
    'Lead ID',
    'Customer Name',
    'Phone Number',
    'City',
    'Requirement',
    'Message',
    'Lead Source',
    'Status',
    'Created Date',
    'Last Updated'
]);

// Data rows
foreach ($leads as $lead) {
    fputcsv($output, [
        $lead['id'],
        $lead['customer_name'],
        $lead['phone'],
        $lead['city'],
        $lead['requirement'],
        $lead['message'],
        $lead['lead_source'],
        $lead['status'],
        $lead['created_at'],
        $lead['updated_at']
    ]);
}

fclose($output);
exit;
