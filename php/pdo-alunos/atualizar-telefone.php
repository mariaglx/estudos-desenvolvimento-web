<?php

use CursoPDO\Domain\Model\Phone;
use CursoPDO\Infrastructure\Persistence\ConnectionCreator;
use CursoPDO\Infrastructure\Repository\PdoStudentRepository;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$repository = new PdoStudentRepository($connection);


$phone = new Phone (3, '49', '984261470');

$phone = $repository->updatePhoneNumber($phone, 1);