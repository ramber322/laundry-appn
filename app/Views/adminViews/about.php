<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — LaundryMate</title>
    <link rel="stylesheet" href="<?= base_url('css/admin_global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/about.css') ?>">
</head>
<body>

<button type="button" class="hamburger" id="hamburgerBtn" aria-label="Toggle menu">
    <span></span><span></span><span></span>
</button>

<div class="admin-layout">
    <aside class="sidebar">
        <?= $this->include('partials/admin_sidebar') ?>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <h2 style="font-size:1.25rem;color:var(--text);">About LaundryMate</h2>
        </header>

        <div class="content-area">
            <div class="about-page">

                <div class="about-header">
                    <h1>LaundryMate</h1>
                    <p class="about-tagline">
                        A simple web app for managing laundry shop orders, payments, and analytics.
                    </p>
                </div>

                <div class="about-grid">

                    <section class="about-card">
                        <h2>What it does</h2>
                        <p>
                            LaundryMate helps laundry shop owners and staff track active and
                            completed orders, log payments, and view basic business analytics
                            all in one place.
                        </p>
                    </section>

                    <section class="about-card">
                        <h2>Who it's for</h2>
                        <p>
                            Small to medium laundry shops that need a lightweight way to manage
                            daily operations without expensive software.
                        </p>
                    </section>

                    <section class="about-card">
                        <h2>Key features</h2>
                        <ul class="about-list">
                            <li>Order tracking </li>
                            <li>Payment logging</li>
                            <li>Basic analytics</li>
                            <li>Customer order tracking page</li>
                        </ul>
                    </section>

                    <section class="about-card">
                        <h2>Built with</h2>
                        <ul class="about-list">
                            <li>CodeIgniter 4 (PHP)</li>
                            <li>Supabase</li>
                            <li>HTML / CSS / JavaScript</li>
                        </ul>
                    </section>

                    <section class="about-card">
                        <h2>The team</h2>
                        <p>
                            <strong>Malik Ramber</strong><br>
                            Developer / IT<br>
                            SPC Iligan
                        </p>
                    </section>

                    <section class="about-card">
                        <h2>Contact</h2>
                        <ul class="about-list">
                            <li>Email: <a href="mailto:you@example.com">ramber@gmail.com</a></li>
                            <li>GitHub: <a href="https://github.com/yourhandle" target="_blank" rel="noopener">github.com/ramber322</a></li>
                        </ul>
                    </section>

                </div>

                <footer class="about-footer">
                    <p>LaundryMate v1.0 &middot; &copy; <?= date('Y') ?> Your Name</p>
                </footer>

            </div>
        </div>
    </div>
</div>

<!-- Mobile sidebar toggle — copy this from your other admin views if you have it -->
<script>
document.getElementById('hamburgerBtn')?.addEventListener('click', () => {
    document.querySelector('.sidebar')?.classList.toggle('open');
});
</script>

</body>
</html>