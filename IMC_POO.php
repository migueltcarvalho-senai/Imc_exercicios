<?php

class Imc 
{

    public $peso;
    public $altura;
    public $imc;

    function __construct($peso, $altura)
    {
        $this->peso = $peso;   
        $this->altura = $altura /100 ;   
        $this->imc = $this->calcularIMC();
    }

    function calcularIMC()
    {
       return ($this->peso) / ($this->altura * $this->altura);
    }

}

$individuo1 = new Imc(100 , 200);

echo "o seu imc é igual a $individuo1->imc"


?>