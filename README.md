# 🛒 Sistema de Gestión de Inventario

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Breeze](https://img.shields.io/badge/Laravel_Breeze-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

> Aplicación web desarrollada con **Laravel 12** y **PHP 8.2+** que implementa un módulo completo de control de inventario (CRUD) con autenticación segura mediante **Laravel Breeze**.

---

## ✨ Características del Sistema

### 🔐 Autenticación Completa
- Registro e inicio de sesión de usuarios
- Recuperación de credenciales
- Gestión de perfil de cuenta
- Componentes **Blade** + **Tailwind CSS**

### 📦 Operaciones CRUD de Productos
- ➕ **Create** — Registro de nuevos productos
- 📋 **Read** — Listado y consulta del catálogo
- ✏️ **Update** — Edición de información existente
- 🗑️ **Delete** — Eliminación de registros

### 🛡️ Seguridad y Middleware
Todas las rutas del módulo de productos están protegidas con el middleware `auth`, restringiendo el acceso exclusivamente a usuarios autenticados.

### ✅ Validación y Feedback
- Validación estricta en el servidor para todos los formularios
- Alertas de éxito para transacciones correctas
- Listado centralizado de errores en caso de fallos de validación

### 🗄️ Motor de Base de Datos
Almacenamiento mediante **SQLite** nativo — la base de datos completa reside dentro del propio proyecto como un archivo independiente (`database.sqlite`), sin dependencias externas pesadas.

---

## 🗂️ Estructura del Proyecto

```
inventario-laravel/
├── 📁 app/
│   ├── Http/Controllers/
│   │   └── ProductoController.php   # Lógica CRUD
│   └── Models/
│       └── Producto.php             # Modelo Eloquent
├── 📁 database/
│   ├── migrations/                  # Migraciones de tablas
│   └── database.sqlite              # Base de datos SQLite
├── 📁 resources/views/
│   ├── layouts/app.blade.php        # Layout base
│   └── productos/                   # Vistas CRUD
├── 📁 routes/
│   └── web.php                      # Rutas protegidas con auth
└── 📄 .env                          # Configuración del entorno
```

---

## ⚙️ Requisitos del Entorno

| Herramienta | Versión mínima |
|-------------|---------------|
| 🐘 PHP | 8.2+ |
| 🎼 Composer | Latest |
| 🟢 Node.js + NPM | LTS |
| 🗄️ SQLite Driver | Nativo en PHP |

---

## 🚀 Instalación y Despliegue

### 1️⃣ Clonar el repositorio
```bash
git clone https://github.com/jorgeluistriveno/nombre-del-repo.git
cd nombre-del-repo
```

### 2️⃣ Instalar dependencias de PHP
```bash
composer install
```

### 3️⃣ Instalar dependencias de Node
```bash
npm install
```

### 4️⃣ Configurar el entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 5️⃣ Ejecutar migraciones
```bash
php artisan migrate
```

### 6️⃣ Compilar assets frontend
```bash
npm run dev
```

### 7️⃣ Iniciar el servidor local
```bash
php artisan serve
```

> 🌐 Accede a la aplicación en: `http://127.0.0.1:8000`

---

## 🛠️ Tecnologías Utilizadas

- **Laravel 12** — Framework PHP backend
- **Laravel Breeze** — Autenticación lista para producción
- **PHP 8.2+** — Lenguaje de servidor
- **SQLite** — Motor de base de datos embebido
- **Blade** — Motor de plantillas de Laravel
- **Tailwind CSS** — Framework de estilos utilitarios
- **Eloquent ORM** — Manejo de base de datos

---

## 👨‍💻 Autor

**Jorge Luis Triveño Cabrera**  
Ingeniero de Sistemas | Desarrollo Web Backend  
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=flat&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/jorgeluistriveno/)

---

> *"El mejor código es el que funciona, está protegido y es fácil de mantener."* 🚀
