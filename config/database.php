<?php
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $f = __DIR__.'/../.env';
    $env = is_file($f) ? parse_ini_file($f, false, INI_SCANNER_RAW) : [];
    $g = fn($k,$d) => getenv($k) !== false ? getenv($k) : ($env[$k] ?? $d);
    return $pdo = new PDO(
        "mysql:host={$g('DB_HOST','127.0.0.1')};port={$g('DB_PORT','3306')};dbname={$g('DB_NAME','nexora')};charset=utf8mb4",
        $g('DB_USERNAME',$g('DB_USER','root')), $g('DB_PASSWORD',$g('DB_PASS','')),
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
}
