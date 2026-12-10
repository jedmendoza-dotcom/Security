/* js/ui.js - small helpers used on many pages. UI only: every rule is checked again on the server. */
(function () {
    'use strict';

    // Show Password checkbox
    document.querySelectorAll('[data-show]').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var input = document.getElementById(cb.getAttribute('data-show'));
            if (input) { input.type = cb.checked ? 'text' : 'password'; }
        });
    });

    // CAPTCHA refresh button: ask captcha.php for a new picture
    var img = document.getElementById('captchaImg');
    var refresh = document.getElementById('captchaRefresh');
    if (img && refresh) {
        refresh.addEventListener('click', function () { img.src = 'captcha.php?r=' + Date.now(); });
    }

    // Lockout countdown: counts down, then loads the page again (the SERVER decides if it is unlocked)
    document.querySelectorAll('[data-seconds]').forEach(function (el) {
        var left = parseInt(el.getAttribute('data-seconds'), 10) || 0;
        var timer = setInterval(function () {
            left--;
            el.textContent = Math.max(left, 0);
            if (left <= 0) {
                clearInterval(timer);
                window.location.href = window.location.pathname;
            }
        }, 1000);
    });

    // Resend OTP cool-down button
    document.querySelectorAll('[data-cooldown]').forEach(function (btn) {
        var left = parseInt(btn.getAttribute('data-cooldown'), 10) || 0;
        var timer = setInterval(function () {
            left--;
            if (left <= 0) {
                clearInterval(timer);
                btn.disabled = false;
                btn.textContent = 'Resend OTP';
            } else {
                btn.textContent = 'Resend OTP (' + left + ')';
            }
        }, 1000);
    });

    // Name extension: show the extra box only when "Other" is picked
    var ext = document.getElementById('name_ext');
    var box = document.getElementById('extOtherBox');
    function syncExt() { if (ext && box) { box.classList.toggle('hidden', ext.value !== 'Other'); } }
    if (ext) { ext.addEventListener('change', syncExt); syncExt(); }
})();
