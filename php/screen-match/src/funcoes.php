<?php

function exibeMensagemLancamento(int $ano): void
{
    if ($ano > 2024) {
        echo "Este filme é um lançamento\n";
    } elseif ($ano >= 2022 && $ano <= 2024) {
        echo "Este filme ainda é atual\n";
    } else {
        echo "Este filme não é atual\n";
    }
}

function incluidoNoPlano(bool $planoPrime, int $anoLancamento): bool
{
    return $planoPrime || $anoLancamento < 2022;
}

function criaFilme(string $nome, int $anoLancamento, float $nota, string $genero): Filme
{
    $filme = new Filme();

    $filme->nome = $nome;
    $filme->anoLancamento = $anoLancamento;
    $filme->genero = $genero;
    $filme->nota = $nota;
    return $filme;
}
