<?php

require_once "Materia.php";

/**
 * Clase Estudiante (CLASE BASE / CLASE PADRE)
 * ---------------------------------------------------
 * Esta es la clase base de la que van a heredar las clases
 * derivadas EstudianteRegular y EstudianteBecado.
 *
 * Contiene los atributos y métodos que COMPARTEN todos los
 * tipos de estudiante: nombre, matrícula, carrera y su lista
 * de materias. Las clases hijas van a reutilizar estos
 * atributos y métodos por medio de la herencia (extends),
 * en lugar de tener que volver a escribirlos.
 */
class Estudiante
{
    // Atributos protegidos: "protected" (no "private") para que
    // las clases derivadas puedan acceder a ellos directamente.
    protected string $nombre;
    protected string $matricula;
    protected string $carrera;
    protected array $materias = []; // arreglo de objetos Materia

    public function __construct(string $nombre, string $matricula, string $carrera)
    {
        $this->nombre = $nombre;
        $this->matricula = $matricula;
        $this->carrera = $carrera;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getMatricula(): string
    {
        return $this->matricula;
    }

    public function getCarrera(): string
    {
        return $this->carrera;
    }

    /**
     * Agrega una materia a la lista del estudiante.
     * Método reutilizado tal cual por todas las clases hijas.
     */
    public function agregarMateria(Materia $materia): void
    {
        $this->materias[] = $materia;
    }

    /**
     * Calcula el promedio de calificaciones del estudiante.
     * Método reutilizado tal cual por todas las clases hijas.
     */
    public function calcularPromedio(): float
    {
        if (count($this->materias) === 0) {
            return 0.0;
        }
        $suma = 0.0;
        foreach ($this->materias as $materia) {
            $suma += $materia->getCalificacion();
        }
        return $suma / count($this->materias);
    }

    /**
     * Muestra la información general del estudiante.
     * Las clases hijas SOBRESCRIBEN este método (con la palabra
     * reservada "override" implícita en PHP al declarar el mismo
     * nombre de método) para agregar su información particular,
     * pero llaman primero a parent::mostrarInformacion() para
     * reutilizar esta parte en lugar de repetirla.
     */
    public function mostrarInformacion(): string
    {
        $info = "Estudiante: {$this->nombre}\n";
        $info .= "Matrícula: {$this->matricula}\n";
        $info .= "Carrera: {$this->carrera}\n";
        $info .= "Promedio general: " . number_format($this->calcularPromedio(), 1) . "\n";
        $info .= "Materias inscritas:\n";
        foreach ($this->materias as $materia) {
            $info .= $materia->mostrarInformacion() . "\n";
        }
        return $info;
    }
}
