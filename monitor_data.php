<?php
/** JSON for the dashboard. Admin only: when logged out or not admin it returns NOTHING (403, empty body). */
require __DIR__ . '/php/bootstrap.php';
require_admin_json();
header('Content-Type: application/json; charset=UTF-8');
echo json_encode(monitor_data(monitor_filters()), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
