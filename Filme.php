<?php
class Filme {
    public string $titulo;
    public string $genero;
    public int $duracaoMinutos;
    public float $notaAvaliacao;
    
    public function calcularHora() {
        return intdiv ($this->duracaoMinutos,60);
        /* Esse foi feito com IA, originalmente era uma função, mas ajudou a explicar uma nova função */
    }
    
    public function calcularMinutos() {
        return $this->duracaoMinutos % 60;
    }
    
    public function Exibir() {
        return "<strong>Título:</strong> {$this->titulo} | <strong>Gênero:</strong> {$this->genero} | <strong>Duração:</strong> {$this->calcularHora()}h {$this->calcularMinutos()}min | <strong>Nota:</strong> {$this->notaAvaliacao}";
    }
    
}

?>