<?php

namespace Repository\Impl;

use Repository\iUserManager;
use Model\User;
use PDO;
use Services\AuthenticationService;

class UserManager_mysqlpdo implements iUserManager
{

    private static ?\PDO $_connection = null;

    private static function getConnection(): PDO {
        if (!isset(self::$_connection)) {
            $type = "mysql";
            $host = "db";
            $name = "db";
            $user = "db";
            $pass = "db";

            $dsn = "$type:host=$host;dbname=$name;charset=utf8;";
            self::$_connection = new PDO($dsn, $user, $pass);
        }

        return self::$_connection;
    }

    private static function query(PDO $connection, string $query, array $parameters = []): \PDOStatement {
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $connection->prepare($query);
        foreach ($parameters as $i => $param) {
            $type = is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($i + 1, $param, $type);
        }
        $stmt->execute();

        return $stmt;
    }

    private static function fetchObject(\PDOStatement $cursor) {
        return $cursor->fetchObject();
    }

    private static function close(\PDOStatement $cursor): void {
        $cursor->closeCursor();
    }

    private static function closeConnection(): void {
        self::$_connection = null;
    }

    public static function getByUsername(string $userName): ?User {
        $con = self::getConnection();
        $res = self::query($con,
            "SELECT * FROM users WHERE userName = ?",
            [$userName]
        );

        $user = null;
        if ($obj = self::fetchObject($res)) {
            $user = new User($obj->id, $obj->userName, $obj->passwordHash, $obj->firstName, $obj->lastName,
                $obj->role, $obj->image, $obj->isEnabled);
        }

        self::close($res);
        self::closeConnection();

        return $user;
    }

    public static function getById(int $userId): ?User {
        $con = self::getConnection();
        $res = self::query($con,
            "SELECT * FROM users WHERE id = ?",
            [$userId]
        );

        $user = null;
        if ($obj = self::fetchObject($res)) {
            $user = new User($obj->id, $obj->userName, $obj->passwordHash, $obj->firstName, $obj->lastName,
                $obj->role, $obj->image);
        }

        self::close($res);
        self::closeConnection();

        return $user;
    }

    public static function create(User $user): bool {
        $con = self::getConnection();

        try {
            self::query($con,
                "INSERT INTO users (userName, passwordHash, firstName, lastName, role, image) VALUES (?, ?, ?, ?, ?, ?)",
                [$user->getUserName(), $user->getPasswordHash(), $user->getFirstName(), $user->getLastName(),
                 $user->getRole(), $user->getImage()]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            self::closeConnection();
        }
    }

    public static function update(User $user): bool {
        $con = self::getConnection();

        try {
            self::query($con,
                "UPDATE users SET userName = ?, passwordHash = ?, firstName = ?, lastName = ?, role = ?, image = ? WHERE id = ?",
                [$user->getUserName(), $user->getPasswordHash(),
                 $user->getFirstName(), $user->getLastName(), $user->getRole(), $user->getImage(), $user->getId()]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            self::closeConnection();
        }
    }

    public static function delete(int $userId): bool {
        $con = self::getConnection();

        try {
            self::query($con,
                "DELETE FROM users WHERE id = ?",
                [$userId]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            self::closeConnection();
        }
    }

    public static function getAll(): array {
        if (AuthenticationService::getAuthenticatedUser()->getRole() !== "admin") {
            return [];
        }
        $con = self::getConnection();
        $res = self::query($con, "SELECT * FROM users");

        $users = [];
        while ($obj = self::fetchObject($res)) {
            $users[] = new User($obj->id, $obj->userName, $obj->passwordHash, $obj->firstName, $obj->lastName,
                $obj->role, $obj->image, $obj->isEnabled);
        }

        self::close($res);
        self::closeConnection();

        return $users;
    }

    public static function disable(int $userId) : bool
    {
        $con = self::getConnection();
        if ($userId === AuthenticationService::getAuthenticatedUser()->getId()) {
            return false; // Cannot disable the currently logged-in user
        }
        try {
            self::query($con,
                "UPDATE users SET isEnabled = 0 WHERE id = ?",
                [$userId]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            self::closeConnection();
        }
    }

    public static function enable(int $userId) : bool
    {
        $con = self::getConnection();

        try {
            self::query($con,
                "UPDATE users SET isEnabled = 1 WHERE id = ?",
                [$userId]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            self::closeConnection();
        }
    }
}