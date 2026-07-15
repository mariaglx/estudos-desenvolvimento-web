<?php

/*echo "Digite um número: \n";
$numero = (float) fgets(STDIN);
echo "O número é: $numero\n";*/

echo "Digite o nome do titular da conta: ";
$nomeTitular = fgets(STDIN);
$saldo = 500;

do {
    echo "\n******************\n";
    echo "Titular: $nomeTitular";
    echo "******************\n";
    echo "Menu de Opções\n";
    echo "1. Consultar saldo atual\n";
    echo "2. Sacar valor\n";
    echo "3. Depositar valor\n";
    echo "4. Sair.\n";
    echo "Digite uma opção: ";
    
    $opcao = (int) fgets(STDIN);

    switch ($opcao) {
        case 1:
            echo "Saldo Atual: R$ $saldo\n";
            echo "******************\n";
            break;
        case 2:
            echo "Deseja sacar que valor?\n";
            $valor = (float)fgets(STDIN);
            if ($valor <= $saldo) {
                $saldo -= $valor;
                echo "Saque de R$ $valor realizado, saldo atual: R$ $saldo\n";   
            } else {
                echo "Saldo insuficiente\n";
            }
            break;
        case 3:
            echo "Deseja depositar qual valor?\n";
            $valor = (float)fgets(STDIN);
            $saldo += $valor;
            echo "Deposito de R$ $valor realizado, saldo atual: R$ $saldo\n";
            break;
        case 4:
            echo "Tchau!";
            break;
        default:
            echo "Opção inválida!";
            break;
    };
} while ($opcao != 4);