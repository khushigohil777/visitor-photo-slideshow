<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
$stmt = $pdo->query("SELECT p.id, p.filename, v.full_name FROM photos p INNER JOIN visitors v ON v.id = p.visitor_id WHERE p.display_status = 'approved' AND p.consent_status = 1 ORDER BY p.created_at ASC");
$photos = [];
foreach ($stmt->fetchAll() as $row) {
    $photos[] = ['id'=>(int)$row['id'], 'filename'=>$row['filename'], 'visitor_name'=>$row['full_name']];
}
echo json_encode(['photos'=>$photos], JSON_UNESCAPED_SLASHES);