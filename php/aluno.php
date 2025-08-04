<?php
    class Aluno extends Pessoa{
        private string $cpf;
        public function __construct(string $nome, string $idade, string $cpf) { 
            parent:: __construct( $nome, $idade);
                $this->cpf = $cpf;
        }

        public function a() {
            
            echo "{$this -> getNome()} <br>";
            echo $this -> getidade(); 
            echo $this -> cpf;
            
            // echo "O ", $nome ,"que tem ", $idade, " ganhou o cpf: ", $cpf;

        }

    }
    
?>