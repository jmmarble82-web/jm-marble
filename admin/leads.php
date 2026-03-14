<?php
/**
 * Admin - Lead Management Page
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = getDB();

// Filters
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';
$filterCity = isset($_GET['city']) ? $_GET['city'] : '';
$filterRequirement = isset($_GET['requirement']) ? $_GET['requirement'] : '';
$filterDate = isset($_GET['date']) ? $_GET['date'] : '';

// Build query
$query = "SELECT * FROM leads WHERE 1=1";
$params = [];

if ($filterStatus) {
    $query .= " AND status = :status";
    $params[':status'] = $filterStatus;
}
if ($filterCity) {
    $query .= " AND city = :city";
    $params[':city'] = $filterCity;
}
if ($filterRequirement) {
    $query .= " AND requirement = :requirement";
    $params[':requirement'] = $filterRequirement;
}
if ($filterDate) {
    $query .= " AND date(created_at) = :date";
    $params[':date'] = $filterDate;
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

// Get unique cities for filter
$cities = [];
$cityResult = $db->query("SELECT DISTINCT city FROM leads WHERE city IS NOT NULL AND city != '' ORDER BY city");
while ($row = $cityResult->fetchArray(SQLITE3_ASSOC)) {
    $cities[] = $row['city'];
}

$db->close();

$adminPage = 'leads';
require_once __DIR__ . '/includes/admin-header.php';
?>

<!-- Lead Management -->
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <h2>All Leads (<?php echo count($leads); ?>)</h2>
        <div class="admin-table-actions">
            <input type="text" class="table-search" placeholder="Search leads...">

            <select class="table-filter" data-filter-key="status" onchange="this.form && this.form.submit()">
                <option value="">All Status</option>
                <?php foreach (getLeadStatuses() as $status): ?>
                    <option value="<?php echo $status; ?>" <?php echo $filterStatus === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
                <?php endforeach; ?>
            </select>

            <select class="table-filter" data-filter-key="city">
                <option value="">All Cities</option>
                <?php foreach ($cities as $city): ?>
                    <option value="<?php echo htmlspecialchars($city); ?>" <?php echo $filterCity === $city ? 'selected' : ''; ?>><?php echo htmlspecialchars($city); ?></option>
                <?php endforeach; ?>
            </select>

            <select class="table-filter" data-filter-key="requirement">
                <option value="">All Requirements</option>
                <?php foreach (getRequirementOptions() as $req): ?>
                    <option value="<?php echo $req; ?>" <?php echo $filterRequirement === $req ? 'selected' : ''; ?>><?php echo $req; ?></option>
                <?php endforeach; ?>
            </select>

            <input type="date" class="table-filter" data-filter-key="date" value="<?php echo htmlspecialchars($filterDate); ?>">

            <button class="btn btn-sm btn-gold" onclick="exportLeads()"><i class="fas fa-file-excel"></i> Export Excel</button>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Requirement</th>
                    <th>Source</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($leads)): ?>
                    <tr><td colspan="9" style="text-align: center; padding: 40px; color: var(--gray);">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                        No leads found
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($leads as $lead):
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
                    <tr id="lead-row-<?php echo $lead['id']; ?>">
                        <td>#<?php echo $lead['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($lead['customer_name']); ?></strong></td>
                        <td><a href="tel:<?php echo $lead['phone']; ?>"><?php echo htmlspecialchars($lead['phone']); ?></a></td>
                        <td><?php echo htmlspecialchars($lead['city'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($lead['requirement'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($lead['lead_source']); ?></td>
                        <td><?php echo formatDate($lead['created_at']); ?></td>
                        <td>
                            <select class="lead-status-select" data-lead-id="<?php echo $lead['id']; ?>" style="padding:5px 8px;border:1px solid var(--light-gray);border-radius:5px;font-size:0.8rem;font-family:var(--font-primary);">
                                <?php foreach (getLeadStatuses() as $status): ?>
                                    <option value="<?php echo $status; ?>" <?php echo $lead['status'] === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn action-btn-view" onclick="viewLead(<?php echo $lead['id']; ?>)" title="View Details"><i class="fas fa-eye"></i></button>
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
