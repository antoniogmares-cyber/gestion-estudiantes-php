<?php

/**
 * index.php — Programa principal
 * ---------------------------------------------------
 * Aquí se instancian objetos de las clases derivadas
 * (EstudianteRegular y EstudianteBecado) y se prueban tanto
 * los métodos heredados de la clase base Estudiante como los
 * métodos exclusivos y sobrescritos de cada subclase.
 */

require_once "EstudianteRegular.php";
require_once "EstudianteBecado.php";

echo "<pre>"; // para que los saltos de línea se vean bien en el navegador

// ---------------------------------------------------------
// 1. Creamos un estudiante REGULAR
// ---------------------------------------------------------
$alumno1 = new EstudianteRegular("Antonio Guevara", "A00123", "Ing. en Diseño de Software", 2500.00);

// agregarMateria() es un método HEREDADO de la clase base Estudiante
$alumno1->agregarMateria(new Materia("Bases de Datos Relacionales", 6, 9.5));
$alumno1->agregarMateria(new Materia("Programación Orientada a Objetos", 6, 9.0));
$alumno1->agregarMateria(new Materia("Probabilidad y Estadística", 5, 8.5));

// ---------------------------------------------------------
// 2. Creamos un estudiante BECADO
// ---------------------------------------------------------
$alumno2 = new EstudianteBecado("Fernanda López", "A00456", "Ing. en Diseño de Software", 2500.00, 50.0);

$alumno2->agregarMateria(new Materia("Bases de Datos Relacionales", 6, 9.8));
$alumno2->agregarMateria(new Materia("Programación Orientada a Objetos", 6, 9.6));
$alumno2->agregarMateria(new Materia("Circuitos Análogos y Digitales", 5, 9.2));

// ---------------------------------------------------------
// 3. Probamos los métodos heredados y sobrescritos
// ---------------------------------------------------------
echo "===================================================\n";
echo "PRUEBA 1: Estudiante Regular\n";
echo "===================================================\n";
echo $alumno1->mostrarInformacion();

echo "\n===================================================\n";
echo "PRUEBA 2: Estudiante Becado\n";
echo "===================================================\n";
echo $alumno2->mostrarInformacion();

// ---------------------------------------------------------
// 4. Demostración de POLIMORFISMO:
//    ambos objetos son de clases distintas (EstudianteRegular
//    y EstudianteBecado), pero ambos heredan de Estudiante y
//    ambos entienden el mismo mensaje calcularPago(), solo que
//    cada uno lo resuelve de manera distinta.
// ---------------------------------------------------------
echo "\n===================================================\n";
echo "PRUEBA 3: Polimorfismo con un arreglo de estudiantes\n";
echo "===================================================\n";

$listaEstudiantes = [$alumno1, $alumno2];

foreach ($listaEstudiantes as $estudiante) {
    // getNombre() y calcularPromedio() son métodos HEREDADOS
    // calcularPago() es un método SOBRESCRITO: cada clase lo
    // implementa de manera distinta.
    echo $estudiante->getNombre() . " paga $" . number_format($estudiante->calcularPago(), 2) .
         " (promedio: " . number_format($estudiante->calcularPromedio(), 1) . ")\n";
}

echo "</pre>";
