<?php
class Temperatura {
    public int $id;
    public float $celsius;
    
    public function paraFahrenheit() {
        return ($this->celsius * 9/5) + 32;
    }
    
     public function paraKelvin() {
        return $this->celsius + 273.15; 
    }
    
     public function Imprimir() {
        return "<strong>Temperatura #{$this->id}:</strong> {$this->celsius} °C | {$this->paraFahrenheit()} °F | {$this->paraKelvin()} °K";
    }
}
?>