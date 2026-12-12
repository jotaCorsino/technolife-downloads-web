<?php

declare(strict_types=1);

// Publication of this public-only aggregate is an independent environment gate.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function metricResponse(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    exit;
}

$identity = ['schemaVersion' => 1, 'moduleId' => 'downloads', 'metricId' => 'links.available'];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    metricResponse(405, $identity + ['state' => 'unavailable', 'value' => null]);
}
if (getenv('TECHNOLIFE_LINKS_METRIC_ENABLED') !== '1') {
    metricResponse(403, $identity + ['state' => 'forbidden', 'value' => null]);
}

define('TECHNOLIFE_LINKS_METRIC_REQUEST', true);
require __DIR__ . '/index.php';
if ($loadFailed) {
    metricResponse(503, $identity + ['state' => 'unavailable', 'value' => null]);
}
$collectedAt = gmdate('Y-m-d\\TH:i:s\\Z');
metricResponse(200, $identity + [
    'state' => $total === 0 ? 'empty' : 'ok',
    'value' => $total,
    'unit' => 'files',
    'period' => ['instant' => $collectedAt, 'timezone' => 'UTC'],
    'collectedAt' => $collectedAt,
    'sourceRevision' => 'git-blob:afaec68c6c3381815509a4ab2183873f8cf9dd70',
    'scope' => 'public-catalog',
    'destination' => '/links/',
]);
