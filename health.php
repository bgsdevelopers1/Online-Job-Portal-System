<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once __DIR__ . '/includes/D1Client.php';

try {
    $d1 = new D1Client();
    if ($d1->ping()) {
        http_response_code(200);
        echo json_encode([
            'status'   => 'ok',
            'database' => 'connected',
        ]);
        exit;
    }
    throw new RuntimeException('D1 ping returned false');
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode([
        'status'   => 'error',
        'database' => 'disconnected',
    ]);
    exit;
}
