<?php
class Livro {
    public string $titulo;
    public string  $autor;
    public int $numPagina;
    public float $preco;

    public function Imprimir() {
        return "'{$this->titulo}' de {$this->autor} | {$this->numPagina} páginas | R$ {$this->preco}";
    }
}

?>