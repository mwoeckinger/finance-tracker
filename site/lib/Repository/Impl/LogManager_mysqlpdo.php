<?php

namespace Repository\Impl;

use Controller;
use Repository\iLogManager;
use Services\AuthenticationService;
use PDO;

class LogManager_mysqlpdo implements iLogManager {

    private static ?PDO $connection = null;

    private static function getConnection(): PDO {
        if (!self::$connection) {
            $dsn = "mysql:host=db;dbname=db;charset=utf8";
            self::$connection = new PDO($dsn, "db", "db", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        }
        return self::$connection;
    }

    public static function log(mixed $meta = null): void {
        if (is_array($meta)) {
            $meta = json_encode($meta);
        }

        if (isset($_REQUEST[Controller::ACTION])){
            $action = $_REQUEST[Controller::ACTION];
            $request = "POST";
        } else {
            $action = 'getView';
            $request = "GET";
            $meta = $_REQUEST['view'] ?? $meta;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $timestamp = date('Y-m-d H:i:s');

        //User-ID ermitteln
        $userID = $_SESSION['user'] ?? null;
        $stmt = self::getConnection()->prepare("
        INSERT INTO user_logs (timestamp, ip, user_id, request_method, action, meta)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
        $stmt->execute([$timestamp, $ip, $userID, $request, $action, ($meta ? $meta : '')]);
    }

    public static function countAll() : int
    {
        $stmt = self::getConnection()->query("SELECT COUNT(*) FROM user_logs");
        $count = $stmt->fetchColumn();
        $stmt->closeCursor();
        return $count;
    }

    public static function getLogsPaginated(int $offset, int $limit): array {
        $sql = "
        SELECT l.timestamp, l.action, u.username, l.meta
        FROM user_logs l
        LEFT JOIN users u ON l.user_id = u.id
        ORDER BY l.timestamp DESC
        LIMIT :limit OFFSET :offset
    ";
        $stmt = self::getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}