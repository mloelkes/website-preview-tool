<?php

require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/Analyzer.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::json(['message' => 'Method not allowed'], 405);
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data) || empty($data['url'])) {
    Response::json(['message' => 'URL is required'], 400);
}

try {
    $analyzer = new Analyzer();
    $result = $analyzer->analyze($data['url']);

    Response::json($result);
} catch (InvalidArgumentException $e) {
    Response::json(['message' => $e->getMessage()], 400);
} catch (RuntimeException $e) {
    Response::json(['message' => $e->getMessage()], 500);
} catch (Throwable $e) {
    Response::json(['message' => 'Unexpected server error'], 500);
}