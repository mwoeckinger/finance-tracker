<?php

namespace Model;

use Model\Entity;

class User extends Entity {

    private string $userName;
    private string $passwordHash;
    private string $firstName;
    private string $lastName;
    private string $role;
    private ?string $image;
    private bool $isEnabled = true;

    public function __construct(
        int $id,
        string $userName,
        string $passwordHash,
        string $firstName,
        string $lastName,
        string $role = 'user',
        ?string $image = null,
        bool $isEnabled = true
    ) {
        parent::__construct($id);
        $this->userName = $userName;
        $this->passwordHash = $passwordHash;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->role = $role;
        $this->image = $image;
        $this->isEnabled = $isEnabled;
    }

    public function getUserName(): string {
        return $this->userName;
    }

    public function getPasswordHash(): string {
        return $this->passwordHash;
    }

    public function getFirstName(): string {
        return $this->firstName;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function setImage(string $fileName): void
    {
        if (empty($fileName)) {
            $this->image = null;
        } elseif (preg_match('/^[a-zA-Z0-9_\-\.]+$/', $fileName)) {
            $this->image = $fileName;
        } else {
            throw new \InvalidArgumentException('Invalid image file name.');
        }
    }

    public function setPasswordHash(string $hash) : void
    {
        if (empty($hash)) {
            throw new \InvalidArgumentException('Password hash cannot be empty.');
        }
        $this->passwordHash = $hash;
    }

    public function isEnabled(): bool {
        return $this->isEnabled;
    }

    public function setEnabled(bool $enabled): void {
        $this->isEnabled = $enabled;
    }

    public function setRole(string $string) : void
    {
        if ($string !== 'user' && $string !== 'admin') {
            throw new \InvalidArgumentException('Role must be either "user" or "admin".');
        }
        $this->role = $string;
    }

    public function setUserName(string $userName) : void
    {
        $this->userName = $userName;
    }

    public function setFirstName(string $firstName) : void
    {
        $this->firstName = $firstName;
    }

    public function setLastName(string $lastName) : void
    {
        $this->lastName = $lastName;
    }
}