<?php
class Aluno {
    public function media($notas) {
        return array_sum($notas) / count($notas);
    }

    public function situacao($media) {
        return $media >= 7 ? "Aprovado" : "Reprovado";
    }
}

$a = new Aluno();
$notas = [7, 9];
$media = $a->media($notas);
echo "Média: $media - " . $a->situacao($media) . "<br>";