<?php

class ContaCorrente extends Conta {
    private const float TARIFA_MENSAL = 5_00;
    private const float TAXA_SAQUE = 0.005;

    public function tarifaMensal() {
        return $this->saldo -= self::TARIFA_MENSAL;
    }

    #[Override]
    public function sacar(int $valorSaque){
        $saqueTotal = $valorSaque + $valorSaque * self::TAXA_SAQUE;

        if ($saqueTotal > 0 && $this->saldo >= $saqueTotal ){
            return $this->saldo -= $saqueTotal;
        }
        else {
            return false;
        }
    }
}