# SISTEMA DE VENTAS BASICO CON FACTURACIÓN EN LÍNEA

## Crear Estructura de archivos del proyecto

```txt
├── Assets/
│   ├── css
│   ├── img
│   ├── plugins/
│   │   ├── jquery/
│   │   │   └── jquery.min.js
│   │   └── sweetalert2/
│   │       ├── sweetalert2.all.min.js
│   │       └── sweetalert2.all.min.css
│   └── js/
│       ├── scripts/
│       │   ├── functions_login.js
│       │   ├── functions_dashboard.js
│       │   └── functions_usuarios.js
│       └── adminlte.js
├── Config/
│   └── Config.php
├── Libraries/
│   └── Core/
│       ├── Autoload.php
│       ├── Conexion.php
│       ├── Controllers.php
│       ├── Load.php
│       ├── Mysql.php
│       └── Views.php
├── Controllers/
│   ├── Errors.php
│   ├── Clientes.php
│   ├── Usuarios.php
│   └── Inicio.php
├── Models/
│   ├── UsuariosModel.php
│   └── HomeModel.php
├── Views/
# CURSO CURSO - SISTEMA DE VENTAS CON FACTURACIÓN EN LÍNEA

## Crear Estructura de archivos del proyecto

```txt
├── Assets/
│   ├── css
│   ├── img
│   ├── plugins/
│   │   ├── jquery/
│   │   │   └── jquery.min.js
│   │   └── sweetalert2/
│   │       ├── sweetalert2.all.min.js
│   │       └── sweetalert2.all.min.css
│   └── js/
│       ├── scripts/
│       │   ├── Login/
│       │   │   └── functions_login.js
│       │   ├── Dashboard/
│       │   │   └── functions_dashboard.js
│       │   └── Usuarios/
│       │       └── functions_usuarios.js
│       └── adminlte.js
├── Config/
│   └── Config.php
├── Libraries/
│   └── Core/
│       ├── Autoload.php
│       ├── Conexion.php
│       ├── Controllers.php
│       ├── Load.php
│       ├── Mysql.php
│       └── Views.php
├── Controllers/
│   ├── Errors.php
│   ├── Clientes.php
│   ├── Usuarios.php
│   └── Inicio.php
├── Models/
│   ├── UsuariosModel.php
│   └── HomeModel.php
├── Views/
│   ├── Template/
│   │   ├── Modals/
│   │   ├── footerAdmin.php
│   │   ├── headerAdmin.php
│   │   └── navAdmin.php
│   ├── Errors/
│   │   └── error.php
│   ├── Clientes/
│   │   └── clientes.php
│   ├── Usuarios/
│   │   └── usuarios.php
│   └── index.php
├── .htaccess
└── index.php
```

### Modulo Usuarios

![Modulo Usuarios](Assets/modulos/image.png)

### Modulo Clientes

![Modulo Clientes](Assets/modulos/image-1.png)

## Comenzando 🚀

_Estas instrucciones te permitirán obtener una copia del proyecto en funcionamiento en tu máquina local para propósitos de desarrollo y pruebas._

### Prerequisitos 📚

```
Versión de PHP: 8.2.12
Versión de Apache: 2.4.54
```

### Instalación 🔧

#### Mediante XAMPP📦

Necesitas instalar la versión 3.3.0 de XAMPP que incluye los siguiente:

```
Versión de XAMPP Control Panel: v3.3.0 [Compiled: Apr 6th 2021 ]
XAMPP Version: 8.2.12
Versión de PHP: 8.2.12
Versión de Apache: 2.4.58 (Win64)
OpenSSL: 3.1.3
```

Una vez instalado XAMPP, clona el repositorio de este proyecto en la ruta `C:\xampp\htdocs`. 

```
git clone https://github.com/alvinoDev/facturacion.git
```

##### Despliegue 📦

Inicia XAMPP y ve a un navegador web, y abre el proyecto.

```
http://localhost/facturacion/
```

## Construido con 🛠️

* [XAMPP](https://www.apachefriends.org/) - Servidor web
* [Docker](https://www.docker.com/) - Contenedores
* [Apache](https://httpd.apache.org/) - Servidor web
* [MariaDB](https://mariadb.org/) - Base de datos
* [PHP](https://www.php.net/) - Lenguaje de programación
* [Composer](https://getcomposer.org/) - Manejador de dependencias
* [MySQL Workbench](https://dev.mysql.com/downloads/workbench/) - Administrador de base de datos
* [PHPMyAdmin](https://www.phpmyadmin.net/) - Administrador de base de datos
* [Bootstrap 4](https://getbootstrap.com/) - Frameworks de desarrollo
* [Font Awesome](https://fontawesome.com/) - Iconos
* [Google Fonts](https://fonts.google.com/) - Fuentes
* [AdminLTE](https://adminlte.io/themes/v3/index.html) - Plantilla de diseño

---
Creado por [alvinoDev](https://github.com/alvinoDev)