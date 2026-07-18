<?php

require_once "Estudiante.php";

/**
 * Clase EstudianteBecado (CLASE DERIVADA / CLASE HIJA)
 * ---------------------------------------------------
 * Igual que EstudianteRegular, esta clase hereda de Estudiante
 * usando "extends". Reutiliza nombre, matrícula, carrera,
 * materias y los métodos agregarMateria() y calcularPromedio()
 * de la clase base sin volver a escribirlos.
 *
 * Representa a un estudiante becado, y agrega atributos y
 * métodos exclusivos: $colegiatura, $porcentajeBeca y una
 * versión propia de calcularPago() que aplica el descuento
 * de la beca. También agrega un método exclusivo,
 * cumpleRequisitoBeca(), que no existe en ninguna otra clase.
 */
class EstudianteBecado extends Estudiante
{
    // Atributos EXCLUSIVOS de esta subclase
    private float $colegiatura;
    private float $porcentajeBeca; // ej. 50.0 significa 50% de descuento

    public function __construct(string $nombre, string $matricula, string $carrera, float $colegiatura, float $porcentajeBeca)
    {
        // Reutiliza el constructor de la clase base (herencia)
        parent::__construct($nombre, $matricula, $carrera);
        $this->colegiatura = $colegiatura;
        $this->porcentajeBeca = $porcentajeBeca;
    }

    /**
     * Método SOBRESCRITO: en EstudianteRegular, calcularPago()
     * regresa la colegiatura completa. Aquí, en cambio, se
     * sobrescribe para aplicar el descuento de la beca. Esto es
     * un ejemplo de POLIMORFISMO: el mismo nombre de método se
     * comporta distinto según la clase del objeto.
     */
    public function calcularPago(): float
    {
        $descuento = $this->colegiatura * ($this->porcentajeBeca / 100);
        return $this->colegiatura - $descuento;
    }

    /**
     * Método EXCLUSIVO de EstudianteBecado: no existe en la
     * clase base ni en EstudianteRegular. Usa el método
     * calcularPromedio() heredado de la clase base para decidir
     * si el estudiante mantiene el requisito de la beca.
     */
    public function cumpleRequisitoBeca(float $promedioMinimo = 8.0): bool
    {
        return $this->calcularPromedio() >= $promedioMinimo;
    }

    /**
     * Método sobrescrito que reutiliza parent::mostrarInformacion()
     * y le agrega los datos propios del estudiante becado.
     */
    public function mostrarInformacion(): string
    {
        $info = parent::mostrarInformacion(); // reutiliza la lógica de la clase base
        $info .= "Tipo de estudiante: Becado ({$this->porcentajeBeca}% de descuento)\n";
        $info .= "Pago mensual con beca: $" . number_format($this->calcularPago(), 2) . "\n";
        $info .= "¿Cumple requisito de la beca?: " . ($this->cumpleRequisitoBeca() ? "Sí" : "No") . "\n";
        return $info;
    }
}
