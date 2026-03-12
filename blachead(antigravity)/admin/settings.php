<div class="admin-card">
    <h3 style="font-weight: 900; text-transform: uppercase; margin-bottom: var(--spacing-xl); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">General Settings</h3>

    <form action="settings_handler.php" method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <h4 class="mb-3">Store Information</h4>
                <div class="form-group">
                    <label>Store Name</label>
                    <input type="text" name="store_name" class="form-control" value="BLACKHEAD">
                </div>
                <div class="form-group">
                    <label>Support Email</label>
                    <input type="email" name="support_email" class="form-control" value="support@blackhead.com">
                </div>
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control" value="+91 9876543210">
                </div>
            </div>

            <div>
                <h4 class="mb-3">Social Links</h4>
                <div class="form-group">
                    <label>Instagram URL</label>
                    <input type="text" name="instagram" class="form-control" placeholder="https://instagram.com/blackhead">
                </div>
                <div class="form-group">
                    <label>Facebook URL</label>
                    <input type="text" name="facebook" class="form-control" placeholder="https://facebook.com/blackhead">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 30px;">Save All Settings</button>
    </form>
</div>
