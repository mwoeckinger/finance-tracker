<?php

namespace Services;

use Model\BaseObject;
use Model\User;
use Repository\Impl\UserManager_mysqlpdo as UserManager;

class AuthenticationService extends BaseObject {

    /**
     * Authentifiziert den Benutzer via Username & Passwort
     */
    public static function authenticate(string $userName, string $password): bool {
        $user = UserManager::getByUserName($userName);

        if ($user !== null && password_verify($password, $user->getPasswordHash())) {
            $_SESSION['user'] = $user->getId();
            return true;
        }

        self::signOut();
        return false;
    }

    /**
     * Registriert einen neuen Benutzer (wenn Username noch nicht vergeben)
     */
    public static function register(string $userName, string $password, string $firstName, string $lastName): bool {
        // Benutzer bereits vorhanden?
        if (UserManager::getByUserName($userName) !== null) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $newUser = new User(
            id: 0, // wird von DB gesetzt
            userName: $userName,
            passwordHash: $hash,
            firstName: $firstName,
            lastName: $lastName,
            role: 'user',
            image: null
        );


        return UserManager::create($newUser);
    }

    public static function signOut(): void {
        unset($_SESSION['user']);
    }

    public static function isAuthenticated(): bool {
        return isset($_SESSION['user']);
    }

    public static function getAuthenticatedUser(): ?User {
        return self::isAuthenticated()
            ? UserManager::getById($_SESSION['user'])
            : null;
    }

    public static function isEnabled(string $username) : bool
    {

        $user = UserManager::getByUserName($username);
        if ($user === null) {
            return false;
        }
        return $user->isEnabled();
    }

}