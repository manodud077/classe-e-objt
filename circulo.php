<?php
class Circulo {
    public $raio;

    public function definirRaio($r) {
        $this->raio = $r;
    }

    public function area() {
        return pi() * pow($this->raio, 2);
    }

    public function perimetro() {
        return 2 * pi() * $this->raio;
    }
}

$circulo = new Circulo();
$circulo->definirRaio(3);

echo "Área: " . $circulo->area() . "<br>";
echo "Perímetro: " . $circulo->perimetro() . "<br>";