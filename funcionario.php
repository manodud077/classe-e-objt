<?php 

class Funcionario {

public $nome;
public $cargo;
public $salario;
public $data;
  
 public function calcularSalarioAnual() {
        $salario_anual = $this->salario * 12;
        echo "Salário anual: R$ " . $salario_anual . "<br>";
    }

   public function exibirinfo(){
        echo "Nome: " . $this->nome . "<br>";
        echo "Cargo: " . $this->cargo . "<br>";
        echo "Salario mensal: " . $this->salario . "<br>";
        echo "data admissao: " . $this->data . "<br>";
         $this->calcularSalarioAnual();

}

}

$Quadros1 = new funcionario;

$Quadros1->nome = "Eduardo";
$Quadros1->cargo = "presidente do brasil";
$Quadros1->salario = 100000;
$Quadros1->data = 2022-01-10;

$Quadros1->exibirinfo();