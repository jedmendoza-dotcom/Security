/* js/validate.js - friendly checks shown under each field as the person types.
 * They are the SAME rules as php/validation.php. The browser can be bypassed (JavaScript off, edited HTML),
 * so the SERVER checks everything again. Use: <input data-rule="name" ...> inside <form data-validate>. */
(function () {
    'use strict';
    var ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
    var SKIN_OK = true;

    function len(v) { return Array.from(v).length; }

    function personName(v, label, required, max) {
        if (v === '') { return required ? label + ' is required.' : ''; }
        if (len(v) < 2) { return label + ' must be at least 2 characters.'; }
        if (len(v) > max) { return label + ' must be at most ' + max + ' characters.'; }
        if (v.indexOf('  ') !== -1) { return 'Double space is not allowed.'; }
        if (/\d/u.test(v)) { return 'Numbers are not allowed in ' + label + '.'; }
        if (/[^\p{L} ]/u.test(v)) { return 'Special characters are not allowed in ' + label + '.'; }
        if (/(\p{L})\1\1/iu.test(v)) { return 'Three consecutive identical letters are not allowed.'; }
        if (v.toUpperCase() === v) { return 'Do not use all capital letters.'; }
        var words = v.split(' ');
        for (var i = 0; i < words.length; i++) {
            if (!/^\p{Lu}/u.test(words[i])) { return i === 0 ? 'First letter of your name must be capital.' : 'First letter of each word must be capital.'; }
            if (/\p{Lu}/u.test(Array.from(words[i]).slice(1).join(''))) { return 'Only the first letter of each word may be capital.'; }
        }
        return '';
    }

    function place(v, label) {
        if (v === '') { return label + ' is required.'; }
        if (v.indexOf('  ') !== -1) { return 'Double space is not allowed.'; }
        if (!/^[\p{L} ]+$/u.test(v)) { return label + ' may contain letters and spaces only.'; }
        if (len(v) < 2 || len(v) > 50) { return label + ' must be 2 to 50 characters.'; }
        var words = v.split(' ');
        for (var i = 0; i < words.length; i++) {
            if (!/^\p{Lu}\p{Ll}*$/u.test(words[i])) { return label + ' must be in Title Case (for example Cabadbaran City).'; }
        }
        return '';
    }

    function parseLocalDate(iso) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(iso)) { return null; }
        var p = iso.split('-');
        var y = +p[0], m = +p[1], day = +p[2];
        var d = new Date(y, m - 1, day);
        if (d.getFullYear() !== y || d.getMonth() !== m - 1 || d.getDate() !== day) { return null; }
        return d;
    }

    function todayLocal() {
        var t = new Date();
        return new Date(t.getFullYear(), t.getMonth(), t.getDate());
    }

    function ageFrom(iso) {
        var b = parseLocalDate(iso);
        if (!b) { return 0; }
        var t = new Date();
        var age = t.getFullYear() - b.getFullYear();
        if (t.getMonth() < b.getMonth() || (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())) { age--; }
        return age;
    }

    var RULES = {
        name: function (v, el) {
            return personName(v, el.getAttribute('data-label') || 'Name', el.getAttribute('data-required') !== '0', +el.getAttribute('data-max') || 27);
        },
        idnumber: function (v) {
            if (v === '') { return 'ID Number is required.'; }
            return /^\d{4}-\d{4}$/.test(v) ? '' : 'ID Number must follow the format xxxx-xxxx.';
        },
        email: function (v) {
            if (v === '') { return 'Email is required.'; }
            if (/\s/.test(v)) { return 'Email must not contain spaces.'; }
            if (v.length > 100) { return 'Email must be at most 100 characters.'; }
            return /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v) ? '' : 'Please enter a valid email address.';
        },
        birthdate: function (v) {
            if (v === '') { return 'Birthdate is required.'; }
            var d = parseLocalDate(v);
            if (!d) { return 'Birthdate is not a valid date.'; }
            if (d > todayLocal()) { return 'Birthdate cannot be in the future.'; }
            return ageFrom(v) < 18 ? 'You must be at least 18 years old to register.' : '';
        },
        street: function (v) {
            if (v === '') { return 'Purok / Street is required.'; }
            if (v.indexOf('  ') !== -1) { return 'Double space is not allowed.'; }
            if (!/^[A-Za-z0-9 ]+$/.test(v)) { return 'Purok / Street may contain letters, digits and spaces only.'; }
            return (len(v) < 3 || len(v) > 50) ? 'Purok / Street must be 3 to 50 characters.' : '';
        },
        place: function (v, el) { return place(v, el.getAttribute('data-label')); },
        zip: function (v) {
            if (v === '') { return 'ZIP Code is required.'; }
            return /^\d{4}$/.test(v) ? '' : 'ZIP Code must be exactly 4 digits.';
        },
        username: function (v, el) {
            var min = +el.getAttribute('data-min'), max = +el.getAttribute('data-max');
            if (v === '') { return 'Username is required.'; }
            if (!/^[A-Za-z]/.test(v)) { return 'Username must start with a letter.'; }
            if (!/^[A-Za-z0-9]+$/.test(v)) { return 'Username may contain letters and digits only.'; }
            if (v.length < min) { return 'Username must be at least ' + min + ' characters.'; }
            return v.length > max ? 'Username must be at most ' + max + ' characters.' : '';
        },
        answer: function (v) {
            if (v === '') { return 'Answer is required.'; }
            if (v.indexOf('  ') !== -1) { return 'Double space is not allowed.'; }
            if (!/^[\p{L} ]+$/u.test(v)) { return 'Answer may contain letters and spaces only.'; }
            return (len(v) < 2 || len(v) > 50) ? 'Answer must be 2 to 50 characters.' : '';
        },
        contact: function (v) {
            if (v === '') { return 'Contact Number is required.'; }
            return /^09\d{9}$/.test(v) ? '' : 'Contact number must be 11 digits and start with 09.';
        },
        allergies: function (v) {
            if (v === '') { return ''; }
            if (v.length > 100) { return 'Allergies must be at most 100 characters.'; }
            return /^[A-Za-z, ]+$/.test(v) ? '' : 'Allergies may contain letters, commas and spaces only.';
        },
        checkup: function (v) {
            if (v === '') { return ''; }
            var d = parseLocalDate(v);
            return (!d || d > todayLocal()) ? 'Last check-up must be a valid date that is not in the future.' : '';
        }
    };

    var form = document.querySelector('form[data-validate]');
    if (!form) { return; }

    function show(el, msg, good) {
        var box = document.getElementById('err_' + el.id);
        if (!box) { return; }
        box.textContent = msg;
        box.classList.toggle('ok', !!good);
    }

    function check(el) {
        var rule = RULES[el.getAttribute('data-rule')];
        var msg = rule ? rule(el.value.trim(), el) : '';
        show(el, msg, false);
        return msg;
    }

    // Is the username free? (asks the server while typing)
    var checkTimer;
    function checkUsername(el) {
        if (el.getAttribute('data-check') !== '1' || check(el) !== '') { return; }
        clearTimeout(checkTimer);
        checkTimer = setTimeout(function () {
            fetch('username_check.php?u=' + encodeURIComponent(el.value.trim()))
                .then(function (r) { return r.json(); })
                .then(function (d) { show(el, d.message, d.ok); })
                .catch(function () {});
        }, 300);
    }

    form.querySelectorAll('[data-rule]').forEach(function (el) {
        el.addEventListener('blur', function () { check(el); checkUsername(el); });
        el.addEventListener('input', function () {
            if (el.getAttribute('data-touched') === '1') { check(el); }
            if (el.getAttribute('data-check') === '1') { checkUsername(el); }
        });
        el.addEventListener('blur', function () { el.setAttribute('data-touched', '1'); });
    });

    // Age is shown automatically and is read-only (the server calculates it again)
    var birth = document.getElementById('birthdate');
    var age = document.getElementById('age');
    function syncAge() {
        if (!birth || !age) { return; }
        age.value = (birth.value && parseLocalDate(birth.value)) ? ageFrom(birth.value) : '';
    }
    if (birth && age) {
        birth.addEventListener('change', syncAge);
        birth.addEventListener('input', syncAge);
        syncAge();
    }

    form.addEventListener('submit', function (ev) {
        var bad = null;
        form.querySelectorAll('[data-rule]').forEach(function (el) {
            if (check(el) !== '' && !bad) { bad = el; }
        });
        var ext = document.getElementById('name_ext');
        var other = document.getElementById('name_ext_other');
        var extBox = document.getElementById('err_name_ext');
        if (ext && other && ext.value === 'Other' && ROMAN.indexOf(other.value.trim()) === -1) {
            extBox.textContent = 'Name Extension must be a Roman numeral from I to X.';
            if (!bad) { bad = ext; }
        } else if (extBox) { extBox.textContent = ''; }
        var consent = document.getElementById('consent');
        var consentBox = document.getElementById('err_consent');
        if (consent && consentBox) {
            if (!consent.checked) {
                consentBox.textContent = 'You must agree to the Privacy Notice to register.';
                if (!bad) { bad = consent; }
            } else {
                consentBox.textContent = '';
            }
        }
        if (bad) { ev.preventDefault(); bad.focus(); }
    });
})();
