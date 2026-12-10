<?php
/**
 * dashboard.php - User Dashboard + "Google for Derma" Skin Disease Search & Screening Portal.
 */
require __DIR__ . '/php/bootstrap.php';
$user = require_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $desc = post_str('description');
    $itch = (int)post_str('itch_level');
    $dur  = post_str('duration');
    if (mb_strlen($desc) < 10 || mb_strlen($desc) > 1000) $errors['description'] = 'Describe what you see in 10 to 1000 characters.';
    if ($itch < 1 || $itch > 10)                          $errors['itch_level'] = 'Itch level must be a number from 1 to 10.';
    if (!in_array($dur, DURATIONS, true))                 $errors['duration']   = 'Please select how long you have had it.';

    if (!$errors) {
        q('INSERT INTO screenings (id_number, duration, itch_level, description, created_at) VALUES (?, ?, ?, ?, ?)',
          [$user['id_number'], $dur, $itch, $desc, now_str()]);
        log_event('SCREENING_SUBMITTED', $user['username'], $user['id_number'], 'New screening');
        flash('Screening submitted. A reviewer will look at it soon.');
        redirect('dashboard.php');
    }
}

$searchQ   = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$searchCat = is_string($_GET['cat'] ?? null) ? trim($_GET['cat']) : '';
$t0        = microtime(true);
$searchRes = derma_search($searchQ, $searchCat, 40);
$elapsedMs = max(1, (int)round((microtime(true) - $t0) * 1000));

if ($searchQ !== '' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    log_event('DERMA_SEARCH', $user['username'], $user['id_number'], 'Query: ' . mb_substr($searchQ, 0, 80));
}

$allCatalog = derma_catalog();
$rows       = q_all('SELECT * FROM screenings WHERE id_number = ? ORDER BY id DESC', [$user['id_number']]);
$contact    = decrypt_field($user['contact_enc']);               // decrypted ONLY to show it to its owner
$initials   = strtoupper(substr($user['first_name'], 0, 1) . substr($user['family_name'], 0, 1));
$allergies  = $user['allergies'] !== null && $user['allergies'] !== '' ? $user['allergies'] : 'None listed';
$lastCheck  = $user['last_checkup'] !== null && $user['last_checkup'] !== '' ? $user['last_checkup'] : 'Not recorded';

page_start('My Dashboard', 'dashboard', 'dashboard-page bg-dashboard');
?>
<section class="fb-profile-card">
    <div class="fb-cover"></div>
    <div class="fb-profile-bar">
        <div class="fb-profile-id">
            <div class="fb-avatar" aria-hidden="true"><?= e($initials ?: 'U') ?></div>
            <div class="fb-profile-meta">
                <h1>Welcome, <?= e($user['first_name']) ?></h1>
                <div class="fb-profile-sub">@<?= e($user['username']) ?> &middot; ID <?= e($user['id_number']) ?></div>
            </div>
        </div>
        <div class="fb-pill-row">
            <span class="fb-pill">Skin Type: <?= e($user['skin_type']) ?></span>
            <span class="fb-pill fb-pill-soft">Last Check-up: <?= e($lastCheck) ?></span>
        </div>
    </div>
</section>

<div class="user-stats-grid">
    <div class="stat">
        <div class="stat-label">Skin Conditions Indexed</div>
        <div class="stat-num"><?= count($allCatalog) ?></div>
    </div>
    <div class="stat">
        <div class="stat-label">Dermatology Categories</div>
        <div class="stat-num"><?= count(DERMA_CATEGORIES) ?></div>
    </div>
    <div class="stat">
        <div class="stat-label">My Screenings Logged</div>
        <div class="stat-num"><?= count($rows) ?></div>
    </div>
    <div class="stat">
        <div class="stat-label">My Skin Profile</div>
        <div class="stat-text"><?= e($user['skin_type']) ?></div>
        <div class="stat-sub">Allergies: <?= e($allergies) ?></div>
    </div>
</div>

<section class="card derma-search-card" id="dermaSearchSection">
    <div class="derma-google-head">
        <div class="derma-brand" aria-label="DermaSearch">
            <span class="derma-brand-blue">Derma</span><span class="derma-brand-green">Search</span>
        </div>
        <p class="derma-subtitle">Search skin diseases, rashes, symptoms, or spots to read clear dermatology descriptions.</p>
    </div>

    <form method="get" action="dashboard.php" id="dermaSearchForm" class="derma-search-form" role="search">
        <input type="hidden" name="cat" id="dermaCatInput" value="<?= e($searchRes['category']) ?>">
        <div class="derma-search-bar">
            <span class="derma-search-icon" aria-hidden="true">&#128269;</span>
            <input type="search" id="dermaQuery" name="q" value="<?= e($searchRes['query']) ?>"
                   placeholder="Search skin disease or symptom (e.g., eczema, itchy rings, acne, white spots, hives)..."
                   autocomplete="off" maxlength="100" aria-label="Search skin diseases">
            <button type="button" id="dermaClearBtn" class="derma-clear-btn<?= $searchRes['query'] === '' ? ' hidden' : '' ?>" aria-label="Clear search">&times;</button>
            <button type="submit" class="btn derma-search-submit">Search</button>
        </div>
    </form>

    <div class="derma-quick-row">
        <span class="derma-quick-label">Popular:</span>
        <div class="derma-chip-group" id="dermaPopularChips">
            <?php foreach (derma_popular_queries() as $pq): ?>
                <button type="button" class="derma-chip" data-query="<?= e($pq) ?>"><?= e($pq) ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="derma-cat-bar" id="dermaCatBar" role="tablist" aria-label="Skin disease categories">
        <button type="button" class="derma-cat-pill<?= $searchRes['category'] === '' ? ' active' : '' ?>" data-cat="">All Types</button>
        <?php foreach (DERMA_CATEGORIES as $cat): ?>
            <button type="button" class="derma-cat-pill<?= $searchRes['category'] === $cat ? ' active' : '' ?>" data-cat="<?= e($cat) ?>"><?= e($cat) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="derma-status-bar" id="dermaStatusBar">
        <?php if ($searchRes['query'] !== '' || $searchRes['category'] !== ''): ?>
            Showing <strong><?= (int)$searchRes['total'] ?></strong> matching skin condition<?= $searchRes['total'] === 1 ? '' : 's' ?>
            <?php if ($searchRes['query'] !== ''): ?>for &ldquo;<strong><?= e($searchRes['query']) ?></strong>&rdquo;<?php endif; ?>
            <?php if ($searchRes['category'] !== ''): ?>in <strong><?= e($searchRes['category']) ?></strong><?php endif; ?>
            <span class="derma-time">(0.<?= str_pad((string)$elapsedMs, 2, '0', STR_PAD_LEFT) ?>s)</span>
        <?php else: ?>
            Browsing all <strong><?= (int)$searchRes['total'] ?></strong> skin diseases &amp; descriptions in the DermaSearch library.
        <?php endif; ?>
    </div>

    <?php if (!empty($searchRes['did_you_mean'])): ?>
        <div class="derma-did-you-mean" id="dermaDidYouMean">
            Did you mean: <button type="button" class="derma-link-btn" data-query="<?= e($searchRes['did_you_mean']) ?>"><?= e($searchRes['did_you_mean']) ?></button>?
        </div>
    <?php else: ?>
        <div class="derma-did-you-mean hidden" id="dermaDidYouMean"></div>
    <?php endif; ?>

    <div class="derma-results" id="dermaResults">
        <?php if (!$searchRes['results']): ?>
            <div class="derma-empty">
                <h3>No matching skin disease descriptions found</h3>
                <p>Try searching simpler keywords like <em>itchy</em>, <em>blisters</em>, <em>dry patches</em>, <em>fungal</em>, or pick a category above.</p>
            </div>
        <?php else: ?>
            <?php foreach ($searchRes['results'] as $d): ?>
                <article class="derma-result-card" data-slug="<?= e($d['slug']) ?>">
                    <div class="derma-result-crumb">
                        <span>DermaSearch</span> &rsaquo;
                        <span><?= e($d['category']) ?></span> &rsaquo;
                        <span><?= e($d['medical_name']) ?></span>
                    </div>
                    <div class="derma-result-head">
                        <h3 class="derma-result-title"><?= e($d['name']) ?></h3>
                        <div class="derma-badges">
                            <span class="derma-badge <?= $d['severity'] === 'Needs Prompt Check' ? 'badge-urgent' : 'badge-info' ?>"><?= e($d['severity']) ?></span>
                            <span class="derma-badge <?= $d['contagious'] ? 'badge-warn' : 'badge-safe' ?>"><?= $d['contagious'] ? 'Contagious' : 'Non-contagious' ?></span>
                        </div>
                    </div>
                    <p class="derma-result-summary"><?= e($d['summary']) ?></p>
                    <p class="derma-result-desc"><?= e($d['description']) ?></p>

                    <div class="derma-meta-box">
                        <div><strong>Looks like:</strong> <?= e($d['appearance']) ?></div>
                        <div><strong>Common areas:</strong> <?= e(implode(', ', $d['common_areas'])) ?></div>
                    </div>

                    <div class="derma-symptom-tags">
                        <?php foreach ($d['symptoms'] as $sym): ?>
                            <span class="derma-sym-tag"><?= e($sym) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <details class="derma-details">
                        <summary>View triggers, self-care &amp; when to see a dermatologist</summary>
                        <div class="derma-details-body">
                            <p><strong>Common triggers:</strong> <?= e(implode(', ', $d['triggers'])) ?></p>
                            <p><strong>General skin care:</strong> <?= e($d['care_tips']) ?></p>
                            <p><strong>When to see a doctor:</strong> <?= e($d['see_doctor']) ?></p>
                            <button type="button" class="btn btn-small btn-light derma-prefill-btn" data-condition="<?= e($d['name']) ?>">Log this in New Screening</button>
                        </div>
                    </details>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <p class="hint derma-disclaimer">Educational reference only &mdash; DermaSearch describes common skin conditions and does not replace an in-person dermatologist diagnosis.</p>
</section>

<div class="fb-dash-grid">
    <aside class="card">
        <div class="fb-card-head">
            <h2>Intro &amp; Account</h2>
        </div>
        <div class="kv"><span>ID Number</span><span><?= e($user['id_number']) ?></span></div>
        <div class="kv"><span>Username</span><span><?= e($user['username']) ?></span></div>
        <div class="kv"><span>Email</span><span><?= e($user['email']) ?></span></div>
        <div class="kv"><span>Contact Number</span><span><?= e($contact ?? 'unavailable') ?></span></div>
        <div class="kv"><span>Skin Type</span><span><?= e($user['skin_type']) ?></span></div>
        <div class="kv"><span>Known Allergies</span><span><?= e($allergies) ?></span></div>
        <div class="kv"><span>Last Check-up</span><span><?= e($lastCheck) ?></span></div>
    </aside>

    <div class="fb-dash-main">
        <section class="card" id="newScreeningCard">
            <div class="fb-card-head">
                <h2>New skin screening</h2>
            </div>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <?= select_field('duration', 'How long have you had it?', true, $errors, DURATIONS) ?>
                <?= input_field('itch_level', 'Itch level (1 to 10)', true, $errors, 'number', ['placeholder' => '1 to 10', 'min' => '1', 'max' => '10']) ?>
                <div class="field">
                    <label for="description">Describe what you see and feel<span class="req">*</span></label>
                    <textarea id="description" name="description" placeholder="Describe what you see, where it is, and how it feels..." maxlength="1000" rows="4"><?= e(post_str('description')) ?></textarea>
                    <div class="field-error" id="err_description"><?= e($errors['description'] ?? '') ?></div>
                </div>
                <button type="submit" class="btn">Submit screening</button>
            </form>
        </section>

        <section class="card">
            <div class="fb-card-head">
                <h2>My screening history</h2>
                <span class="fb-pill"><?= count($rows) ?> record<?= count($rows) === 1 ? '' : 's' ?></span>
            </div>
            <?php if (!$rows): ?>
                <p class="card-sub">No screenings submitted yet.</p>
            <?php else: ?>
                <div class="feed-list">
                    <?php foreach ($rows as $r): ?>
                        <article class="feed-item">
                            <div class="feed-item-top">
                                <span class="feed-meta">#<?= (int)$r['id'] ?> &middot; <?= e($r['created_at']) ?> &middot; <?= e($r['duration']) ?></span>
                                <span class="feed-itch">Itch <?= (int)$r['itch_level'] ?>/10</span>
                            </div>
                            <p class="feed-body"><?= e($r['description']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php page_end(['derma-search.js']); ?>
