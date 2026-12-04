<?php
final class WarehouseConnection
{
    public static function open(): PDO
    {
        if (!in_array('pgsql', PDO::getAvailableDrivers(), true)) {
            throw new RuntimeException('driver_missing');
        }
        $path = dirname(__DIR__) . '/config/warehouse.local.php';
        if (!is_file($path)) {
            throw new RuntimeException('config_missing');
        }
        $cfg = require $path;
        if (!is_array($cfg)) {
            throw new RuntimeException('config_invalid');
        }
        foreach (['host', 'port', 'dbname', 'user', 'password'] as $key) {
            if (!array_key_exists($key, $cfg)) {
                throw new RuntimeException('config_invalid');
            }
        }
        foreach (['host', 'dbname'] as $key) {
            if (!preg_match('/\A[A-Za-z0-9_.-]+\z/', (string)$cfg[$key])) {
                throw new RuntimeException('config_invalid');
            }
        }
        $port = filter_var($cfg['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        if ($port === false) {
            throw new RuntimeException('config_invalid');
        }
        $envPassword = getenv('FNB_WEB_PG_PASSWORD');
        $password = $envPassword !== false ? $envPassword : $cfg['password'];
        if ($password === 'CHANGE_ME') {
            throw new RuntimeException('password_missing');
        }
        $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;connect_timeout=5', $cfg['host'], $port, $cfg['dbname']);
        try {
            $pdo = new PDO($dsn, (string)$cfg['user'], (string)$password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec("SET TIME ZONE 'Asia/Ho_Chi_Minh'");
            $pdo->exec("SET statement_timeout = '5s'");
            return $pdo;
        } catch (PDOException $e) {
            throw new RuntimeException('connection_failed');
        }
    }
}
