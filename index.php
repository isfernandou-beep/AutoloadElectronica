<?php

require 'vendor/autoload.php';

use Kevyn\Electronica\Modelos\Cliente;
use Kevyn\Electronica\Modelos\Equipo;
use Kevyn\Electronica\Modelos\Tecnico;
use Kevyn\Electronica\Modelos\Reparacion;

// Crear objetos
$cliente = new Cliente("Elisa Oses", "6123-4567", "elisa@gmail.com");
$equipo = new Equipo("Televisor", "LG", "55UN7300", "Only Standby");
$tecnico = new Tecnico("Fernando Reyes", "Televisores", 12);
$reparacion = new Reparacion($cliente, $equipo, $tecnico, 125.00);

// Mostrar información
echo $reparacion->mostrarInfo();

// Cambiar estado
$reparacion->cambiarEstado("En proceso");
echo "Estado actualizado: " . $reparacion->getEstado();