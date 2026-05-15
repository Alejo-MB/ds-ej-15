<?php

require_once 'modelo/alumno.php'; 'modelo/alumno.php';

$alumno = new Alumno();

$alumno->nombre = 'Khvicha';
$alumno->apellido = 'Kvaratskhelia';
$alumno->curso = '2do';
$alumno->division = 'A';

$alumno->mostrarAlumno();

?>