<?php

require_once 'vendor/autoload.php';

use CursoPDO\Domain\Model\Student;
use CursoPDO\Infrastructure\Persistence\ConnectionCreator;
use CursoPDO\Infrastructure\Repository\PdoStudentRepository;

$connection = ConnectionCreator::createConnection();
$repository = new PdoStudentRepository($connection);

$student = new Student(null, "Oscar Filho", new \DateTimeImmutable('1998-10-03'));
$student = $repository->save($student);
