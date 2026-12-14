<?php

class Docente extends Persona {

    private string $especialidad;
    private string $departamento;
    private string $numEmpleado;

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
        string $especialidad,
        string $departamento,
        string $numEmpleado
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

        $this->especialidad = mb_strtoupper(trim($especialidad));
        $this->departamento = mb_strtoupper(trim($departamento));
        $this->numEmpleado = trim($numEmpleado);
    }

    // Getters

    public function getEspecialidad(): string {
        return $this->especialidad;
    }

    public function getDepartamento(): string {
        return $this->departamento;
    }

    public function getNumEmpleado(): string {
        return $this->numEmpleado;
    }

}