<?php

namespace Repository;
use Model\Category;

interface iCategoryManager {

    public static function getAll(): array;

    public static function getById(int $id): ?Category;

    public static function getForBooking(int $bookingId): array;

    public static function assignToBooking(int $bookingId, array $categoryIds): void;
}