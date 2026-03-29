<?php
class Produto {
    public function adicionar($estoque, $qtd) {
        return $estoque + $qtd;
    }

    public function exibir($nome, $estoque) {
        echo "Produto: $nome | Estoque: $estoque<br>";
    }
}

$prod = new Produto();

$estoque = 10;
$estoque = $prod->adicionar($estoque, 5);

$prod->exibir("Notebook", $estoque);
?>