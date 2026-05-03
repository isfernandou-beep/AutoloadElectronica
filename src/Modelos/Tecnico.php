<?php

namespace Kevyn\Electronica\Modelos;

class Tecnico {
    private string $nombre;
    private string $especialidad;
    private int $experiencia;

    public function __construct(string $nombre, string $especialidad, int $experiencia) {
        $this->nombre = $nombre;
        $this->especialidad = $especialidad;
        $this->experiencia = $experiencia;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEspecialidad(): string {
        return $this->especialidad;
    }

    public function getExperiencia(): int {
        return $this->experiencia;
    }

    public function mostrarInfo(): string {
        return "Técnico: {$this->nombre} | Especialidad: {$this->especialidad} | Experiencia: {$this->experiencia} años";
    }
}