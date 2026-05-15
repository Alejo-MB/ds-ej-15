<?php

class Alumno {

    public $nombre;
    public $apellido;
    public $curso;
    public $division;

    public function mostrarAlumno() {

        echo "Nombre: " . $this->nombre . "<br>";
        echo "Apellido: " . $this->apellido . "<br>";
        echo "Curso: " . $this->curso . "<br>";
        echo "Division: " . $this->division . "<br>";

    }
}