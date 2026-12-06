<?php
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || empty($data['code']) || empty($data['state'])) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Invalid payload']);
  exit;
}

$safeCode = preg_replace('/[^A-Z0-9-]/', '', strtoupper($data['code']));
$filename = __DIR__ . '/blockmon_data_' . $safeCode . '.json';
file_put_contents($filename, json_encode($data['state'], JSON_PRETTY_PRINT));

echo json_encode(['ok' => true, 'file' => basename($filename)]);
