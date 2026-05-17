<?php

class Retangulo {
    public int $id;
    public float $altura;
    public float $largura;
    
    public function calcularArea() {
      return $this->altura * $this->largura;  
    }
    
    public function calcularPerimetro() {
      return 2 * ($this->altura + $this->largura);
    }
    
    public function Imprimir(){
      return "<strong> Retângulo {$this->id}: </strong> {$this->altura}cm x {$this->largura}cm | <strong> Área: </strong> {$this->calcularArea()} cm² | <strong> Perímetro: </strong> {$this->calcularPerimetro()} cm²";
    }
}  
 
?>