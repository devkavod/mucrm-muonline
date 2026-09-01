<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

MUCRM\engine\core\kernel::boot(dirname(__DIR__));

$token = csrf_token();
$formToken = '';

if (preg_match('/name="_token" value="([^"]+)"/', csrf(), $m)) {
    $formToken = $m[1];
}

$sessionToken = MUCRM\engine\support\session::token();

$checks = [
    'token_not_empty'        => $token !== '',
    'csrf_helper_matches'    => hash_equals($sessionToken, $formToken),
    'validate_token_ok'      => MUCRM\engine\support\session::validate_token($token),
    'validate_empty_fails'   => !MUCRM\engine\support\session::validate_token(''),
    'validate_wrong_fails'   => !MUCRM\engine\support\session::validate_token('invalid'),
    'no_legacy_csrf_key'     => !isset($_SESSION['_csrf_token']),
];

foreach ($checks as $name => $ok) {
    echo ($ok ? 'OK' : 'FAIL') . "  {$name}\n";
}

exit(array_filter($checks, static fn ($v) => !$v) ? 1 : 0);
