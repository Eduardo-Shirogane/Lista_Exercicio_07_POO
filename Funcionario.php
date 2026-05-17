<?php
class Funcionario {
    public string $nome;
    public string $cargo;
    public float $salario;
    
    public function Exibir() {
        return "<strong> Nome: </strong> {$this->nome} | <strong> Cargo: </strong> {$this->cargo} | <strong> Salário: </strong> R$ {$this->salario}";
    }
}

?>