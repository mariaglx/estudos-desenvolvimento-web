<?php

require __DIR__ . "/Conta.php";
require __DIR__ . "/ContaCorrente.php";

$conta = new Conta('Maria', TipoConta::ContaCorrente);

$conta->exibirMenu();
