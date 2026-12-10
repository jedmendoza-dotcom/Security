/* js/monitor.js - fills the monitoring dashboard from monitor_data.php and refreshes every 60 seconds.
 * SAFE against XSS: every value is put in with textContent, never innerHTML,
 * so an attacker's username like <script>alert(1)</script> is shown as plain text. */
(function () {
    'use strict';
    var chart = null;
    var $ = function (id) { return document.getElementById(id); };

    function cell(tr, text, cls) {
        var td = document.createElement('td');
        td.textContent = text === null || text === undefined ? '' : String(text);
        if (cls) { td.className = cls; }
        tr.appendChild(td);
    }

    function fill(d) {
        $('c_success').textContent = d.cards.success;
        $('c_failed').textContent = d.cards.failed;
        $('c_locked_now').textContent = d.cards.locked_now;
        $('c_ips_now').textContent = d.cards.ips_now;
        $('c_otp').textContent = d.cards.otp_sent + ' / ' + d.cards.otp_failed;
        $('c_alerts').textContent = d.cards.alerts;

        if (chart) { chart.destroy(); }
        chart = new Chart($('hourChart'), {
            type: 'bar',
            data: { labels: d.hourly.labels, datasets: [{ label: 'Failed log-ins', data: d.hourly.values, backgroundColor: '#1877f2' }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        var ips = $('topIps'); ips.textContent = '';
        d.top_ips.forEach(function (r) {
            var tr = document.createElement('tr');
            cell(tr, r.ip); cell(tr, r.failures); cell(tr, r.blocked ? 'BLOCKED' : '-', r.blocked ? 'tag-red' : '');
            ips.appendChild(tr);
        });

        var fl = $('flags'); fl.textContent = '';
        if (!d.flags.length) { var none = document.createElement('li'); none.textContent = 'No flags yet. Run php scripts/monitor.php'; fl.appendChild(none); }
        d.flags.forEach(function (f) {
            var li = document.createElement('li');
            li.className = f.severity === 'HIGH' ? 'flag-high' : 'flag-med';
            li.textContent = f.pattern_name + ': ' + f.target + ' - ' + f.details;
            fl.appendChild(li);
        });

        var ev = $('events'); ev.textContent = '';
        d.events.forEach(function (r) {
            var tr = document.createElement('tr');
            cell(tr, r.created_at); cell(tr, r.event_type); cell(tr, r.username_typed); cell(tr, r.ip_address); cell(tr, r.user_agent);
            ev.appendChild(tr);
        });
    }

    function load() {
        // the page's own filters (?from=&to=&type=&user=&ip=) are sent on to the JSON endpoint
        fetch('monitor_data.php' + window.location.search, { credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) { window.location.href = 'login.php'; return null; } return r.json(); })
            .then(function (d) { if (d) { fill(d); } })
            .catch(function () {});
    }
    load();
    setInterval(load, 60000);
})();
