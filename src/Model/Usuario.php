<?php 
    class Usuario {

        private $cod;
        private $nome;
        private $email;
        private $senha;
        private $tipo;

	public function getCod() {
		return $this->cod;
	}

	public function setCod($value) {
		$this->cod = $value;
	}


	public function getNome() {
		return $this->nome;
	}

	public function setNome($value) {
		$this->nome = $value;
	}


	public function getEmail() {
		return $this->email;
	}

	public function setEmail($value) {
		$this->email = $value;
	}
	public function getSenha() {
		return $this->senha;
	}
	public function setSenha($senha) {
		$this->senha = $senha;
	}

	public function getTipo() {
		return $this->tipo;
	}

	public function setTipo($value) {
		$this->tipo = $value;
	}
	// public function verificarSenha($senhaDigitada) {
	// 	return password_verify($senhaDigitada, $this -> senha);
	// }
	// public function verificarEmail($emailDigitado) {
	// 	return strtolower($emailDigitado) === strtolower($this->email);
	// }
	
	// 	}
	// }
} 

?>