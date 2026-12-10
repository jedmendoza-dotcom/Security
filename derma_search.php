<?php
/**
 * derma_search.php - Authenticated JSON endpoint for live Google-style dermatology search.
 */
require __DIR__ . '/php/bootstrap.php';
send_no_cache_headers();

$user = current_user();
if (!$user || auto_logout_is_expired()) {
    http_response_code(403);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$q   = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$cat = is_string($_GET['cat'] ?? null) ? $_GET['cat'] : '';

$data = derma_search($q, $cat, 40);
$data['categories'] = DERMA_CATEGORIES;

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($data, JSON_UNESCAPED_UNICODE);
