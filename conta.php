<?php
class Conta {
    public $titular;
    public $saldo;

    public function definirConta($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function deposito($valor) {
        $this->saldo += $valor;
    }

    public function saque($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente!<br>";
        }
    }

    public function exibir() {
        echo "Conta: {$this->titular} - Saldo: {$this->saldo}<br>";
    }
}

$conta = new Conta();
$conta->definirConta("João", 1000);

$conta->deposito(200);
$conta->saque(150);
$conta->exibir();