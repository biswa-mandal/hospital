<?php
$localConfigPath = __DIR__ . '/../config.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];

return [
    'client_id' => getenv('GOOGLE_CLIENT_ID') ?: ($localConfig['google_client_id'] ?? ''),
    'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: ($localConfig['google_client_secret'] ?? ''),
    'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/hospital/pages/google_auth.php',
];
