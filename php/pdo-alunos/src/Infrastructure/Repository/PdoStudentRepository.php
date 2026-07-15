<?php

namespace CursoPDO\Infrastructure\Repository;

use CursoPDO\Domain\Model\Phone;
use CursoPDO\Domain\Model\Student;
use CursoPDO\Domain\Repository\StudentRepository;
use PDO;

class PdoStudentRepository implements StudentRepository
{
    private PDO $connection;
    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function allStudents(): array
    {
        $sqlQuery = 'SELECT * FROM students;';
        $statement = $this->connection->query($sqlQuery);

        return $this->hydrateStudentList($statement);
    }

    public function studentsBirthAt(\DateTimeInterface $birthDate): array
    {
        $sqlQuery = 'SELECT * FROM students WHERE birth_date = ?;';
        $statement = $this->connection->prepare($sqlQuery);
        $statement->bindValue(1, $birthDate->format('Y-m-d'));
        $statement->execute();

        return $this->hydrateStudentList($statement);
    }

    private function hydrateStudentList(\PDOStatement $statement): array
    {
        $studentDataList = $statement->fetchAll();
        $studentList = [];

        foreach ($studentDataList as $studentData) {
            $studentList[] = new Student(
                $studentData['id'],
                $studentData['name'],
                new \DateTimeImmutable($studentData['birth_date'])
            );
        }
        return $studentList;
    }

    public function save(Student $student): bool
    {
        if ($student->id() === null) {
            return $this->insert($student);
        }
        return $this->update($student);
    }

    private function insert(Student $student): bool
    {
        $insertQuery = "INSERT INTO students (id, name, birth_date) VALUES (:id, :name, :birth_date);";
        $statement = $this->connection->prepare($insertQuery);
        if ($statement === false) {
            throw new \RuntimeException($this->connection->errorInfo()[2]);
        }

        $sucess = $statement->execute([
            ':name' => $student->name(),
            ':birth_date' => $student->birthDate()->format('Y-m-d'),
        ]);

        if ($sucess) {
            $student->defineId($this->connection->lastInsertId());
        }

        return $sucess;
    }

    private function update(Student $student)
    {
        $updateQuery = 'UPDATE students SET name = :name, birth_date = :birth_date WHERE id = :id;';
        $statement = $this->connection->prepare($updateQuery);
        $statement->bindValue(':name', $student->name());
        $statement->bindValue(':birth_date', $student->birthDate()->format('Y-m-d'));

        return $statement->execute();
    }

    public function remove(Student $student): bool
    {
        $statement = $this->connection->prepare('DELETE from students WHERE id = :id;');
        $statement->bindValue(':id', $student->id(), PDO::PARAM_INT);

        return $statement->execute();
    }

    public function updatePhoneNumber(Phone $phone, int $studentId) {
        $updateQuery = 'UPDATE phones SET area_code = :area_code, number = :number WHERE id = :id AND student_id = :student_id;';
        $statement = $this->connection->prepare($updateQuery);
        $statement->bindValue(':area_code', $phone->areaCode());
        $statement->bindValue(':number', $phone->number());
        $statement->bindValue(':id', $phone->id());
        $statement->bindValue(':student_id', $studentId);

        return $statement->execute();
    }

    public function studentsWithPhones(): array
    {
        $sqlQuery = "SELECT s.id as student_id, s.name, s.birth_date, p.id as phone_id, p.area_code, p.number 
        FROM students s
        JOIN phones p ON p.student_id = s.id;";

        $statement = $this->connection->query($sqlQuery);
        $result = $statement->fetchAll();
        $studentList = [];

        foreach ($result as $row) {
            if (!array_key_exists($row['student_id'], $studentList)) {
               $studentList[$row['student_id']] = new Student($row['student_id'],$row ['name'], new \DateTimeImmutable($row['birth_date']));
            } 
                $phone = new Phone($row['phone_id'], $row['area_code'], $row['number']);
                $studentList[$row['student_id']]->addPhone($phone);
        }
        return $studentList;
    }
}
