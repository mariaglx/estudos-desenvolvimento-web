<?php

use ScreenMatch\Calculos\ConversorNotaEstrela;
use ScreenMatch\Exception\NotaInvalidaException;
use ScreenMatch\Model\Episodio;
use ScreenMatch\Model\Genero;
use ScreenMatch\Model\Serie;

require 'autoload.php';

$serie = new Serie('Nome da Serie', 2024, Genero::Acao,3, 20, 30 );
$episodio = new Episodio($serie, 'Piloto', 1);
// $episodio->avalia(10);

try {
    $episodio->avalia(-45);
    $episodio->avalia(45);

    $conversor =  new ConversorNotaEstrela();
    echo $conversor->converte($episodio);
} catch (NotaInvalidaException $e) { 
    echo "Um problema ocorreu: ". $e->getMessage();
}


$episodio->avalia(34);
$conversor = new ConversorNotaEstrela();
echo $conversor->converte($episodio);