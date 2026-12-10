/* auto_logout/auto_logout.js - client-side countdown, warning banner, and automatic logout.
 * Synced with the server-side remaining time in auto_logout/session_timer.php. */
(function () {
    'use strict';
    var body = document.body;
    var remainingAttr = body.getAttribute('data-auto-logout-remaining');
    if (remainingAttr === null) { return; }

    var remaining = parseInt(remainingAttr, 10);
    var timeoutSeconds = parseInt(body.getAttribute('data-auto-logout-timeout'), 10) || 60;
    var warnSeconds = parseInt(body.getAttribute('data-auto-logout-warn'), 10) || 15;
    var alertSeconds = parseInt(body.getAttribute('data-auto-logout-alert'), 10) || 5;
    if (isNaN(remaining)) { return; }

    var badge = document.getElementById('autoLogoutBadge');
    var deadlineMs = Date.now() + Math.max(remaining, 0) * 1000;
    var tickTimer = null;
    var banner = null;
    var bannerText = null;
    var alertBackdrop = null;
    var alertText = null;
    var alertCount = null;
    var loggedOut = false;

    function formatTime(secs) {
        var s = Math.max(0, secs);
        var m = Math.floor(s / 60);
        var r = s % 60;
        return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
    }

    function secondsLeft() {
        return Math.max(0, Math.ceil((deadlineMs - Date.now()) / 1000));
    }

    function removeBanner() {
        if (banner) {
            banner.remove();
            banner = null;
            bannerText = null;
        }
    }

    function removeAlertModal() {
        if (alertBackdrop) {
            alertBackdrop.remove();
            alertBackdrop = null;
            alertText = null;
            alertCount = null;
        }
    }

    function performLogout() {
        if (loggedOut) { return; }
        loggedOut = true;
        if (tickTimer) {
            clearInterval(tickTimer);
            tickTimer = null;
        }
        var data = new FormData();
        data.append('csrf', body.getAttribute('data-csrf') || '');
        data.append('auto_logout', '1');
        fetch('logout.php', {
            method: 'POST',
            body: data,
            credentials: 'same-origin'
        }).finally(function () {
            window.location.href = 'login.php';
        });
    }

    function stayLoggedIn() {
        fetch('keepalive.php', { credentials: 'same-origin' })
            .then(function (r) {
                if (r.status !== 204) {
                    window.location.href = 'login.php';
                    return;
                }
                var updated = parseInt(r.headers.get('X-Auto-Logout-Remaining') || '', 10);
                var nextSecs = !isNaN(updated) && updated > 0 ? updated : timeoutSeconds;
                deadlineMs = Date.now() + nextSecs * 1000;
                removeBanner();
                removeAlertModal();
                update();
            })
            .catch(function () {});
    }

    function ensureBanner(left) {
        if (!banner) {
            banner = document.createElement('div');
            banner.className = 'idle-banner';
            bannerText = document.createElement('span');
            banner.appendChild(bannerText);

            var stay = document.createElement('button');
            stay.type = 'button';
            stay.className = 'btn btn-small';
            stay.textContent = 'Stay logged in';
            stay.addEventListener('click', stayLoggedIn);
            banner.appendChild(stay);

            body.appendChild(banner);
        }
        bannerText.textContent = 'You will be automatically logged out in ' + left + ' second' + (left === 1 ? '' : 's') + '. ';
    }

    function ensureAlertModal(left) {
        if (!alertBackdrop) {
            alertBackdrop = document.createElement('div');
            alertBackdrop.className = 'idle-alert-backdrop';
            alertBackdrop.setAttribute('role', 'alertdialog');
            alertBackdrop.setAttribute('aria-modal', 'true');
            alertBackdrop.setAttribute('aria-labelledby', 'idleAlertTitle');
            alertBackdrop.setAttribute('aria-describedby', 'idleAlertText');

            var modal = document.createElement('div');
            modal.className = 'idle-alert-modal';

            var icon = document.createElement('div');
            icon.className = 'idle-alert-icon';
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = '!';
            modal.appendChild(icon);

            var title = document.createElement('h2');
            title.id = 'idleAlertTitle';
            title.className = 'idle-alert-title';
            title.textContent = 'Session Timeout Alert';
            modal.appendChild(title);

            alertCount = document.createElement('div');
            alertCount.className = 'idle-alert-count';
            modal.appendChild(alertCount);

            alertText = document.createElement('p');
            alertText.id = 'idleAlertText';
            alertText.className = 'idle-alert-text';
            modal.appendChild(alertText);

            var actions = document.createElement('div');
            actions.className = 'idle-alert-actions';

            var stayBtn = document.createElement('button');
            stayBtn.type = 'button';
            stayBtn.className = 'btn';
            stayBtn.textContent = 'Stay logged in';
            stayBtn.addEventListener('click', stayLoggedIn);
            actions.appendChild(stayBtn);

            var logoutBtn = document.createElement('button');
            logoutBtn.type = 'button';
            logoutBtn.className = 'btn btn-light';
            logoutBtn.textContent = 'Log out now';
            logoutBtn.addEventListener('click', performLogout);
            actions.appendChild(logoutBtn);

            modal.appendChild(actions);
            alertBackdrop.appendChild(modal);
            body.appendChild(alertBackdrop);
            stayBtn.focus();
        }
        alertCount.textContent = left + 's';
        alertText.textContent = 'You appear to be inactive. Your session will time out and automatically log you out in ' + left + ' second' + (left === 1 ? '' : 's') + '.';
    }

    function update() {
        var left = secondsLeft();

        if (badge) {
            badge.textContent = 'Auto logout: ' + formatTime(left);
            badge.classList.toggle('session-timer-warn', left <= warnSeconds);
        }

        if (left <= 0) {
            performLogout();
            return;
        }

        if (left <= alertSeconds) {
            ensureAlertModal(left);
        } else {
            removeAlertModal();
        }

        if (left <= warnSeconds) {
            ensureBanner(left);
        } else {
            removeBanner();
        }
    }

    update();
    tickTimer = setInterval(update, 1000);
})();
