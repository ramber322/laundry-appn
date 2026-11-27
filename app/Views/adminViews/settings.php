<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="<?= base_url('css/admin_global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/settings.css') ?>">
</head>
<body>

<!-- Mobile hamburger + overlay -->
<button type="button" class="hamburger" id="hamburgerBtn" aria-label="Toggle menu">
    <span></span>
    <span></span>
    <span></span>
</button>


<div class="admin-layout">
   <aside class="sidebar">
    <?= $this->include('partials/admin_sidebar') ?>
  </aside>

    <div class="main-content">
        <header class="topbar">
            <h2 style="font-size: 1.25rem; color: var(--text);">Settings</h2>
            <button type="button" class="btn-save" id="saveBtn" onclick="saveSettings(this)">
                <img src="<?= base_url('images/save-alt.svg') ?>" alt="" style="width: 14px; height: 14px;">
                <span id="saveBtnText">Save Changes</span>
            </button>
        </header>

        <div class="content-area">
            
            <form id="settingsForm" action="<?= base_url('admin/settings/save') ?>" method="POST">
                <?= csrf_field() ?>
                
                <div class="settings-layout">
                    <!-- LEFT NAV -->
                    <aside class="settings-nav">
                        <div class="settings-nav-title">Settings</div>
                        <a href="#shop" class="settings-nav-link active" onclick="scrollToSection('shop', this)"><img src="<?= base_url('images/shop-store.svg') ?>" alt="" style="width: 15px; height: 15px;"> Shop Information</a>
                        <a href="#pricing" class="settings-nav-link" onclick="scrollToSection('pricing', this)"><img src="<?= base_url('images/dollar-currency.svg') ?>" alt="" style="width: 15px; height: 15px;"> Service Pricing</a>
                        <a href="#sms" class="settings-nav-link" onclick="scrollToSection('sms', this)"><img src="<?= base_url('images/sms-icon.svg') ?>" alt="" style="width: 14px; height: 14px;"> SMS Templates</a>
                    </aside>

                    <!-- RIGHT CONTENT -->
                    <div class="settings-content">
                        
                        <!-- SHOP INFO -->
                        <div class="settings-card" id="shop">
                            <div class="card-header">
                                <div>
                                    <div class="card-title"><img src="<?= base_url('images/shop-store.svg') ?>" alt="" style="width: 18px; height: 18px; vertical-align: middle; margin-bottom: 4px; margin-right: 6px;"> Shop Information</div>
                                    <div class="card-subtitle">Basic details about your laundry business</div>
                                </div>
                            </div>
                            <div class="settings-form">
                                <div class="form-group">
                                    <label>Shop Name</label>
                                    <input type="text" name="shop_name" class="form-control" value="<?= esc($settings['shop_name'] ?? '') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Shop Address</label>
                                    <input type="text" name="shop_address" class="form-control" value="<?= esc($settings['shop_address'] ?? '') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Contact Number</label>
                                    <input type="text" name="shop_phone" class="form-control" value="<?= esc($settings['shop_phone'] ?? '') ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- PRICING -->
                        <div class="settings-card" id="pricing">
                            <div class="card-header">
                                <div>
                                  <div class="card-title">
                                      <img src="<?= base_url('images/dollar-currency.svg') ?>" alt="" style="width: 18px; height: 18px; vertical-align: middle; margin-bottom: 4px; margin-right: 6px;">
                                      Service Pricing
                                  </div>
                                  <div class="card-subtitle">Price per kg for each service type</div>
                                </div>
                            </div>
                            <div class="settings-form">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Wash & Fold (per kg)</label>
                                        <div class="input-with-prefix">
                                            <span class="input-prefix">₱</span>
                                            <input type="number" name="rate_wash_fold" class="form-control" value="<?= esc($settings['rate_wash_fold'] ?? '50') ?>" step="1" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Wash & Dry (per kg)</label>
                                        <div class="input-with-prefix">
                                            <span class="input-prefix">₱</span>
                                            <input type="number" name="rate_wash_dry" class="form-control" value="<?= esc($settings['rate_wash_dry'] ?? '50') ?>" step="1" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SMS TEMPLATES -->
                        <div class="settings-card" id="sms">
                            <div class="card-header">
                                <div>
                                    <div class="card-title"><img src="<?= base_url('images/sms-icon.svg') ?>" alt="" style="width: 18px; height: 18px; vertical-align: middle; margin-bottom: 4px; margin-right: 6px;"> SMS Templates</div>
                                    <div class="card-subtitle">Messages sent automatically to customers</div>
                                </div>
                            </div>
                            <div class="settings-form">
                                <div class="form-group">
                                    <label>Intake Confirmation</label>
                                    <textarea name="sms_intake" class="form-control" rows="3"><?= esc($settings['sms_intake'] ?? '') ?></textarea>
                                    <div class="helper-text">
                                        Tags: <code>{name}</code>, <code>{code}</code>, <code>{weight}</code>, <code>{tracking_link}</code>, <code>{shop_name}</code>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Ready for Pickup</label>
                                    <textarea name="sms_ready" class="form-control" rows="2"><?= esc($settings['sms_ready'] ?? '') ?></textarea>
                                    <div class="helper-text">
                                        Tags: <code>{name}</code>, <code>{code}</code>, <code>{shop_name}</code>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // =========================================
    // 1. SMOOTH SCROLL NAV
    // =========================================
    function scrollToSection(id, link) {
        event.preventDefault();
        document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.querySelectorAll('.settings-nav-link').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
    }

    // =========================================
    // 2. AJAX SAVE WITH SPINNER + TOAST
    // =========================================
    async function saveSettings(btn) {
        const form = document.getElementById('settingsForm');
        const formData = new FormData(form);

        // Save original content, disable, show spinner
        const originalHTML = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner"></span> <span>Saving...</span>`;

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const data = await res.json();

            if (data.success) {
                showToast('✓ ' + (data.message || 'Settings saved successfully'), 'success');
            } else {
                showToast(data.message || 'Failed to save settings', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error — please try again', 'error');
        } finally {
            // Restore button regardless of outcome
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    }

    // =========================================
    // 3. TOAST
    // =========================================
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);

        // Auto-remove after 3s
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // =========================================
    // 4. OPTIONAL: Enter key still submits
    // =========================================
    document.getElementById('settingsForm').addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            e.preventDefault();
            saveSettings(document.getElementById('saveBtn'));
        }
    });
</script>

</body>
</html>