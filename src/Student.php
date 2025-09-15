<?php

namespace Ivan\N10;

class Student
{
    private string $firstName;
    private string $lastName;
    private array $grades;

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->grades = [];
    }

    public function addGrade(float $grade): void
    {
        $this->grades[] = $grade;
    }

    public function getAverage(): float
    {
        if (count($this->grades) === 0) {
            return 0.0; // Если нет оценок, возвращаем 0
        }
        return array_sum($this->grades) / count($this->grades);
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }
}
