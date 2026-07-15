<?php 

function saudacao($nome = '') {
    echo "Olá, $nome";
}

function operacaoMatematica(int $num1, int $num2, string $operacao): float {
    return match($operacao) {
        'soma'=> $num1 + $num2,
        'subtracao'=> $num1 - $num2,
        'divisao'=> $num1 / $num2,
        'multiplicacao'=>$num1 * $num2,
    };
}

function calculaIMC(float $alturaEmMetros, float $pesoEmQuilos): float{
    return $pesoEmQuilos / ($alturaEmMetros * $alturaEmMetros);
}

function converteCparaF (int $celsius): int{
    return ($celsius * 1.8) + 32;
} 

function ordemAlfabetica(array $array): array {
    sort($array);
    return $array;
}

$string = "Maria Wirth,2005,Dev";
var_dump(explode(',',$string));

saudacao("Maria\n");

# echo operacaoMatematica(10, 5,'multiplicacao');

// $IMC = calculaIMC(1.6, 67);
// echo $IMC;

$fahrenheit = converteCparaF(25);
echo $fahrenheit;

$array = array("banana","melao","uva","abacaxi","morango","laranja");
$arrayOrdenado = ordemAlfabetica($array);
print_r($array);
echo "Array ordenado: ";
print_r($arrayOrdenado);


$stringJson = '{"nome":"Maria","anoNascimento":2005,"profissao":"Dev"}';
file_put_contents(__DIR__.'/teste.txt', $stringJson);

$arquivo = fopen('teste.txt','r');
$primeiraLinha = fgets($arquivo);
fclose($arquivo);
var_dump($primeiraLinha);

$nomeArquivo = fopen('teste.txt','a');
$novaFrase = fwrite($nomeArquivo, "\nPHP é demais!");
fclose($nomeArquivo);

var_dump(json_decode($stringJson, true));
?>