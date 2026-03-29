<?php
class Triangulo {
    public function area($base, $altura) {
        return ($base * $altura) / 2;
    }

    public function tipo($a, $b, $c) {
        if ($a == $b && $b == $c) {
            return "Equilátero";
        } elseif ($a == $b || $a == $c || $b == $c) {
            return "Isósceles";
        }
        return "Escaleno";
    }
}

$t = new Triangulo();

echo "Área: " . $t->area(3, 4) . "<br>";
echo "Tipo: " . $t->tipo(3, 3, 3) . "<br>";
?>