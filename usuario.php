<?php

class Usuario {
    public string $nome;
    public string $dataNasc;
    public string $telefone;
    public string $endereco;
    public string $cpf;

    public function __construct($nome, $dataNasc, $telefone, $endereco, $cpf) {
        $this->nome     = $nome;
        $this->dataNasc = $dataNasc;
        $this->telefone = $telefone;
        $this->endereco = $endereco;
        $this->cpf      = $cpf;
    }
}