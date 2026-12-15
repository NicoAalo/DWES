<?php

class Libro
{
	private $titulo;
	private $autor;
	private $paginas;
	private $disponible;

	public function __construct($titulo, $autor, $paginas)
	{
		$this->titulo = $titulo;
		$this->autor = $autor;
		$this->paginas = $paginas;
		$this->disponible = true;
	}

	public function getTitulo()
	{
		return $this->titulo;
	}

	public function getAutor()
	{
		return $this->autor;
	}

	public function getPaginas()
	{
		return $this->paginas;
	}

	public function estaDisponible()
	{
		return $this->disponible;
	}

	public function prestar()
	{
		if (!$this->disponible) {
			return false;
		}

		$this->disponible = false;
		return true;
	}

	public function devolver()
	{
		$this->disponible = true;
	}

	public function mostrarInformacion()
	{
		$estado = $this->disponible ? 'Disponible' : 'Prestado';

		echo "Título: {$this->titulo}\n";
		echo "Autor: {$this->autor}\n";
		echo "Páginas: {$this->paginas}\n";
		echo "Estado: {$estado}\n";
	}
}
