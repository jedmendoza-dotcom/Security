/* js/password-meter.js - live Weak / Medium / Strong meter (handout 4.9). Weak cannot be submitted.
 * MY RULES (php/validation.php password_check() uses the same ones):
 *   Weak   = breaks ANY rule below            -> the button stays disabled
 *   Medium = passes every rule
 *   Strong = passes every rule and is 4+ characters longer than the minimum
 * Rules: minimum length (my seed), maximum 64, A-Z, a-z, 0-9, a special character,
 *        not a very common password, does not contain the username or ID number. */
(function () {
    'use strict';
    var form = document.querySelector('form[data-pw-form]');
    if (!form) { return; }

    var COMMON = ['password', 'password1', 'password123', 'p@ssw0rd', '12345678', '123456789', 'qwerty123',
                  'qwertyuiop', 'admin123', 'letmein1', 'welcome1', 'iloveyou1', 'student123', 'abc12345'];
    var NAMES = ['Weak', 'Medium', 'Strong'];
    var min = +form.getAttribute('data-pass-min') || 8;
    var mismatchMsg = form.getAttribute('data-mismatch') || 'Passwords do not match.';
    var $ = function (id) { return document.getElementById(id); };
    var pw = $('password'), cf = $('confirm_password'), bar = $('pwBar'), txt = $('pwText');
    var match = $('err_confirm_password') || $('pwMatch'), btn = $('submitBtn'), user = $('username'), idn = $('id_number');
    var rules = document.querySelectorAll('#pwRules li');
    var initialConfirmErr = match ? match.textContent : '';

    function evaluate(fromInput) {
        var v = pw.value;
        var vLen = Array.from(v).length;
        var u = (user ? user.value.trim() : (form.getAttribute('data-username') || '')).toLowerCase();
        var id = idn ? idn.value.trim() : (form.getAttribute('data-id-number') || '');
        var r = {
            len: vLen >= min && vLen <= 64,
            upper: /[A-Z]/.test(v),
            lower: /[a-z]/.test(v),
            num: /\d/.test(v),
            special: /[^A-Za-z0-9]/.test(v),
            user: !(u.length >= 3 && v.toLowerCase().indexOf(u) !== -1) && !(id !== '' && v.indexOf(id) !== -1),
            common: COMMON.indexOf(v.toLowerCase()) === -1
        };
        var pass = r.len && r.upper && r.lower && r.num && r.special && r.user && r.common;
        var level = pass ? (vLen >= min + 4 ? 2 : 1) : 0;

        rules.forEach(function (li) { li.classList.toggle('ok', !!r[li.getAttribute('data-rule')]); });
        if (v === '') {
            bar.setAttribute('data-level', 'none');
            txt.textContent = 'Type a password';
        } else {
            bar.setAttribute('data-level', String(level));
            txt.textContent = NAMES[level];
        }

        var same = cf && cf.value !== '' && cf.value === v;
        if (match && cf) {
            if (cf.value === '') {
                match.textContent = fromInput ? '' : initialConfirmErr;
                match.classList.toggle('ok', false);
            } else {
                match.textContent = same ? 'Passwords match.' : mismatchMsg;
                match.classList.toggle('ok', same);
            }
        }
        if (btn) { btn.disabled = level === 0; }
        return level;
    }

    [pw, cf, user, idn].forEach(function (el) {
        if (el) { el.addEventListener('input', function () { evaluate(true); }); }
    });
    form.addEventListener('submit', function (ev) {
        var level = evaluate(true);
        if (level === 0) { ev.preventDefault(); pw.focus(); return; }
        if (cf && cf.value !== pw.value) {
            if (match) { match.textContent = mismatchMsg; match.classList.toggle('ok', false); }
            ev.preventDefault();
            cf.focus();
        }
    });
    evaluate(false);
})();
