<?php

$caminhoArquivo = __DIR__ . '/filme.json'; // diretorio direto
$conteudoArquivoFilme = file_get_contents($caminhoArquivo);
$filme = json_decode($conteudoArquivoFilme, true);

var_dump($filme);