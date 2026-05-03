<?php

namespace Kevyn\Electronica\Modelos;

class Reparacion {
    private Cliente $cliente;
    private Equipo $equipo;
    private Tecnico $tecnico;
    private float $costo;
    private string $estado;

    public function __construct(Cliente $cliente, Equipo $equipo, Tecnico $tecnico, float $costo) {
        $this->cliente = $cliente;
        $this->equipo = $equipo;
        $this->tecnico = $tecnico;
        $this->costo = $costo;
        $this->estado = "Pendiente";
    }

    public function getEstado(): string {
        return $this->estado;
    }

    public function getCosto(): float {
        return $this->costo;
    }

    public function cambiarEstado(string $nuevoEstado): void {
        $this->estado = $nuevoEstado;
    }

    public function mostrarInfo(): string {
        return "
        === ORDEN DE REPARACIÓN ===
        {$this->cliente->mostrarInfo()}
        {$this->equipo->mostrarInfo()}
        {$this->tecnico->mostrarInfo()}
        Costo: \${$this->costo}
        Estado: {$this->estado}
        ==========================
        ";
    }
}