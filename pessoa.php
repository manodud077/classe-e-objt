<?php
class Pessoa {
    public $nascimento;

    public function definirNascimento($data) {
        $this->nascimento = $data;
    }

    public function idade() {
        $nasc = new DateTime($this->nascimento);
        $hoje = new DateTime();
        $diff = $hoje->diff($nasc);

        return "{$diff->y} anos, {$diff->m} meses, {$diff->d} dias";
    }
}

$p = new Pessoa();
$p->definirNascimento("2000-05-10");

echo "Idade: " . $p->idade() . "<br>";