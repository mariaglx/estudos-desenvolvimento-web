<?php

namespace CursoPdo\Domain\Repository;

use CursoPDO\Domain\Model\Phone;
use CursoPDO\Domain\Model\Student;

interface StudentRepository {
    public function allStudents(): array;
    public function studentsWithPhones(): array;
    public function studentsBirthAt(\DateTimeInterface $birthDate): array;
    public function updatePhoneNumber(Phone $phone, int $studentId);
    public function save(Student $student): bool;
    public function remove(Student $student): bool;
}