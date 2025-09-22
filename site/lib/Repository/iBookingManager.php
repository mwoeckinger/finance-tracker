<?php

namespace Repository;
use Model\Booking;

interface iBookingManager {

    public static function getByUserId(int $userId): array;

    public static function getById(int $bookingId): ?Booking;

    public static function create(Booking $booking): bool;

    public static function softDelete(int $bookingId): bool;

    public static function update(Booking $booking): bool;

   // public static function getAll(): array;


    public static function getFilteredBookings(int $userId, array $categoryIds, string $search, int $limit, int $offset): array;

}