<?php
/**
 * Leads API endpoint for admin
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

        // Get lead
        $stmt = $db->prepare("SELECT * FROM leads WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $lead = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        if (!$lead) {
            echo json_encode(['success' => false, 'message' => 'Lead not found']);
            exit;
        }

        // Get notes
        $notes = [];
        $stmt = $db->prepare("SELECT * FROM lead_notes WHERE lead_id = :id ORDER BY created_at DESC");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $notes[] = $row;
        }

        // Get reminders
        $reminders = [];
        $stmt = $db->prepare("SELECT * FROM lead_reminders WHERE lead_id = :id ORDER BY reminder_date ASC");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $reminders[] = $row;
        }

        $db->close();
        echo json_encode(['success' => true, 'lead' => $lead, 'notes' => $notes, 'reminders' => $reminders]);
        exit;
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
    } else {
        $input = $_POST;
    }

    $action = isset($input['action']) ? $input['action'] : '';

    switch ($action) {
        case 'update_status':
            $leadId = intval($input['lead_id']);
            $status = $input['status'];

            $validStatuses = getLeadStatuses();
            if (!in_array($status, $validStatuses)) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }

            $stmt = $db->prepare("UPDATE leads SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':id', $leadId, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Status updated']);
            break;

        case 'add_note':
            $leadId = intval($input['lead_id']);
            $note = trim($input['note']);

            if (empty($note)) {
                echo json_encode(['success' => false, 'message' => 'Note cannot be empty']);
                exit;
            }

            $stmt = $db->prepare("INSERT INTO lead_notes (lead_id, note) VALUES (:lead_id, :note)");
            $stmt->bindValue(':lead_id', $leadId, SQLITE3_INTEGER);
            $stmt->bindValue(':note', sanitizeInput($note));
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Note added']);
            break;

        case 'add_reminder':
            $leadId = intval($input['lead_id']);
            $reminderDate = $input['reminder_date'];
            $reminderText = trim($input['reminder_text'] ?? '');

            if (empty($reminderDate)) {
                echo json_encode(['success' => false, 'message' => 'Reminder date is required']);
                exit;
            }

            $stmt = $db->prepare("INSERT INTO lead_reminders (lead_id, reminder_date, reminder_text) VALUES (:lead_id, :date, :text)");
            $stmt->bindValue(':lead_id', $leadId, SQLITE3_INTEGER);
            $stmt->bindValue(':date', $reminderDate);
            $stmt->bindValue(':text', sanitizeInput($reminderText));
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Reminder set']);
            break;

        case 'toggle_reminder':
            $reminderId = intval($input['reminder_id']);
            $isCompleted = intval($input['is_completed']);

            $stmt = $db->prepare("UPDATE lead_reminders SET is_completed = :completed WHERE id = :id");
            $stmt->bindValue(':completed', $isCompleted, SQLITE3_INTEGER);
            $stmt->bindValue(':id', $reminderId, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Reminder updated']);
            break;

        case 'delete':
            $leadId = intval($input['lead_id']);

            $db->exec("DELETE FROM lead_notes WHERE lead_id = $leadId");
            $db->exec("DELETE FROM lead_reminders WHERE lead_id = $leadId");

            $stmt = $db->prepare("DELETE FROM leads WHERE id = :id");
            $stmt->bindValue(':id', $leadId, SQLITE3_INTEGER);
            $stmt->execute();

            $db->close();
            echo json_encode(['success' => true, 'message' => 'Lead deleted']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method']);
