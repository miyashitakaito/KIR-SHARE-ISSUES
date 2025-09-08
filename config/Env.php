<?php
class Env {
    public const DB_HOST = 'db';       // Docker Compose の MySQLサービス名
    public const DB_NAME = 'php-app';
    public const DB_USER = 'user';
    public const DB_PASS = 'pass';

    public static function connect(): PDO {
        try {
            $dsn = 'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';charset=utf8mb4';
            return new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        } catch (PDOException $e) {
            die('DB接続エラー: ' . $e->getMessage());
        }
    }
}