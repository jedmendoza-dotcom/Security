<?php
/** "Stay logged in" button: verifies active session and refreshes the auto-logout timer. */
require __DIR__ . '/php/bootstrap.php';
require_user();
auto_logout_refresh();
header('X-Auto-Logout-Remaining: ' . auto_logout_remaining());
http_response_code(204);
