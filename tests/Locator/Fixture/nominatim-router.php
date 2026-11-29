<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli-server' || getenv('LOCATING_TEST_FIXTURE') !== '1' || !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    return;
}
header('Content-Type: application/json');
$address = ['house_number' => '12', 'road' => 'Main', 'city' => 'Houston', 'state' => 'TX', 'postcode' => '77001', 'country_code' => 'us', 'unit' => '0'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
switch ($path) {
    case '/':
        echo '{}';
        break;
    case '/search':
        echo json_encode([['lat' => '29.76', 'lon' => '-95.36', 'address' => $address]], JSON_THROW_ON_ERROR);
        break;
    case '/reverse':
        echo json_encode(['address' => $address], JSON_THROW_ON_ERROR);
        break;
    default:
        http_response_code(404);
        echo '{}';
}
