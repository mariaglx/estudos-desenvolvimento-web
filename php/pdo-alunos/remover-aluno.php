<?php

use CursoPDO\Domain\Model\Student;
use CursoPDO\Infrastructure\Persistence\ConnectionCreator;
use CursoPDO\Infrastructure\Repository\PdoStudentRepository;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$repository = new PdoStudentRepository($connection);

$student = new Student(2, '', new DateTimeImmutable(''));
$student = $repository->remove($student);