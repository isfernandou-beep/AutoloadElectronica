<?php

namespace Kevyn\Electronica\Modelos;

class Equipo {
    private string $tipo;
    private string $marca;
    private string $modelo;
    private string $falla;

    public function __construct(string $tipo, string $marca, string $modelo, string $falla) {
        $this->tipo = $tipo;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->falla = $falla;
    }

    public function getTipo(): string {
        return $this->tipo;
    }

    public function getMarca(): string {
        return $this->marca;
    }

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getFalla(): string {
        return $this->falla;
    }

    public function mostrarInfo(): string {
        return "Equipo: {$this->tipo} {$this->marca} {$this->modelo} | Falla: {$this->falla}";
    }
}