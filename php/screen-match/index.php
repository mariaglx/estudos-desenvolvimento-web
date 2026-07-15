<?php

require 'autoload.php';

use ScreenMatch\Model\{Filme, Episodio, Serie, Genero};
use ScreenMatch\Calculos\{CalculadoraDeMaratona, ConversorNotaEstrela};

echo "Bem-vindo(a) ao ScreenMatch\n";

$filme = new Filme('Avatar',2025,Genero::FiccaoCientifica, 190);
/*$filme->nome = 'Avatar - Fogo e Agua';
$filme->anoLancamento = 2025;
$filme->genero = 'Ficção Ciêntifica';*/


/*$filme->avalia(10);
$filme->avalia(9);
$filme->avalia(8.6);
$filme->avalia(7.4);
$filme->avalia(8.2);*/

$filme->avalia(8);
var_dump($filme);

echo $filme->media()."\n";
echo $filme->anoLancamento."\n";

$serie = new Serie('Modern Family',2010,Genero::Comedia,11,22,35);
$episodio = new Episodio($serie, 'Piloto', 1);

var_dump($episodio);

$serie->avalia(10);
$serie->avalia(9);
$serie->avalia(8.6);
echo $serie->media()."\n";
echo $serie->anoLancamento."\n";

$calculadora = new CalculadoraDeMaratona();
$calculadora->inclui($filme);

$duracao = $calculadora->duracao();

echo "Essa maratona tem uma duração de $duracao horas\n";

$conversor = new ConversorNotaEstrela();
echo $conversor->converte($serie)."\n";
echo $conversor->converte($filme);