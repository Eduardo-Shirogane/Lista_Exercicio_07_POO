<?php
class Veiculo {
    public string $marca;
    public string $modelo;
    public int $ano;
    public float $velocidadeAtual = 0.0;
    
    public function acelerar(float $incremento) {
        $this->velocidadeAtual += $incremento;
        
        echo "<strong>Acelerando:</strong> velocidade atual = {$this->velocidadeAtual} km/h\n";
    }
    
    public function frear(float $decremento) {
        $this->velocidadeAtual -= $decremento;
        
        if ($this->velocidadeAtual < 0) {
            $this->velocidadeAtual = 0.0;
        }
        
        echo "<strong>Freando:</strong> velocidade atual = {$this->velocidadeAtual} km/h\n";
    }
    
    
}
?>