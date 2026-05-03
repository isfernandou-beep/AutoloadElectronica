<?php

namespace Kevyn\Electronica\Modelos;

class Cliente {
    private string $nombre;
    private string $telefono;
    private string $correo;

    public function __construct(string $nombre, string $telefono, string $correo) {
        $this->nombre = $nombre;
        $this->telefono = $telefono;
        $this->correo = $correo;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getTelefono(): string {
        return $this->telefono;
    }

    public function getCorreo(): string {
        return $this->correo;
    }

    public function mostrarInfo(): string {
        return "Cliente: {$this->nombre} | Tel: {$this->telefono} | Correo: {$this->correo}";
    }
}