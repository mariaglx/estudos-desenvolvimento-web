<?php

class Conta
{
    protected int $saldo;

    public function __construct(
        public readonly string $nomeTitular,
        public readonly TipoConta $tipoConta
    ) {
        $this->saldo = 0;
    }

    public function depositar(int $valorDeposito)
    {
        if ($valorDeposito > 0) {
            return $this->saldo += $valorDeposito;
        }
    }

    public function sacar(int $valorSaque)
    {
        if ($valorSaque > 0 && $valorSaque <= $this->saldo) {
            return $this->saldo -= $valorSaque;
        } else {
            return false;
        }
    }

    public function getSaldo(): int
    {
        return $this->saldo;
    }

    public function exibirMenu()
    {
        do {
            echo "\n******************\n";
            echo "Titular: $this->nomeTitular\n";
            echo "******************\n";
            echo "Menu de Opções\n";
            echo "1. Consultar saldo atual\n";
            echo "2. Depositar valor\n";
            echo "3. Sacar valor\n";
            echo "4. Sair.\n";
            echo "Digite uma opção: ";

            $opcao = (int) fgets(STDIN);

            switch ($opcao) {
                case 1:
                    echo "Saldo Atual: R$ ";
                    echo $this->getSaldo() . "\n";
                    echo "******************\n";
                    break;
                case 2:
                    echo "Deseja depositar que valor?\n";
                    $this->depositar((float)fgets(STDIN));
                    echo "Deposito realizado, saldo atual: R$ " . $this->getSaldo() . "\n";
                    break;
                case 3:
                    echo "Deseja sacar que valor?\n";
                    $respostaSaque = $this->sacar((float)fgets(STDIN));
                    if ($respostaSaque === false) {
                        echo "Saque não realizado, saldo insuficiente\n";
                    } else {
                        echo "Saque realizado, saldo atual: R$ " . $this->getSaldo() . "\n";
                    }
                    break;
                case 4:
                    echo "Tchau!";
                    break;
                default:
                    echo "Opção inválida!";
                    break;
            };
        } while ($opcao != 4);
    }
}

enum TipoConta
{
    case ContaCorrente;
    case ContaPoupanca;
    case ContaInvestimento;
    case ContaUniversitaria;

    public function possuiTaxa(): bool
    {
        return match ($this) {
            TipoConta::ContaCorrente => true,
            TipoConta::ContaInvestimento => true,
            TipoConta::ContaPoupanca => false,
            TipoConta::ContaUniversitaria => false,
        };
    }
}