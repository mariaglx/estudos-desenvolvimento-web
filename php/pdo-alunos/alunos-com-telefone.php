<?php 

use CursoPDO\Infrastructure\Persistence\ConnectionCreator;
use CursoPDO\Infrastructure\Repository\PdoStudentRepository;
use CursoPDO\Domain\Model\Student;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$repository = new PdoStudentRepository($connection);

/** @var Student[] $studentList */
$studentList = $repository->studentsWithPhones();

echo $studentList[1]->phones()[0]->formattedPhone();
var_dump($studentList);