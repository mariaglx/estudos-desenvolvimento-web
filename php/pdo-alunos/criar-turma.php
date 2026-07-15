<?php

use CursoPDO\Domain\Model\Student;
use CursoPDO\Infrastructure\Persistence\ConnectionCreator;
use CursoPDO\Infrastructure\Repository\PdoStudentRepository;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$studentRepository = new PdoStudentRepository($connection);


$connection->beginTransaction();

try {
    $aStudent = new Student(null, 'Vinicius Dias', new \DateTimeImmutable('1997-10-03'));
    $studentRepository->save($aStudent);

    $bStudent = new Student(null, 'Samira Lopes', new DateTimeImmutable('2000-10-03'));
    $studentRepository->save($bStudent);

    $connection->commit();
} catch (\PDOException $e) {
    echo $e->getMessage();
    $connection->rollBack();
}
