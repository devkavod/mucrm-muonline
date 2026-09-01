<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

MUCRM\engine\core\kernel::boot(dirname(__DIR__));

$token   = csrf_token();
$session = session_name() . '=' . session_id();

$context = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => implode("\r\n", [
            'Content-Type: application/x-www-form-urlencoded',
            'Cookie: ' . $session,
        ]),
        'content' => http_build_query([
            '_token'   => $token,
            'username' => 'testuser',
            'upassword'=> 'testpass',
        ]),
        'ignore_errors' => true,
    ],
]);

$response = file_get_contents('http://localhost/website/?route=/register/store', false, $context);
$status   = $http_response_header[0] ?? 'unknown';

echo "Status: {$status}\n";
echo '419=' . (str_contains($status, '419') ? 'YES (FAIL)' : 'NO (OK)') . "\n";
echo 'body_has_expired=' . (str_contains((string) $response, 'SESSION EXPIRED') ? 'YES' : 'NO') . "\n";

$badContext = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => implode("\r\n", [
            'Content-Type: application/x-www-form-urlencoded',
            'Cookie: ' . $session,
        ]),
        'content' => http_build_query(['_token' => 'invalid-token']),
        'ignore_errors' => true,
    ],
]);

file_get_contents('http://localhost/website/?route=/register/store', false, $badContext);
$badStatus = $http_response_header[0] ?? 'unknown';

echo "Invalid token status: {$badStatus}\n";
echo 'invalid_is_419=' . (str_contains($badStatus, '419') ? 'YES (OK)' : 'NO (FAIL)') . "\n";
