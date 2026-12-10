/* js/derma-search.js - Live Google-style dermatology search on dashboard.php */
(function () {
    'use strict';

    var form = document.getElementById('dermaSearchForm');
    var input = document.getElementById('dermaQuery');
    var catInput = document.getElementById('dermaCatInput');
    var clearBtn = document.getElementById('dermaClearBtn');
    var catBar = document.getElementById('dermaCatBar');
    var popularBox = document.getElementById('dermaPopularChips');
    var statusBar = document.getElementById('dermaStatusBar');
    var didYouMeanBox = document.getElementById('dermaDidYouMean');
    var resultsBox = document.getElementById('dermaResults');
    var descTextarea = document.getElementById('description');
    var screeningCard = document.getElementById('newScreeningCard');

    if (!form || !input || !resultsBox) {
        return;
    }

    var debounceTimer = null;
    var activeReq = 0;

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncClearBtn() {
        if (!clearBtn) return;
        clearBtn.classList.toggle('hidden', input.value.trim() === '');
    }

    function setActiveCategory(cat) {
        if (catInput) catInput.value = cat;
        if (!catBar) return;
        catBar.querySelectorAll('.derma-cat-pill').forEach(function (btn) {
            btn.classList.toggle('active', (btn.getAttribute('data-cat') || '') === cat);
        });
    }

    function renderResults(data, elapsedMs) {
        var q = data.query || '';
        var cat = data.category || '';
        var total = Number(data.total || 0);
        var items = Array.isArray(data.results) ? data.results : [];
        var secText = '0.' + String(Math.max(1, elapsedMs)).padStart(2, '0') + 's';

        if (statusBar) {
            if (q !== '' || cat !== '') {
                var html = 'Showing <strong>' + total + '</strong> matching skin condition' + (total === 1 ? '' : 's');
                if (q !== '') html += ' for &ldquo;<strong>' + esc(q) + '</strong>&rdquo;';
                if (cat !== '') html += ' in <strong>' + esc(cat) + '</strong>';
                html += ' <span class="derma-time">(' + esc(secText) + ')</span>';
                statusBar.innerHTML = html;
            } else {
                statusBar.innerHTML = 'Browsing all <strong>' + total + '</strong> skin diseases &amp; descriptions in the DermaSearch library.';
            }
        }

        if (didYouMeanBox) {
            if (data.did_you_mean) {
                didYouMeanBox.innerHTML = 'Did you mean: <button type="button" class="derma-link-btn" data-query="' + esc(data.did_you_mean) + '">' + esc(data.did_you_mean) + '</button>?';
                didYouMeanBox.classList.remove('hidden');
            } else {
                didYouMeanBox.innerHTML = '';
                didYouMeanBox.classList.add('hidden');
            }
        }

        if (items.length === 0) {
            resultsBox.innerHTML =
                '<div class="derma-empty">' +
                '<h3>No matching skin disease descriptions found</h3>' +
                '<p>Try searching simpler keywords like <em>itchy</em>, <em>blisters</em>, <em>dry patches</em>, <em>fungal</em>, or pick a category above.</p>' +
                '</div>';
            return;
        }

        var cards = items.map(function (d) {
            var sevClass = d.severity === 'Needs Prompt Check' ? 'badge-urgent' : 'badge-info';
            var contClass = d.contagious ? 'badge-warn' : 'badge-safe';
            var contLabel = d.contagious ? 'Contagious' : 'Non-contagious';
            var syms = (d.symptoms || []).map(function (s) {
                return '<span class="derma-sym-tag">' + esc(s) + '</span>';
            }).join('');
            var areas = Array.isArray(d.common_areas) ? d.common_areas.join(', ') : '';
            var triggers = Array.isArray(d.triggers) ? d.triggers.join(', ') : '';

            return (
                '<article class="derma-result-card" data-slug="' + esc(d.slug) + '">' +
                    '<div class="derma-result-crumb">' +
                        '<span>DermaSearch</span> &rsaquo; ' +
                        '<span>' + esc(d.category) + '</span> &rsaquo; ' +
                        '<span>' + esc(d.medical_name) + '</span>' +
                    '</div>' +
                    '<div class="derma-result-head">' +
                        '<h3 class="derma-result-title">' + esc(d.name) + '</h3>' +
                        '<div class="derma-badges">' +
                            '<span class="derma-badge ' + sevClass + '">' + esc(d.severity) + '</span>' +
                            '<span class="derma-badge ' + contClass + '">' + esc(contLabel) + '</span>' +
                        '</div>' +
                    '</div>' +
                    '<p class="derma-result-summary">' + esc(d.summary) + '</p>' +
                    '<p class="derma-result-desc">' + esc(d.description) + '</p>' +
                    '<div class="derma-meta-box">' +
                        '<div><strong>Looks like:</strong> ' + esc(d.appearance) + '</div>' +
                        '<div><strong>Common areas:</strong> ' + esc(areas) + '</div>' +
                    '</div>' +
                    '<div class="derma-symptom-tags">' + syms + '</div>' +
                    '<details class="derma-details">' +
                        '<summary>View triggers, self-care &amp; when to see a dermatologist</summary>' +
                        '<div class="derma-details-body">' +
                            '<p><strong>Common triggers:</strong> ' + esc(triggers) + '</p>' +
                            '<p><strong>General skin care:</strong> ' + esc(d.care_tips) + '</p>' +
                            '<p><strong>When to see a doctor:</strong> ' + esc(d.see_doctor) + '</p>' +
                            '<button type="button" class="btn btn-small btn-light derma-prefill-btn" data-condition="' + esc(d.name) + '">Log this in New Screening</button>' +
                        '</div>' +
                    '</details>' +
                '</article>'
            );
        }).join('');

        resultsBox.innerHTML = cards;
    }

    function runSearch() {
        var q = input.value.trim();
        var cat = catInput ? catInput.value : '';
        var reqId = ++activeReq;
        var t0 = performance.now();

        syncClearBtn();

        var url = 'derma_search.php?q=' + encodeURIComponent(q) + '&cat=' + encodeURIComponent(cat);
        fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (res) {
                if (res.status === 403) {
                    window.location.href = 'login.php';
                    return null;
                }
                if (!res.ok) throw new Error('Search request failed');
                return res.json();
            })
            .then(function (data) {
                if (!data || reqId !== activeReq) return;
                renderResults(data, Math.round(performance.now() - t0));
            })
            .catch(function () {
                // Silent fallback: normal form submission still works if live fetch fails
            });
    }

    input.addEventListener('input', function () {
        syncClearBtn();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runSearch, 180);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        runSearch();
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            input.value = '';
            syncClearBtn();
            runSearch();
            input.focus();
        });
    }

    if (catBar) {
        catBar.addEventListener('click', function (e) {
            var btn = e.target.closest('.derma-cat-pill');
            if (!btn) return;
            setActiveCategory(btn.getAttribute('data-cat') || '');
            runSearch();
        });
    }

    if (popularBox) {
        popularBox.addEventListener('click', function (e) {
            var chip = e.target.closest('.derma-chip');
            if (!chip) return;
            input.value = chip.getAttribute('data-query') || '';
            setActiveCategory('');
            runSearch();
        });
    }

    if (didYouMeanBox) {
        didYouMeanBox.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-query]');
            if (!btn) return;
            input.value = btn.getAttribute('data-query') || '';
            runSearch();
        });
    }

    resultsBox.addEventListener('click', function (e) {
        var btn = e.target.closest('.derma-prefill-btn');
        if (!btn || !descTextarea) return;
        var cond = btn.getAttribute('data-condition') || '';
        descTextarea.value = 'Concern related to ' + cond + ': ';
        if (screeningCard) {
            screeningCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        descTextarea.focus();
    });

    syncClearBtn();
})();
