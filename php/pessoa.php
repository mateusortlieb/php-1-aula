<?php
class Pessoa{
    private string $nome;
    private int $idade;

    public function __construct(string $nome, int $idade){
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function getNome(): string{
        return $this->nome;
    }

    public function getidade(): int{
        return $this->idade;
    }

    public function a(){
        echo "a";
    }
}
?>