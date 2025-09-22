<?php

namespace Repository;
use Model\User;


interface iUserManager {

    public static function getByUsername(string $userName): ?User;

    public static function getById(int $userId): ?User;

    public static function create(User $user): bool;

    public static function update(User $user): bool;

    public static function delete(int $userId): bool;

}