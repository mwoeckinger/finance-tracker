<?php
namespace Model;

class Booking extends Entity {
    private int $userId;
    private \DateTime $bookingDate;
    private float $amount;
    private string $description;
    private bool $deleted;
    private array $categories = [];


    public function __construct(
        int $id,
        int $userId,
        \DateTime $bookingDate,
        float $amount,
        string $description,
        bool $deleted = false
    ) {
        parent::__construct($id);
        $this->userId = $userId;
        $this->bookingDate = $bookingDate;
        $this->amount = $amount;
        $this->description = $description;
        $this->deleted = $deleted;
    }

    public function getUserId(): int { return $this->userId; }
    public function getBookingDate(): \DateTime { return $this->bookingDate; }
    public function getAmount(): float { return $this->amount; }
    public function getDescription(): string { return $this->description; }
    public function isActive(): bool { return !$this->deleted; }

    public function getCategories(): array { return $this->categories; }
    public function setCategories(array $categories): void {
        $this->categories = $categories;
    }

    public function setAmount(float|int $amount): void
    {
        if (is_int($amount)) {
            $this->amount = (float)$amount;
        } elseif (is_float($amount)) {
            $this->amount = $amount;
        } else {
            throw new \InvalidArgumentException('Amount must be a float or int.');
        }
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}