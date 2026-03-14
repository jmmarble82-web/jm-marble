<?php
/**
 * Quotation PDF Generator
 * Generates a professional quotation PDF using HTML-to-PDF approach
 */
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

if (!isset($_GET['id'])) {
    die('Quotation ID required');
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM quotations WHERE id = :id");
$stmt->bindValue(':id', intval($_GET['id']), SQLITE3_INTEGER);
$quotation = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
$db->close();

if (!$quotation) {
    die('Quotation not found');
}

$items = json_decode($quotation['items'], true);
$date = date('d M Y', strtotime($quotation['created_at']));

// Generate HTML quotation for download/print
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation #<?php echo $quotation['id']; ?> - JM Marble</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; background: #f5f5f5; }
        .quotation-page { max-width: 800px; margin: 20px auto; background: #fff; padding: 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }

        .header-section { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid #1a1a2e; }
        .company-info h1 { font-size: 28px; color: #1a1a2e; }
        .company-info h1 span { color: #d4a843; }
        .company-info p { font-size: 13px; color: #666; margin-top: 3px; }
        .quotation-info { text-align: right; }
        .quotation-info h2 { font-size: 24px; color: #e94560; text-transform: uppercase; }
        .quotation-info p { font-size: 13px; color: #666; margin-top: 5px; }

        .customer-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .customer-section h3 { font-size: 14px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .customer-section p { font-size: 16px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead { background: #1a1a2e; color: #fff; }
        th { padding: 12px 15px; text-align: left; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        tbody tr:hover { background: #fafafa; }
        .text-right { text-align: right; }

        .totals { display: flex; justify-content: flex-end; margin-top: 10px; }
        .totals table { width: 300px; }
        .totals td { padding: 8px 15px; font-size: 14px; }
        .totals .grand-total td { font-size: 18px; font-weight: 700; color: #1a1a2e; border-top: 2px solid #1a1a2e; }

        .footer-section { margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; }
        .footer-section p { font-size: 12px; color: #999; margin-bottom: 5px; }
        .footer-section .contact { font-size: 14px; color: #1a1a2e; font-weight: 500; }

        .terms { margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 8px; }
        .terms h4 { font-size: 13px; color: #666; margin-bottom: 8px; }
        .terms li { font-size: 12px; color: #888; margin-bottom: 4px; padding-left: 15px; list-style: disc inside; }

        .print-btn { display: block; margin: 20px auto; padding: 12px 30px; background: #e94560; color: #fff; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; font-family: inherit; }
        .print-btn:hover { background: #c73650; }

        @media print {
            body { background: #fff; }
            .quotation-page { box-shadow: none; margin: 0; padding: 20px; }
            .print-btn, .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="quotation-page">
        <div class="header-section">
            <div class="company-info">
                <h1>JM <span>Marble</span></h1>
                <p>Premium Stone Solutions</p>
                <p>Delhi NCR, India</p>
                <p>Phone: +91 90347 95377</p>
            </div>
            <div class="quotation-info">
                <h2>Quotation</h2>
                <p><strong>Quotation No:</strong> JMM-<?php echo str_pad($quotation['id'], 4, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Date:</strong> <?php echo $date; ?></p>
            </div>
        </div>

        <div class="customer-section">
            <h3>Quotation For</h3>
            <p><?php echo htmlspecialchars($quotation['customer_name']); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Size</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Price (&#8377;)</th>
                    <th class="text-right">Total (&#8377;)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subtotal = 0;
                foreach ($items as $i => $item):
                    $itemTotal = $item['qty'] * $item['price'];
                    $subtotal += $itemTotal;
                ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['size'] ?? '-'); ?></td>
                    <td class="text-right"><?php echo $item['qty']; ?></td>
                    <td class="text-right"><?php echo number_format($item['price'], 2); ?></td>
                    <td class="text-right"><?php echo number_format($itemTotal, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">
            <table>
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">&#8377; <?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td>Transport Charges:</td>
                    <td class="text-right">&#8377; <?php echo number_format($quotation['transport_charges'], 2); ?></td>
                </tr>
                <tr class="grand-total">
                    <td>Grand Total:</td>
                    <td class="text-right">&#8377; <?php echo number_format($quotation['total_amount'], 2); ?></td>
                </tr>
            </table>
        </div>

        <div class="terms">
            <h4>Terms & Conditions:</h4>
            <ul>
                <li>Prices are valid for 7 days from the date of quotation</li>
                <li>50% advance payment required to confirm the order</li>
                <li>Delivery within 5-10 working days after order confirmation</li>
                <li>Installation charges are separate (if applicable)</li>
                <li>GST applicable as per government norms</li>
            </ul>
        </div>

        <div class="footer-section">
            <p class="contact">JM Marble | +91 90347 95377 | WhatsApp: +91 90347 95377</p>
            <p>Thank you for your interest. We look forward to working with you!</p>
        </div>
    </div>

    <button class="print-btn no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Print / Save as PDF
    </button>
    <p class="no-print" style="text-align:center;font-size:12px;color:#999;margin-top:10px;">Use "Save as PDF" option in the print dialog to download as PDF</p>
</body>
</html>
