<?php

require_once 'Estudiante.php';
require_once 'Materia.php';

echo "=== Sistema de Gestión de Estudiantes ===" . PHP_EOL . PHP_EOL;

// Creamos objetos reales a partir del molde "Estudiante"
$alumno1 = new Estudiante("A0001", "Antonio Guevara", 85.5);
$alumno2 = new Estudiante("A0002", "Laura Martínez", 60.0);
$alumno3 = new Estudiante("A0003", "Carlos Pérez", 92.0);

// Creamos objetos reales a partir del molde "Materia"
$poo = new Materia("POO-101", "Programación Orientada a Objetos", 6);
$estadistica = new Materia("PYE-201", "Probabilidad y Estadística", 5);

// Probamos los métodos
$alumno1->mostrarInformacion();
$alumno2->mostrarInformacion();
$alumno3->mostrarInformacion();

echo PHP_EOL . "--- Inscripción de materias ---" . PHP_EOL;
$alumno1->inscribirMateria($poo);
$alumno1->inscribirMateria($estadistica);
$alumno2->inscribirMateria($poo);

echo PHP_EOL . "--- Actualización de promedio ---" . PHP_EOL;
$alumno2->setPromedio(75.0);
$alumno2->setPromedio(150.0); // esto debe mostrar el mensaje de error

echo PHP_EOL . "--- Información actualizada ---" . PHP_EOL;
$alumno1->mostrarInformacion();
$alumno2->mostrarInformacion();
$alumno3->mostrarInformacion();

echo PHP_EOL . "--- Materias disponibles ---" . PHP_EOL;
$poo->mostrarInformacion();
$estadistica->mostrarInformacion();