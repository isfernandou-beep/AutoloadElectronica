# Sistema de Reparación de Equipos Electrónicos
Laboratorio de Autocarga PSR-4 con Composer — Desarrollo de Software VII

## Descripción
Sistema que gestiona órdenes de reparación de equipos electrónicos,
implementando el estándar PSR-4 con Composer Autoload.

## Instalación
1. Clonar el repositorio:
```bash
git clone <url-del-repositorio>
cd electronica
```
2. Generar el autoloader:
```bash
composer install
```
o si ya existe el composer.json:
```bash
composer dump-autoload
```
3. Ejecutar el proyecto:
```bash
php index.php
```

## Estructura de Archivos
```
electronica/
├── composer.json
├── .gitignore
├── index.php
├── README.md
└── src/
    └── Modelos/
        ├── Cliente.php
        ├── Equipo.php
        ├── Tecnico.php
        └── Reparacion.php
```

## Mapa de Namespaces
| Namespace | Carpeta física |
|---|---|
| `Kevyn\Electronica\Modelos\Cliente` | `src/Modelos/Cliente.php` |
| `Kevyn\Electronica\Modelos\Equipo` | `src/Modelos/Equipo.php` |
| `Kevyn\Electronica\Modelos\Tecnico` | `src/Modelos/Tecnico.php` |
| `Kevyn\Electronica\Modelos\Reparacion` | `src/Modelos/Reparacion.php` |

## Prueba de Ejecución
Al ejecutar `php index.php` se obtiene:
```
=== ORDEN DE REPARACIÓN ===
Cliente: Juan Pérez | Tel: 6123-4567 | Correo: juan@gmail.com
Equipo: Laptop Dell Inspiron 15 | Falla: No enciende
Técnico: Carlos Mora | Especialidad: Laptops y PC | Experiencia: 5 años
Costo: $75
Estado: Pendiente
==========================
Estado actualizado: En proceso
```

## Conclusiones Técnicas

**1. Mantenibilidad**
Antes de implementar el autoload, agregar una nueva clase al proyecto significaba
escribir manualmente un `include` o `require` en cada archivo donde se fuera a
utilizar. En proyectos grandes esto se vuelve tedioso y propenso a errores, ya que
una clase olvidada rompe todo el sistema. Con PSR-4 y Composer, basta con crear
el archivo en la carpeta correcta y el autoloader lo encuentra solo.

**2. Eficiencia de Memoria (Lazy Loading)**
El autoloader no carga todas las clases al inicio de la ejecución, sino únicamente
las que se necesitan en ese momento. Esto significa que si el proyecto tiene 50
clases pero una página solo usa 3, solo esas 3 se cargan en memoria. Esto se
traduce en mejor rendimiento y optimización del servidor.

**3. Estandarización**
Siguiendo el estándar PSR-4, la ubicación de cada clase es predecible. El namespace
`Kevyn\Electronica\Modelos\Cliente` le indica a cualquier desarrollador que el archivo
está en `src/Modelos/Cliente.php` sin necesidad de buscar. Esto facilita el trabajo
en equipo y la integración con frameworks modernos como Laravel o Symfony.