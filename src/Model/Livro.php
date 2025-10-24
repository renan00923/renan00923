<?php
class Livro
{
    private $cod;
    private $titulo;
    private $autor;
    private $anoPublicacao;
    private $genero;


    public function __construct($cod, $titulo, $autor, $anoPublicacao, $genero)
    {

        $this->cod = $cod;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anoPublicacao = $anoPublicacao;
        $this->genero = $genero;
    }
    


	public function getCod() {
		return $this->cod;
	}

	public function setCod($value) {
		$this->cod = $value;
	}

	public function getTitulo() {
		return $this->titulo;
	}

	public function setTitulo($value) {
		$this->titulo = $value;
	}

	public function getAutor() {
		return $this->autor;
	}

	public function setAutor($value) {
		$this->autor = $value;
	}

	public function getAnoPublicacao() {
		return $this->anoPublicacao;
	}

	public function setAnoPublicacao($value) {
		$this->anoPublicacao = $value;
	}

	public function getGenero() {
		return $this->genero;
	}

	public function setGenero($value) {
		$this->genero = $value;
	}
}