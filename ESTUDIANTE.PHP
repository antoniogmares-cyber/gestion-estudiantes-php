<?php

/**
 * Clase Estudiante
 * Representa a un estudiante: sus datos (atributos) y lo que puede hacer (métodos).
 * Autor: Antonio de Jesús Guevara Mares
 */
class Estudiante
{
    // ----- Atributos: los datos que guarda cada estudiante -----
    private string $matricula;
    private string $nombre;
    private float $promedio;
    private int $materiasInscritas;

    // ----- Constructor: se ejecuta al crear un nuevo estudiante -----
    public function __construct(string $matricula, string $nombre, float $promedio)
    {
        $this->matricula = $matricula;
        $this->nombre = $nombre;
        $this->promedio = $promedio;
        $this->materiasInscritas = 0; // empieza en 0 al crearse
    }

    // ----- Getters: para leer los datos de un estudiante desde afuera -----
    public function getMatricula(): string
    {
        return $this->matricula;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPromedio(): float
    {
        return $this->promedio;
    }

    public function getMateriasInscritas(): int
    {
        return $this->materiasInscritas;
    }

    // ----- Setter: para cambiar el promedio, con validación -----
    public function setPromedio(float $promedio): void
    {
        if ($promedio >= 0.0 && $promedio <= 100.0) {
            $this->promedio = $promedio;
        } else {
            echo "Promedio inválido. Debe estar entre 0 y 100." . PHP_EOL;
        }
    }

    // ----- Método: inscribe una materia y avisa en pantalla -----
    public function inscribirMateria(Materia $materia): void
    {
        $this->materiasInscritas++;
        echo $this->nombre . " se inscribió en: " . $materia->getNombreMateria() . PHP_EOL;
    }

    // ----- Método: dice si el estudiante va bien (promedio >= 70) -----
    public function estaRegular(): bool
    {
        return $this->promedio >= 70.0;
    }

    // ----- Método: imprime toda la información del estudiante -----
    public function mostrarInformacion(): void
    {
        echo "------------------------------------" . PHP_EOL;
        echo "Matrícula: " . $this->matricula . PHP_EOL;
        echo "Nombre: " . $this->nombre . PHP_EOL;
        echo "Promedio: " . $this->promedio . PHP_EOL;
        echo "Materias inscritas: " . $this->materiasInscritas . PHP_EOL;
        echo "Estado: " . ($this->estaRegular() ? "Regular" : "Irregular") . PHP_EOL;
        echo "------------------------------------" . PHP_EOL;
    }
}