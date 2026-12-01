<?php
require __DIR__ . '/../../app/init.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!current_user()) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$query = trim((string) ($_GET['q'] ?? ''));
if (strlen($query) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Search must be 100 characters or fewer.']);
    exit;
}

$statement = $pdo->prepare('SELECT menu_id, name, description, price_per_plate FROM menus WHERE name LIKE ? OR description LIKE ? ORDER BY menu_id DESC LIMIT 50');
$term = '%' . $query . '%';
$statement->execute([$term, $term]);
echo json_encode([
    'menus' => $statement->fetchAll(),
    'can_manage' => is_admin(),
    'csrf_token' => csrf_token(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
