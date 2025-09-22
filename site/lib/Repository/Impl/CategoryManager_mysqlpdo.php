<?php

namespace Repository\Impl;
use Repository\iCategoryManager;

use Model\Category;
use PDO;

class CategoryManager_mysqlpdo implements iCategoryManager {

    private static ?\PDO $connection = null;

    private static function getConnection(): PDO {
        if (!isset(self::$connection)) {
            $dsn = "mysql:host=db;dbname=db;charset=utf8";
            self::$connection = new PDO($dsn, "db", "db", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        }
        return self::$connection;
    }

    private static function query(string $query, array $params = []): \PDOStatement {
        $stmt = self::getConnection()->prepare($query);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param, is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt;
    }

    public static function getAll(): array {
        $result = [];

        $stmt = self::query("SELECT id, name FROM categories");
        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $result[] = new Category($row->id, $row->name);
        }
        $stmt->closeCursor();

        return $result;
    }

    public static function getById(int $id): ?Category {
        $stmt = self::query("SELECT id, name FROM categories WHERE id = ?", [$id]);

        $cat = null;
        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $cat = new Category($row->id, $row->name);
        }
        $stmt->closeCursor();

        return $cat;
    }

    public static function getForBooking(int $bookingId): array {
        $result = [];

        $stmt = self::query(
            "SELECT c.id, c.name
             FROM categories c
             JOIN booking_categories bc ON bc.categoryId = c.id
             WHERE bc.bookingId = ?",
            [$bookingId]
        );

        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $result[] = new Category($row->id, $row->name);
        }
        $stmt->closeCursor();

        return $result;
    }

    public static function assignToBooking(int $bookingId, array $categoryIds): void {
        $con = self::getConnection();
        $con->beginTransaction();
        try {
            // Erst alle bisherigen Zuordnungen löschen
            self::query("DELETE FROM booking_categories WHERE bookingId = ?", [$bookingId]);

            // Neue Einträge einfügen
            foreach ($categoryIds as $catId) {
                self::query(
                    "INSERT INTO booking_categories (bookingId, categoryId) VALUES (?, ?)",
                    [$bookingId, $catId]
                );
            }

            $con->commit();
        } catch (\Exception $e) {
            $con->rollBack();
            throw $e;
        }
    }

    public static function clearBookingCategories(int $bookingId)
    {
        $stmt = self::query("DELETE FROM booking_categories WHERE bookingId = ?", [$bookingId]);
        $stmt->closeCursor();
    }

    public static function exists(string $name): bool
    {
        $stmt = self::query("SELECT COUNT(*) as count FROM categories WHERE name = ?", [$name]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        return $row->count > 0;
    }

    public static function create(string $name): bool
    {
        try {
            $stmt = self::query("INSERT INTO categories (name) VALUES (?)", [$name]);
            $stmt->closeCursor();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function existsById(int $categoryId) : bool
    {
        $stmt = self::query("SELECT COUNT(*) as count FROM categories WHERE id = ?", [$categoryId]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        return $row->count > 0;
    }

    public static function delete(int $categoryId)
    {
        try {
            $stmt = self::query("DELETE FROM categories WHERE id = ?", [$categoryId]);
            $stmt->closeCursor();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}