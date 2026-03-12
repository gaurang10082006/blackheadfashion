<?php
// Fetch current payment settings
$stmt = $pdo->query("SELECT * FROM payment_settings LIMIT 1");
$settings = $stmt->fetch();

// If no settings exist, create a default row
if (!$settings) {
    $pdo->query("INSERT INTO payment_settings (upi_id, account_holder) VALUES ('shop@upi', 'BLACKHEAD STORE')");
    $settings = $pdo->query("SELECT * FROM payment_settings LIMIT 1")->fetch();
}
?>

<div class="admin-card">
    <h2 style="margin-bottom: var(--spacing-xl); border-bottom: 3px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">Payment Gateway Settings</h2>
    
    <p style="color: var(--light-text); margin-bottom: 30px;">Manage the UPI and Bank details where you want to receive payments from customers. These details will be shown on the checkout payment page.</p>

    <form action="payment_settings_handler.php" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
            <!-- UPI Settings -->
            <div>
                <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-mobile-screen-button" style="margin-right: 10px;"></i> Master UPI Details</h3>
                <div class="form-group">
                    <label>UPI ID (VPA)</label>
                    <input type="text" name="upi_id" class="form-control" value="<?php echo htmlspecialchars($settings['upi_id'] ?? ''); ?>" placeholder="example@oksbi" required>
                    <small style="font-size: 11px; color: var(--light-text);">The fallback ID used for generic UPI redirection.</small>
                </div>
                <div class="form-group" style="margin-top: 20px;">
                    <label>Custom QR Code Image (Optional)</label>
                    <?php if(!empty($settings['qr_code'])): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../<?php echo htmlspecialchars($settings['qr_code']); ?>" alt="Current QR Code" style="max-width: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                            <small style="display: block; color: var(--primary-color);">Current QR Code</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="custom_qr" class="form-control" accept="image/jpeg, image/png, image/webp">
                    <small style="font-size: 11px; color: var(--light-text);">Upload a static QR code instead of generating one dynamically.</small>
                </div>
                <div class="form-group" style="margin-top: 20px;">
                    <label>Merchant / Account Name</label>
                    <input type="text" name="account_holder" class="form-control" value="<?php echo htmlspecialchars($settings['account_holder'] ?? ''); ?>" placeholder="Business Name">
                </div>
            </div>

            <!-- Bank Transfer Details (Optional for reference) -->
            <div>
                <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-building-columns" style="margin-right: 10px;"></i> Bank Details</h3>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="<?php echo htmlspecialchars($settings['bank_name'] ?? ''); ?>" placeholder="State Bank of India">
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" name="account_number" class="form-control" value="<?php echo htmlspecialchars($settings['account_number'] ?? ''); ?>" placeholder="XXXXXXXXXXXX">
                </div>
                <div class="form-group">
                    <label>IFSC Code</label>
                    <input type="text" name="ifsc_code" class="form-control" value="<?php echo htmlspecialchars($settings['ifsc_code'] ?? ''); ?>" placeholder="SBIN000XXXX">
                </div>
            </div>
        </div>

        <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><i class="fa-solid fa-plug" style="margin-right: 10px;"></i> Gateway Integrations</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px;">
            <!-- Google Pay -->
            <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0;"><i class="fa-brands fa-google-pay" style="font-size: 24px; vertical-align: middle;"></i> Google Pay</h4>
                    <label class="switch">
                        <input type="checkbox" name="gpay_active" value="1" <?php echo ($settings['gpay_active'] ?? 0) ? 'checked' : ''; ?>>
                        <span class="slider round"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="gpay_api_key" class="form-control" value="<?php echo htmlspecialchars($settings['gpay_api_key'] ?? ''); ?>" placeholder="AIzaSyB...">
                </div>
                <div class="form-group">
                    <label>Merchant ID</label>
                    <input type="text" name="gpay_merchant_id" class="form-control" value="<?php echo htmlspecialchars($settings['gpay_merchant_id'] ?? ''); ?>" placeholder="BCR2DN...">
                </div>
            </div>

            <!-- Paytm -->
            <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #002e6e; font-weight: 800;">Paytm</h4>
                    <label class="switch">
                        <input type="checkbox" name="paytm_active" value="1" <?php echo ($settings['paytm_active'] ?? 0) ? 'checked' : ''; ?>>
                        <span class="slider round"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label>Merchant ID (MID)</label>
                    <input type="text" name="paytm_merchant_id" class="form-control" value="<?php echo htmlspecialchars($settings['paytm_merchant_id'] ?? ''); ?>" placeholder="DIY1234567890">
                </div>
                <div class="form-group">
                    <label>Merchant Key</label>
                    <input type="text" name="paytm_merchant_key" class="form-control" value="<?php echo htmlspecialchars($settings['paytm_merchant_key'] ?? ''); ?>" placeholder="bKMfNxBf...">
                </div>
            </div>

            <!-- PhonePe -->
            <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #5f259f; font-weight: 800;">PhonePe</h4>
                    <label class="switch">
                        <input type="checkbox" name="phonepe_active" value="1" <?php echo ($settings['phonepe_active'] ?? 0) ? 'checked' : ''; ?>>
                        <span class="slider round"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label>Merchant ID</label>
                    <input type="text" name="phonepe_merchant_id" class="form-control" value="<?php echo htmlspecialchars($settings['phonepe_merchant_id'] ?? ''); ?>" placeholder="M2306160...">
                </div>
                <div class="form-group">
                    <label>Salt Key</label>
                    <input type="text" name="phonepe_salt_key" class="form-control" value="<?php echo htmlspecialchars($settings['phonepe_salt_key'] ?? ''); ?>" placeholder="099eb0cd-02cf...">
                </div>
                <div class="form-group">
                    <label>Salt Index</label>
                    <input type="text" name="phonepe_salt_index" class="form-control" value="<?php echo htmlspecialchars($settings['phonepe_salt_index'] ?? ''); ?>" placeholder="1">
                </div>
            </div>

            <!-- Stripe (Credit / Debit Cards) -->
            <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0; color: #635bff; font-weight: 800;"><i class="fa-brands fa-stripe" style="font-size: 24px; vertical-align: middle; margin-right: 5px;"></i> Cards</h4>
                    <label class="switch">
                        <input type="checkbox" name="stripe_active" value="1" <?php echo ($settings['stripe_active'] ?? 0) ? 'checked' : ''; ?>>
                        <span class="slider round"></span>
                    </label>
                </div>
                <div class="form-group">
                    <label>Publishable Key</label>
                    <input type="text" name="stripe_public_key" class="form-control" value="<?php echo htmlspecialchars($settings['stripe_public_key'] ?? ''); ?>" placeholder="pk_test_...">
                </div>
                <div class="form-group">
                    <label>Secret Key</label>
                    <input type="text" name="stripe_secret_key" class="form-control" value="<?php echo htmlspecialchars($settings['stripe_secret_key'] ?? ''); ?>" placeholder="sk_test_...">
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-top: 30px;">
            <label>Payment Instructions (Shown to customers for Manual Bank Transfer / Offline)</label>
            <textarea name="payment_instructions" class="form-control" rows="4" placeholder="Enter any extra notes for the customer..."><?php echo htmlspecialchars($settings['payment_instructions'] ?? ''); ?></textarea>
        </div>

        <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 15px 40px;">SAVE PAYMENT SETTINGS</button>
        </div>
    </form>
</div>

<!-- Switch Styles -->
<style>
.switch { position: relative; display: inline-block; width: 44px; height: 24px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; }
.slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 4px; background-color: white; transition: .4s; }
input:checked + .slider { background-color: var(--primary-color); }
input:focus + .slider { box-shadow: 0 0 1px var(--primary-color); }
input:checked + .slider:before { transform: translateX(20px); }
.slider.round { border-radius: 24px; }
.slider.round:before { border-radius: 50%; }
</style>

<!-- Recent Payments Section -->
<div class="admin-card" style="margin-top: 30px;">
    <h3 style="margin-bottom: 20px; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">Recent Transactions</h3>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Txn ID</th>
                    <th>Order #</th>
                    <th>Method</th>
                    <th>Gateway</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("
                    SELECT p.*, o.order_number 
                    FROM payments p 
                    LEFT JOIN orders o ON p.order_id = o.id 
                    ORDER BY p.created_at DESC 
                    LIMIT 10
                ");
                $recent_payments = $stmt->fetchAll();
                
                if (count($recent_payments) > 0) {
                    foreach ($recent_payments as $payment) {
                        $method_label = strtoupper(str_replace('_', ' ', $payment['payment_method']));
                        
                        $status_class = '';
                        switch($payment['status']) {
                            case 'success': $status_class = 'status-confirmed'; break;
                            case 'pending': $status_class = 'status-pending'; break;
                            case 'failed': $status_class = 'status-cancelled'; break;
                            case 'refunded': $status_class = 'status-returned'; break;
                        }
                        
                        echo "<tr>";
                        echo "<td><strong>{$payment['transaction_id']}</strong></td>";
                        echo "<td>#{$payment['order_number']}</td>";
                        echo "<td>{$method_label}</td>";
                        echo "<td>{$payment['gateway']}</td>";
                        echo "<td>" . formatPrice($payment['amount']) . "</td>";
                        echo "<td><span class='status-badge {$status_class}'>" . ucfirst($payment['status']) . "</span></td>";
                        echo "<td>" . date('M j, g:i A', strtotime($payment['created_at'])) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>No transactions recorded yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
