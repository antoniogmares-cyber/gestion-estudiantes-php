<?php

/**
 * Clase Materia
 * Representa una materia que un estudiante puede inscribir.
 * Autor: Antonio de Jesús Guevara Mares
 */
class Materia
{
    private string $codigo;
    private string $nombreMateria;
    private int $creditos;

    public function __construct(string $codigo, string $nombreMateria, int $creditos)
    {
        $this->codigo = $codigo;
        $this->nombreMateria = $nombreMateria;
        $this->creditos = $creditos;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombreMateria(): string
    {
        return $this->nombreMateria;
    }

    public function getCreditos(): int
    {
        return $this->creditos;
    }

    public function mostrarInformacion(): void
    {
        echo "Materia: " . $this->nombreMateria . " (" . $this->codigo . ") - "
            . $this->creditos . " créditos" . PHP_EOL;
    }
}