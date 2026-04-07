<?php
/**
 * RideX - Invoice Download (PDF-like HTML)
 */
require_once __DIR__ . '/../config/db.php';

if (!isLoggedIn()) redirect('login.php');

$bookingId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT b.*, bk.name as bike_name, bk.category, bk.price as bike_price, u.name as user_name, u.email as user_email 
    FROM bookings b JOIN bikes bk ON b.bike_id = bk.id JOIN users u ON b.user_id = u.id 
    WHERE b.id = ? AND b.user_id = ?");
$stmt->execute([$bookingId, userId()]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash('danger', 'Booking not found.');
    redirect('dashboard/index.php');
}

// Generate HTML invoice
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="RideX_Invoice_' . $bookingId . '.html"');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $bookingId; ?> - RideX</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; padding: 40px; }
        .invoice { max-width: 800px; margin: 0 auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .invoice-header { background: linear-gradient(135deg, #6C63FF, #5A52D5); padding: 40px; color: #fff; }
        .invoice-header h1 { font-size: 2rem; margin-bottom: 8px; }
        .invoice-header p { opacity: 0.8; }
        .invoice-body { padding: 40px; }
        .invoice-row { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .invoice-section { margin-bottom: 30px; }
        .invoice-section h3 { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #94A3B8; margin-bottom: 8px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .invoice-table th { text-align: left; padding: 12px; background: #F8FAFC; font-size: 0.85rem; text-transform: uppercase; color: #64748B; }
        .invoice-table td { padding: 12px; border-bottom: 1px solid #E2E8F0; }
        .total-row { display: flex; justify-content: flex-end; gap: 20px; padding: 20px 0; border-top: 2px solid #6C63FF; }
        .total-label { font-size: 1.1rem; font-weight: 600; }
        .total-value { font-size: 1.5rem; font-weight: 800; color: #6C63FF; }
        .invoice-footer { text-align: center; padding: 20px; background: #F8FAFC; color: #94A3B8; font-size: 0.85rem; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 0.8rem; font-weight: 600; }
        .badge-paid { background: #D1FAE5; color: #059669; }
        .badge-pending { background: #FEF3C7; color: #D97706; }
        .badge-completed { background: #E0E7FF; color: #6C63FF; }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="invoice-header">
            <h1>&#128690; RideX</h1>
            <p>Booking Invoice</p>
        </div>
        <div class="invoice-body">
            <div class="invoice-row">
                <div class="invoice-section">
                    <h3>Billed To</h3>
                    <p><strong><?php echo htmlspecialchars($booking['customer_name']); ?></strong></p>
                    <p><?php echo htmlspecialchars($booking['customer_email']); ?></p>
                    <p><?php echo htmlspecialchars($booking['customer_phone']); ?></p>
                </div>
                <div class="invoice-section" style="text-align:right;">
                    <h3>Invoice Details</h3>
                    <p><strong>Invoice #RDX-<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></strong></p>
                    <p>Date: <?php echo date('M d, Y', strtotime($booking['created_at'])); ?></p>
                    <p>Status: <span class="badge badge-<?php echo $booking['payment_status']; ?>"><?php echo ucfirst($booking['payment_status']); ?></span></p>
                </div>
            </div>
            
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Dates</th>
                        <th>Days</th>
                        <th>Rate/Day</th>
                        <th style="text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($booking['bike_name']); ?></strong><br>
                            <small style="color:#94A3B8;"><?php echo ucfirst($booking['category']); ?> Bike Rental</small>
                        </td>
                        <td>
                            <?php echo date('M d', strtotime($booking['booking_date'])); ?> - 
                            <?php echo date('M d, Y', strtotime($booking['return_date'])); ?>
                        </td>
                        <td><?php echo $booking['total_days']; ?></td>
                        <td>$<?php echo number_format($booking['bike_price'], 2); ?></td>
                        <td style="text-align:right;font-weight:600;">$<?php echo number_format($booking['total_price'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="total-row">
                <span class="total-label">Total Amount:</span>
                <span class="total-value">$<?php echo number_format($booking['total_price'], 2); ?></span>
            </div>
            
            <div style="margin-top:20px;padding:16px;background:#F0FDF4;border-radius:8px;font-size:0.9rem;color:#059669;">
                &#10003; Thank you for riding with RideX!
            </div>
        </div>
        <div class="invoice-footer">
            <p>RideX - Premium Bike Rental | support@ridex.com | +91 98765 43210</p>
        </div>
    </div>
</body>
</html>
