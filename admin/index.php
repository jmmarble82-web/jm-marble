<?php
/**
 * Admin Dashboard - Main Page
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = getDB();

// Dashboard stats
$totalLeads = $db->querySingle("SELECT COUNT(*) FROM leads");
$newLeads = $db->querySingle("SELECT COUNT(*) FROM leads WHERE status = 'New Lead'");
$confirmedOrders = $db->querySingle("SELECT COUNT(*) FROM leads WHERE status = 'Order Confirmed'");
$totalProducts = $db->querySingle("SELECT COUNT(*) FROM products");

// Pending reminders
$pendingReminders = [];
$result = $db->query("SELECT r.*, l.customer_name, l.phone FROM lead_reminders r JOIN leads l ON r.lead_id = l.id WHERE r.is_completed = 0 AND r.reminder_date <= date('now', '+3 days') ORDER BY r.reminder_date ASC LIMIT 10");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $pendingReminders[] = $row;
}

// Recent leads
$recentLeads = [];
$result = $db->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 10");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $recentLeads[] = $row;
}

$db->close();

$adminPage = 'dashboard';
require_once __DIR__ . '/includes/admin-header.php';
?>

<!-- Dashboard Cards -->
<div class="dashboard-cards">
    <div class="dash-card">
        <div class="dash-card-icon blue"><i class="fas fa-users"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $totalLeads; ?></h3>
            <p>Total Leads</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon green"><i class="fas fa-star"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $newLeads; ?></h3>
            <p>New Leads</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon orange"><i class="fas fa-check-circle"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $confirmedOrders; ?></h3>
            <p>Confirmed Orders</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon gold"><i class="fas fa-box"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $totalProducts; ?></h3>
            <p>Products</p>
        </div>
    </div>
</div>

<!-- Pending Reminders -->
<?php if (!empty($pendingReminders)): ?>
<div class="pending-reminders">
    <h3><i class="fas fa-bell" style="color: var(--warning);"></i> Pending Reminders <span class="count-badge"><?php echo count($pendingReminders); ?></span></h3>
    <?php foreach ($pendingReminders as $reminder): ?>
    <div class="reminder-item">
        <span class="reminder-date"><?php echo formatDate($reminder['reminder_date']); ?></span>
        <span class="reminder-text">
            <strong><?php echo htmlspecialchars($reminder['customer_name']); ?></strong>
            (<?php echo htmlspecialchars($reminder['phone']); ?>)
            <?php if ($reminder['reminder_text']): ?>
                - <?php echo htmlspecialchars($reminder['reminder_text']); ?>
            <?php endif; ?>
        </span>
        <a href="tel:<?php echo htmlspecialchars($reminder['phone']); ?>" class="btn btn-sm btn-primary" style="padding: 5px 12px;"><i class="fas fa-phone"></i></a>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Recent Leads Table -->
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <h2>Recent Leads</h2>
        <div class="admin-table-actions">
            <a href="/admin/leads.php" class="btn btn-sm btn-primary">View All Leads</a>
        </div>
    </div>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Requirement</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentLeads)): ?>
                    <tr><td colspan="9" style="text-align: center; padding: 30px;">No leads yet</td></tr>
                <?php else: ?>
                    <?php foreach ($recentLeads as $lead): ?>
                    <tr id="lead-row-<?php echo $lead['id']; ?>">
                        <td>#<?php echo $lead['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($lead['customer_name']); ?></strong></td>
                        <td><a href="tel:<?php echo $lead['phone']; ?>"><?php echo htmlspecialchars($lead['phone']); ?></a></td>
                        <td><?php echo htmlspecialchars($lead['city'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($lead['requirement'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($lead['lead_source']); ?></td>
                        <td>
                            <span id="lead-badge-<?php echo $lead['id']; ?>" class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $lead['status'])); ?>">
                                <?php
                                $statusMap = [
                                    'New Lead' => 'new',
                                    'Contacted' => 'contacted',
                                    'Quotation Sent' => 'quotation',
                                    'Negotiation' => 'negotiation',
                                    'Order Confirmed' => 'confirmed',
                                    'Lost' => 'lost'
                                ];
                                $statusClass = $statusMap[$lead['status']] ?? 'new';
                                ?>
                                <span class="status-badge status-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($lead['status']); ?></span>
                            </span>
                        </td>
                        <td><?php echo formatDate($lead['created_at']); ?></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn action-btn-view" onclick="viewLead(<?php echo $lead['id']; ?>)" title="View"><i class="fas fa-eye"></i></button>
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $lead['phone']); ?>" target="_blank" class="action-btn action-btn-note" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                <button class="action-btn action-btn-delete" onclick="deleteLead(<?php echo $lead['id']; ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Lead Detail Modal -->
<div id="leadDetailModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Lead Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Populated by JavaScript -->
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
