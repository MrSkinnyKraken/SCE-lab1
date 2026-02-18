<?php

namespace src;
class Car
{
    private string $name;
    private ?int $year;

    public function __construct(string $name, int $year)
    {
        $this->name = $name;
        $this->year = $year;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setYear(int $year): void
    {
        $this->year = $year;
    }
}