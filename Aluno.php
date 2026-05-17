<?php
class Aluno {
    public string $nome;
    public string $matricula;
    public float $nota1;
    public float $nota2;

    public function CalcularMedia() {
        return ($this->nota1 + $this->nota2)/2;
    }

    public function Imprimir() {
        return "<strong> Aluno: </strong> {$this->nome} | <strong> Matricula: </strong> {$this->matricula} | <strong> Media: </strong> " . $this->CalcularMedia();
    }
}
