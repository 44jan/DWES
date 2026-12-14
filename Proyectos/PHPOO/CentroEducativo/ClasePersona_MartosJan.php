<? php

 private string $dni;
    private $nombre;
    private $Apellidos
    private $sexo;
    private $nacionalidad;
    private $fechaNacimiento;
    private $fechaValidez;
    private $numSoporte; 

//construct

    public function __construct(
        string $dni,
        string $nombre,
        string $Apellidos,
        string $sexo,
        string $nacionalidad,
        string $fechaNacimiento,
        string $fechaValidez, 
        string $numSoporte
    ) {
        $this->setDni($dni);
        $this->nombre = mb_strtoupper(trim($nombre));
        $this->Apellidos = mb_strtoupper(trim($Apellidos));
        $this->setSexo($sexo);
        $this->nacionalidad = mb_strtoupper(trim($nacionalidad));
        $this->fechaNacimiento = new ($fechaNacimiento);
        $this->fechaValidez = new ($fechaValidez);
        $this->numSoporte = strtoupper(trim($numSoporte));
    }

// Destructor

public function_destruct(){

echo "Objeto persona destruido";

}

//Getters

public function getDni(): string { return $this->dni; }

public function getNombre(): string { return $this->nombre; }

public function getApellidos(): string { return $this->Apellidos; }

public function getSexo(): string { return $this->sexo; }

public function getNacionalidad(): string { return $this->nacionalidad; }

public function getFechaNacimiento(): DateTimeImmutable { return $this->fechaNacimiento; }

public function getFechaValidez(): DateTimeImmutable { return $this->fechaValidez; }

public function getNumSoporte(): string { return $this->numSoporte; } 

}