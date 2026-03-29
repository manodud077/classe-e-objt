<?php 

class Livro {

public $titulo;
public $autor;
public $numero_de_paginas;
public $ano_publicacao;
  
   public function exibirinfo(){
        echo "Título: " . $this->titulo . "<br>";
        echo "Autor: " . $this->autor . "<br>";
        echo "Páginas: " . $this->numero_de_paginas . "<br>";
        echo "Ano: " . $this->ano_publicacao . "<br>";
        

}

}

$livro1 = new Livro;

$livro1->titulo = "O Pequeno Príncipe";
$livro1->autor = "Antoine de Saint-Exupéry";
$livro1->numero_de_paginas = 96;
$livro1->ano_publicacao = 1943;

$livro1->exibirinfo();