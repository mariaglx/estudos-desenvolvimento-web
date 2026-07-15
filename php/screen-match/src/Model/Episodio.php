<?php

namespace ScreenMatch\Model;

class Episodio implements Avaliavel {
    use ComAvaliacao;

    public function __construct(
        public Serie $serie,
        public readonly string $nome,
        public readonly int $numero,
    ) {
    }
    
}