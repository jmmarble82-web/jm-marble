<?php
/**
 * Admin - Quotation Generator Page
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = getDB();

// Get recent quotations
$quotations = [];
$result = $db->query("SELECT * FROM quotations ORDER BY created_at DESC LIMIT 20");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $quotations[] = $row;
}

$db->close();

$adminPage = 'quotations';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: start;">
    <!-- Quotation Form -->
    <div class="admin-table-wrapper">
        <div class="admin-table-header">
            <h2>Generate Quotation</h2>
        </div>
        <div style="padding: 25px;">
            <form id="quotationForm" class="admin-form quotation-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="quotCustomerName">Customer Name *</label>
                        <input type="text" id="quotCustomerName" name="customer_name" placeholder="Enter customer name" required>
                    </div>
                    <div class="form-group">
                        <label for="quotLeadId">Lead ID (Optional)</label>
                        <input type="number" id="quotLeadId" name="lead_id" placeholder="Enter lead ID">
                    </div>
                </div>

                <h4 style="margin: 20px 0 10px;">Items</h4>
                <div class="quotation-items">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Size</th>
                                <th>Qty</th>
                                <th>Price (&#8377;)</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="quotationItemsBody">
                            <tr>
                                <td>1</td>
                                <td><input type="text" name="items[1][name]" placeholder="Product name" required></td>
                                <td><input type="text" name="items[1][size]" placeholder="Size"></td>
                                <td><input type="number" name="items[1][qty]" value="1" min="1" onchange="calculateQuotationTotal()"></td>
                                <td><input type="number" name="items[1][price]" value="0" min="0" step="0.01" onchange="calculateQuotationTotal()"></td>
                                <td class="item-total">0.00</td>
                                <td><button type="button" class="action-btn action-btn-delete" onclick="removeQuotationRow(this)">&#10005;</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" id="addQuotationItem" class="btn btn-sm btn-outline" style="margin-top: 10px;"><i class="fas fa-plus"></i> Add Item</button>

                <div class="quotation-total">
                    <div class="quotation-total-row">
                        <label>Subtotal (&#8377;):</label>
                        <span id="quotationSubtotal">0.00</span>
                    </div>
                    <div class="quotation-total-row">
                        <label>Transport Charges (&#8377;):</label>
                        <input type="number" id="transportCharges" name="transport_charges" value="0" min="0" step="0.01" onchange="calculateQuotationTotal()">
                    </div>
                    <div class="quotation-total-row grand-total">
                        <label>Grand Total (&#8377;):</label>
                        <span id="quotationTotal">0.00</span>
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button type="button" class="btn btn-primary" onclick="generateQuotation()"><i class="fas fa-file-pdf"></i> Generate & Download PDF</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Recent Quotations -->
    <div class="admin-table-wrapper">
        <div class="admin-table-header">
            <h2>Recent Quotations</h2>
        </div>
        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total (&#8377;)</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quotations)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--gray);">No quotations generated yet</td></tr>
                    <?php else: ?>
                        <?php foreach ($quotations as $q): ?>
                        <tr>
                            <td>#<?php echo $q['id']; ?></td>
                            <td><?php echo htmlspecialchars($q['customer_name']); ?></td>
                            <td>&#8377; <?php echo number_format($q['total_amount'], 2); ?></td>
                            <td><?php echo formatDate($q['created_at']); ?></td>
                            <td>
                                <button class="action-btn action-btn-view" onclick="downloadQuotation(<?php echo $q['id']; ?>)" title="Download PDF"><i class="fas fa-download"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
