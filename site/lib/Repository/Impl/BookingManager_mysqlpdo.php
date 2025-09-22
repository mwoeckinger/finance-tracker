<?php

namespace Repository\Impl;
use Repository\iBookingManager;

use Model\Booking;
use PDO;

class BookingManager_mysqlpdo implements iBookingManager {

    private static PDO $connection;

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

    public static function getByUserId(int $userId): array {
        $result = [];

        $stmt = self::query(
            "SELECT id, userId, amount, bookingDate, description, deleted
             FROM bookings 
             WHERE userId = ? AND deleted = 0 
             ORDER BY bookingDate DESC",
            [$userId]
        );

        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $result[] = new Booking(
                $row->id,
                $row->userId,
                new \DateTime($row->bookingDate),
                $row->amount,
                $row->description,
                (bool)$row->deleted
            );
        }

        $stmt->closeCursor();
        return $result;
    }

    public static function getById(int $bookingId): ?Booking {
        $stmt = self::query(
            "SELECT id, userId, amount, bookingDate, description, deleted 
             FROM bookings 
             WHERE id = ?",
            [$bookingId]
        );

        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        if (!$row) return null;

        return new Booking(
            $row->id,
            $row->userId,
            new \DateTime($row->bookingDate), // Umwandlung
            $row->amount,
            $row->description,
            (bool)$row->deleted
        );
    }

    public static function create(Booking $booking): bool {
        try {
            $con = self::getConnection();
            $stmt = $con->prepare(
                "INSERT INTO bookings (userId, amount, bookingDate, description, deleted) 
             VALUES (?, ?, ?, ?, 0)"
            );
            $stmt->execute([
                $booking->getUserId(),
                $booking->getAmount(),
                $booking->getBookingDate()->format('Y-m-d H:i:s'),
                $booking->getDescription()
            ]);
            $booking->setId((int)$con->lastInsertId());
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function update(Booking $booking): bool {
        try {
            self::query(
                "UPDATE bookings 
             SET amount = ?, bookingDate = ?, description = ?, deleted = ? 
             WHERE id = ?",
                [
                    $booking->getAmount(),
                    $booking->getBookingDate()->format('Y-m-d H:i:s'), // ✨ format notwendig!
                    $booking->getDescription(),
                    $booking->isActive() ? 0 : 1,
                    $booking->getId()
                ]
            );
            return true;
        } catch (\Exception $e) {

            return false;
        }
    }

    public static function softDelete(int $bookingId): bool {
        self::query(
            "UPDATE bookings 
             SET deleted = 1 
             WHERE id = ?",
            [$bookingId]
        );

        return true;
    }

    public static function countFilteredBookings(int $userId, array $categoryIds, string $search): int {
        $params = [$userId];
        $whereClauses = ['b.userId = ? AND b.deleted = 0'];
        $joins = '';

        if (!empty($categoryIds)) {
            $joins .= ' INNER JOIN booking_categories bc ON bc.bookingId = b.id';
            $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
            $whereClauses[] = "bc.categoryId IN ($placeholders)";
            $params = array_merge($params, $categoryIds);
        }

        if (!empty($search)) {
            $whereClauses[] = 'b.description LIKE ?';
            $params[] = '%' . $search . '%';
        }

        $whereSql = implode(' AND ', $whereClauses);
        $sql = "SELECT COUNT(DISTINCT b.id) AS total FROM bookings b $joins WHERE $whereSql";

        $stmt = self::query($sql, $params);
        $row = $stmt->fetch(\PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $row ? (int)$row->total : 0;
    }
    public static function getFilteredBookings(
        int $userId,
        array $categoryIds = [],
        string $search = '',
        int $limit = 20,
        int $offset = 0,
        ?string $fromDate = null,
        ?string $toDate = null
    ): array {
        $params = [$userId];
        $whereClauses = ['b.userId = ? AND b.deleted = 0'];
        $joins = '';

        // Kategorien (optional)
        if (!empty($categoryIds)) {
            $joins .= ' INNER JOIN booking_categories bc ON bc.bookingId = b.id';
            $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
            $whereClauses[] = "bc.categoryId IN ($placeholders)";
            $params = array_merge($params, $categoryIds);
        }

        // Beschreibungssuche (optional)
        if (!empty(trim($search))) {
            $whereClauses[] = 'b.description LIKE ?';
            $params[] = '%' . trim($search) . '%';
        }

        // Zeitraumfilter (optional)
        if (!empty($fromDate) && !empty($toDate)) {
            $whereClauses[] = 'DATE(b.bookingDate) BETWEEN ? AND ?';
            $params[] = $fromDate;
            $params[] = $toDate;
        }

        $whereSql = implode(' AND ', $whereClauses);

        $sql = "
        SELECT DISTINCT b.id, b.userId, b.amount, b.bookingDate, b.description, b.deleted
        FROM bookings b
        $joins
        WHERE $whereSql
        ORDER BY b.bookingDate DESC
        LIMIT ? OFFSET ?
    ";

        $params[] = $limit;
        $params[] = $offset;

        $stmt = self::query($sql, $params);
        $result = [];

        while ($row = $stmt->fetch(\PDO::FETCH_OBJ)) {
            $booking = new Booking(
                $row->id,
                $row->userId,
                new \DateTime($row->bookingDate),
                $row->amount,
                $row->description,
                (bool)$row->deleted
            );
            $booking->setCategories(CategoryManager_mysqlpdo::getForBooking($booking->getId()));
            $result[] = $booking;
        }

        $stmt->closeCursor();
        return $result;
    }

    public static function getCategorySumsForMonth(int $userId, ?int $year, ?int $month): array {
        $params = [$userId, $year];
        $monthFilter = '';

        if ($month >= 1 && $month <= 12 && $year !== null) {
            $monthFilter = 'AND MONTH(b.bookingDate) = ?';
            $params[] = $month;
        }

        $stmt = self::query("
        SELECT c.name, SUM(b.amount) AS total
        FROM bookings b
        JOIN booking_categories bc ON b.id = bc.bookingId
        JOIN categories c ON c.id = bc.categoryId
        WHERE b.userId = ? 
          AND b.deleted = 0
          AND YEAR(b.bookingDate) = ?
          $monthFilter
        GROUP BY c.name
        ORDER BY total DESC
    ", $params);

        $result = [];
        while ($row = $stmt->fetch(\PDO::FETCH_OBJ)) {
            $result[$row->name] = (float)$row->total;
        }

        $stmt->closeCursor();
        return $result;
    }
    public static function getMonthlySummary(int $userId, int $fromMonth, int $toMonth, int $fromYear, int $toYear): array {
        $params = [$userId];

        // Start- und Enddatum erzeugen
        $startDate = sprintf('%04d-%02d-01', $fromYear, $fromMonth);
        $endDate = sprintf('%04d-%02d-01', $toYear, $toMonth);

        // Einen Monat weitergehen für exklusives Enddatum
        $end = new \DateTime($endDate);
        $end->modify('first day of next month');

        $sql = "
        SELECT 
            DATE_FORMAT(bookingDate, '%Y-%m') AS month,
            SUM(CASE WHEN amount >= 0 THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN amount < 0 THEN amount ELSE 0 END) AS expenses
        FROM bookings
        WHERE userId = ?
          AND deleted = 0
          AND bookingDate >= ?
          AND bookingDate < ?
        GROUP BY month
        ORDER BY month
    ";

        $params[] = $startDate;
        $params[] = $end->format('Y-m-d');

        $stmt = self::query($sql, $params);

        $summary = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $summary[$row['month']] = [
                'income' => (float)$row['income'],
                'expenses' => abs((float)$row['expenses']),
                'balance' => (float)$row['income'] + (float)$row['expenses']
            ];
        }

        $stmt->closeCursor();
        return $summary;
    }

    public static function getTotalSums(int $userId): array {
        $stmt = self::query("
        SELECT 
            SUM(CASE WHEN amount > 0 THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN amount < 0 THEN amount ELSE 0 END) AS expenses
        FROM bookings
        WHERE userId = ? AND deleted = 0
    ", [$userId]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return [
            'income' => (float)($row['income'] ?? 0),
            'expenses' => abs((float)($row['expenses'] ?? 0)),
            'balance' => (float)($row['income'] ?? 0) + (float)($row['expenses'] ?? 0)
        ];
    }

    public static function getTotalCount(int $userId): int {
        $stmt = self::query("
        SELECT COUNT(*) 
        FROM bookings 
        WHERE userId = ? AND deleted = 0
    ", [$userId]);

        return (int)$stmt->fetchColumn();
    }

    public static function getLatest(int $userId, int $count = 5): array {
        $count = max(1, (int)$count); // Sicherheit gegen 0 oder negatives Limit
        $stmt = self::query("
        SELECT id, userId, amount, bookingDate, description, deleted
        FROM bookings 
        WHERE userId = ? AND deleted = 0 
        ORDER BY bookingDate DESC 
        LIMIT $count
    ", [$userId]);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $result[] = new \Model\Booking(
                $row->id,
                $row->userId,
                new \DateTime($row->bookingDate),
                $row->amount,
                $row->description,
                (bool)$row->deleted
            );
        }

        $stmt->closeCursor();
        return $result;
    }

    public static function getAvailableMonthsForYear(int $userId, int $year): array {
        $stmt = self::query("
        SELECT DISTINCT MONTH(bookingDate) AS month
        FROM bookings
        WHERE userId = ? AND deleted = 0 AND YEAR(bookingDate) = ?
        ORDER BY month
    ", [$userId, $year]);

        $months = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $months[] = (int)$row['month'];
        }
        $stmt->closeCursor();
        return $months;
    }

    public static function getAvailableYears(int $userId) : array
    {
        $stmt = self::query("
        SELECT DISTINCT YEAR(bookingDate) AS year
        FROM bookings
        WHERE userId = ? AND deleted = 0
        ORDER BY year DESC", [$userId]);
        $years = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $years[] = (int)$row['year'];
        }
        $stmt->closeCursor();
        return $years;
    }


    public static function getTopUsers(int $limit): array {
        $sql = "
        SELECT u.username AS user, COUNT(b.id) AS count
        FROM bookings b
        JOIN users u ON b.userId = u.id
        GROUP BY u.username
        ORDER BY count DESC
        LIMIT :limit
    ";
        $stmt = self::getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countAll() : int
    {
        $stmt = self::query("SELECT COUNT(*) FROM bookings WHERE deleted = 0");
        $count = $stmt->fetchColumn();
        $stmt->closeCursor();
        return (int)$count;
    }
}