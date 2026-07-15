<?php 

use GuzzleHttp\Client;
use PHP\BuscadorDeCursos\Buscador;
use Symfony\Component\DomCrawler\Crawler;

# https://packagist.org/packages/maria.wirth/buscador-cursos
// necessário rodar o comando do composer para instalar

require 'vendor/autoload.php';

$client = new Client(['base_uri' => 'https://www.alura.com.br/']);
$crawler = new Crawler();

$buscador = new Buscador($client, $crawler);
$cursos = $buscador->buscar('/cursos-online-programacao/php');

foreach ($cursos as $curso) {
    echo $curso . PHP_EOL;
}