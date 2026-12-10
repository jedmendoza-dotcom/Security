<?php
/** Security monitoring dashboard (handout 13): admin only, READ-ONLY. js/monitor.js fills it from monitor_data.php. */
require __DIR__ . '/php/bootstrap.php';
$user = require_user(['admin']);
log_event('ADMIN_VIEWED_DASHBOARD', $user['username'], $user['id_number'], 'Dashboard opened');
$f = monitor_filters();

page_start('Security Monitoring Dashboard', 'monitor', 'monitor bg-monitor');
?>
<div class="notice-bar">READ-ONLY &middot; logs cannot be edited or deleted &middot; auto-refresh every 60 seconds</div>

<div class="cards" id="cards">
    <div class="stat"><div class="stat-label">Successful log-ins</div><div class="stat-num" id="c_success">0</div></div>
    <div class="stat"><div class="stat-label">Failed log-ins</div><div class="stat-num stat-red" id="c_failed">0</div></div>
    <div class="stat"><div class="stat-label">Accounts locked now</div><div class="stat-num" id="c_locked_now">0</div></div>
    <div class="stat"><div class="stat-label">IPs blocked now</div><div class="stat-num" id="c_ips_now">0</div></div>
    <div class="stat"><div class="stat-label">OTPs sent / failed</div><div class="stat-num" id="c_otp">0 / 0</div></div>
    <div class="stat"><div class="stat-label">Alert emails sent</div><div class="stat-num" id="c_alerts">0</div></div>
</div>

<div class="grid-3">
    <section class="card"><h2>Failed log-ins per hour (24 h)</h2><div class="chart-box"><canvas id="hourChart"></canvas></div></section>
    <section class="card"><h2>Top IP addresses (24 h)</h2>
        <table class="table"><thead><tr><th>IP address</th><th>Failures</th><th>Status</th></tr></thead><tbody id="topIps"></tbody></table></section>
    <section class="card"><h2>Flags from the monitoring script</h2><ul id="flags" class="flag-list"></ul></section>
</div>

<section class="card wide">
    <h2>Recent events (latest 50)</h2>
    <form method="get" class="filters">
        <label>From <input type="date" name="from" value="<?= e($f['from']) ?>"></label>
        <label>To <input type="date" name="to" value="<?= e($f['to']) ?>"></label>
        <label>Event type <select name="type"><option value="">All</option>
            <?php foreach (EVENT_TYPES as $t): ?><option value="<?= e($t) ?>"<?= $t === $f['type'] ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        </select></label>
        <label>Username <input type="text" name="user" placeholder="e.g. juandelacruz" value="<?= e($f['user']) ?>"></label>
        <label>IP <input type="text" name="ip" placeholder="e.g. 127.0.0.1" value="<?= e($f['ip']) ?>"></label>
        <button type="submit" class="btn btn-small">Apply filter</button>
    </form>
    <div class="table-wrap">
        <table class="table"><thead><tr><th>Time (PHT)</th><th>Event</th><th>Username typed</th><th>IP address</th><th>Browser</th></tr></thead>
        <tbody id="events"></tbody></table>
    </div>
</section>
<?php page_end(['chart.umd.js', 'monitor.js']); ?>
