<?php
require __DIR__ . '/php/bootstrap.php';
$user = current_user();
$appName = (string)app_config('app_name');
page_start('Home', 'home', 'bg-dashboard');
?>
<div class="fb-auth-shell">
    <section class="fb-hero">
        <h1 class="fb-wordmark"><?= e($appName) ?></h1>
        <p class="fb-tagline">Describe your skin concern, submit it for review, and track your screening history in one secure place.</p>
        <ul class="fb-feature-list">
            <li><span class="fb-feature-dot"></span>Protected by email one-time codes on every sign-in</li>
            <li><span class="fb-feature-dot"></span>Encrypted personal contact details &amp; private screening records</li>
            <li><span class="fb-feature-dot"></span>Automatic session timeout keeps your account safe</li>
        </ul>
    </section>

    <section class="card">
        <?php if ($user): ?>
            <div class="fb-card-head">
                <div class="fb-profile-id">
                    <div class="fb-avatar fb-avatar-sm" aria-hidden="true">
                        <?= e(strtoupper(substr($user['first_name'], 0, 1) . substr($user['family_name'], 0, 1))) ?>
                    </div>
                    <div>
                        <h1>Welcome back</h1>
                        <div class="fb-profile-sub">Signed in as <strong><?= e($user['username']) ?></strong></div>
                    </div>
                </div>
            </div>
            <p>Jump straight to your dashboard to submit a new skin screening or review your history.</p>
            <a class="btn btn-block" href="<?= e(role_home($user['role'])) ?>">Open My Dashboard</a>
        <?php else: ?>
            <h1>Get started</h1>
            <p class="card-sub">Log in to access your dashboard or create a new patient account.</p>
            <a class="btn btn-block" href="login.php">Log-in</a>
            <div class="fb-divider"></div>
            <div class="center-cta">
                <a class="btn btn-green" href="register.php">Create New Account</a>
            </div>
        <?php endif; ?>
        <p class="hint">This is a screening tool, not a medical diagnosis. Consult a doctor if you are worried. <a href="privacy.php">Privacy Notice</a></p>
    </section>
</div>
<?php page_end(); ?>
