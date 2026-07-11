# Sistema de Gestión de Inventario con Autenticación

Este proyecto consiste en una aplicación web desarrollada bajo el framework Laravel 12 y PHP 8.2+. Implementa un módulo completo de control de inventario (CRUD) acoplado a un sistema de autenticación seguro provisto por la biblioteca oficial Laravel Breeze.

## Características del Sistema

- **Módulo de Autenticación:** Incorpora interfaces y lógica de backend para el registro de nuevos usuarios, inicio de sesión, recuperación de credenciales y gestión del perfil de cuenta a través de componentes Blade y Tailwind CSS.

- **Operaciones CRUD:** Permite realizar el control total sobre la entidad de productos mediante las operaciones de creación (Create), lectura (Read), actualización (Update) y eliminación (Delete).

- **Seguridad y Middleware:** Todas las rutas asociadas al módulo de productos se encuentran protegidas mediante el middleware de autenticación (`auth`). Esto restringe el acceso al catálogo exclusivamente a usuarios que hayan iniciado sesión en la plataforma.

- **Validación y Feedback:** El sistema cuenta con mecanismos estrictos de validación en el servidor para los datos de entrada de los formularios. Asimismo, implementa una sección centralizada en el diseño para desplegar alertas de éxito ante transacciones correctas o listas de errores en caso de fallos de validación.

- **Motor de Base de Datos Eficiente:** Se migró el almacenamiento local hacia el motor nativo **SQLite**, permitiendo que la base de datos completa resida dentro del propio proyecto en un archivo independiente (`database.sqlite`), optimizando el rendimiento y agilizando el despliegue local sin dependencias externas pesadas.

## Requisitos del Entorno

Para el correcto despliegue e infraestructura del proyecto local, se requiere contar con el siguiente software instalado:

- PHP (Versión mínima 8.2)
- Composer (Gestor de dependencias de PHP)
- Node.js junto con NPM (Gestor de paquetes de Node)
- Driver de SQLite (Habilitado de manera nativa en la instalación global de PHP)

## Instrucciones de Instalación y Despliegue

Siga detenidamente los siguientes pasos para configurar el entorno de desarrollo local desde cero:

### 1. Preparación del Directorio
Descargue o clone los archivos de la aplicación dentro de la carpeta local de su preferencia en el sistema operativo.

### 2. Instalación de Dependencias de Backend
Abra una interfaz de línea de comandos en la raíz del proyecto y ejecute el siguiente comando para descargar los paquetes de PHP requeridos:

```bash
composer install