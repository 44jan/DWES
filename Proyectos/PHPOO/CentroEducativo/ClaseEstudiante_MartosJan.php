<?php

class Estudiante extends Persona {

    private string $curso;
    private string $grupo;
    private string $expediente;

    // Constructor

    public function __construct(
        string $dni,
        string $nombre,
        string $Apellidos,
        string $sexo,
        string $nacionalidad,
        string $fechaNacimiento,
        string $fechaValidez,
        string $numSoporte,
        string $curso,
        string $grupo,
        string $expediente
    ) {

        parent::__construct(
            $dni,
            $nombre,
            $Apellidos,
            $sexo,
            $nacionalidad,
            $fechaNacimiento,
            $fechaValidez,
            $numSoporte
        );

        $this->curso = trim($curso);
        $this->grupo = strtoupper(trim($grupo));
        $this->expediente = trim($expediente);
    }

    // Getters

    public function getCurso(): string {
        return $this->curso;
    }

    public function getGrupo(): string {
        return $this->grupo;
    }

    public function getExpediente(): string {
        return $this->expediente;
    }

}