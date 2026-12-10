<?php
/** Live "is this username free?" answer used while typing (js/validate.js). */
require __DIR__ . '/php/bootstrap.php';
header('Content-Type: application/json; charset=UTF-8');
$u = is_string($_GET['u'] ?? null) ? trim($_GET['u']) : '';
$err = validate_username($u);
if ($err !== null) {
    echo json_encode(['ok' => false, 'message' => $err]);
} elseif (find_user_by_username($u)) {
    echo json_encode(['ok' => false, 'message' => 'That username is already taken.']);
} else {
    echo json_encode(['ok' => true, 'message' => 'Username is available.']);
}
