<?php

use CursoPDO\Domain\Model\Student;

require_once 'vendor/autoload.php';

$student = new Student (
    null,
    'Maria Isabel',
    new \DateTimeImmutable('2005-03-12')
);

echo $student->age();