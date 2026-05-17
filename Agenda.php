<?php
class Agenda {
    public string $nomeContato;
    public string $telefone;
    public string $email;
    public bool $favorito;
    
    public function decodificarMensagem() {
        if ($this->favorito) {
            return "Sim";
        } else {
            return "Não";
        }
    }
    
    public function exibirContato() {
        if ($this->favorito) {
          return "<strong>Contato:</strong> {$this->nomeContato} | <strong>Telefone:</strong> {$this->telefone} | <strong>Email:</strong> {$this->email} | <strong>Favorito:</strong> <strong class='text-success'>{$this->decodificarMensagem()}</strong>";  
        } else {
            return "<strong>Contato:</strong> {$this->nomeContato} | <strong>Telefone:</strong> {$this->telefone} | <strong>Email:</strong> {$this->email} | <strong>Favorito:</strong> <strong class='text-danger'>{$this->decodificarMensagem()}</strong>";  
        }
        
    }
}

?>