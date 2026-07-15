<?php

namespace ScreenMatch\Model;

trait ComAvaliacao {
    private array $notas = [];

    /**
     * @throws \NotaInvalidaException Se a nota for negativa ou maior que 10
     */

    public function avalia(float $nota): void {
        if ($nota < 0 || $nota > 10) {
            throw new \ScreenMatch\Exception\NotaInvalidaException();
        }
        $this->notas[] = $nota;
    }

    public function media(): float {
        $somaNotas = array_sum($this->notas);
        $quantidadeNotas = count($this->notas);

        return $somaNotas / $quantidadeNotas;
    }
}
