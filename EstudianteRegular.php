<?php

require_once "Estudiante.php";

/**
 * Clase EstudianteRegular (CLASE DERIVADA / CLASE HIJA)
 * ---------------------------------------------------
 * "extends Estudiante" es la palabra clave de HERENCIA:
 * le indica a PHP que EstudianteRegular hereda todos los
 * atributos (nombre, matricula, carrera, materias) y todos
 * los métodos (agregarMateria, calcularPromedio, getNombre,
 * getMatricula, getCarrera) de la clase base Estudiante,
 * SIN necesidad de volver a escribirlos aquí.
 *
 * Esta clase representa a un estudiante que paga su
 * colegiatura completa, y agrega un atributo y un método
 * exclusivos que la clase base no tiene: $colegiatura y
 * calcularPago().
 */
class EstudianteRegular extends Estudiante
{
    // Atributo EXCLUSIVO de esta subclase (no existe en la clase base)
    private float $colegiatura;

    public function __construct(string $nombre, string $matricula, string $carrera, float $colegiatura)
    {
        // parent::__construct() reutiliza el constructor de la clase
        // base para inicializar nombre, matrícula y carrera, en lugar
        // de repetir ese código aquí.
        parent::__construct($nombre, $matricula, $carrera);
        $this->colegiatura = $colegiatura;
    }

    /**
     * Método EXCLUSIVO de EstudianteRegular.
     * Calcula el pago mensual sin ningún descuento.
     */
    public function calcularPago(): float
    {
        return $this->colegiatura;
    }

    /**
     * Método SOBRESCRITO (override): tiene el mismo nombre que
     * en la clase base, pero aquí se le agrega información
     * adicional propia de un estudiante regular. Se reutiliza
     * la versión original con parent::mostrarInformacion() y
     * solo se le agrega lo nuevo, en vez de reescribir todo.
     */
    public function mostrarInformacion(): string
    {
        $info = parent::mostrarInformacion(); // reutiliza la lógica de la clase base
        $info .= "Tipo de estudiante: Regular\n";
        $info .= "Pago mensual: $" . number_format($this->calcularPago(), 2) . "\n";
        return $info;
    }
}
