<?php
class libro {
    private $titulo;
    private $autor;
    private $numeroPaginas;

    public function __construct($titulo, $autor, $numeroPaginas) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->numeroPaginas = $numeroPaginas;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function setAutor($autor) {
        $this->autor = $autor;
    }

    public function getNumeroPaginas() {
        return $this->numeroPaginas;
    }

    public function setNumeroPaginas($numeroPaginas) {
        $this->numeroPaginas = $numeroPaginas;
    }
}
?>