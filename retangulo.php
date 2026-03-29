<?php
class Retangulo {
    public function area($c, $l) {
        return $c * $l;
    }

    public function perimetro($c, $l) {
        return 2 * ($c + $l);
    }
}

$r = new Retangulo();

echo "Área: " . $r->area(5, 3) . "<br>";
echo "Perímetro: " . $r->perimetro(5, 3) . "<br>";
?>