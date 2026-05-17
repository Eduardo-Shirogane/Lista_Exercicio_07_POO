<?php

class Circulo {
    public int $id;
    public float $raio;
    
    public function calcularArea() {
        return 3.14 * pow($this->raio, 2);
    }
    
    public function calcularCircunferencia() {
        return  2 * 3.14 * $this->raio;
    }
    
    public function Imprimir() {
        return "<strong>Círculo {$this->id}:</strong> | <strong>Raio:</strong> {$this->raio} cm | <strong>Área:</strong> {$this->calcularArea()} cm² | <strong>Circunferência:</strong> {$this->calcularCircunferencia()} cm";
    }
}

?>