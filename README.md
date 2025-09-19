# CamiVerso

Este proyecto fue desarrollado con el objetivo de comprender y practicar cómo funcionaban las páginas web en PHP nativo utilizando el patrón **MVC** (Modelo-Vista-Controlador) y un **controlador frontal**. Está orientado al aprendizaje de las bases del desarrollo web en PHP tradicional, sin frameworks, utilizando rutas limpias y parámetros GET gestionados por un archivo `.htaccess`.

## ✨ Propósito y contexto

- Aprender el funcionamiento interno de aplicaciones web en PHP antes de la popularización de frameworks modernos.
- Implementar un controlador frontal capaz de recibir peticiones y derivarlas al controlador correspondiente usando parámetros GET obtenidos de una URL limpia.
- Aplicar el patrón MVC para separar la lógica de negocio, presentación y gestión de datos.
- Familiarizarse con la gestión de rutas limpias y reescritura de URL mediante `.htaccess`.

---

## 🚀 Funcionalidades principales

- **Enrutamiento mediante .htaccess:** Las URLs se transforman para ser legibles y los parámetros GET son usados para determinar el controlador y la acción a ejecutar.
- **Controlador frontal:** Toda petición entra por un único punto, que interpreta la ruta y ejecuta el controlador adecuado.
- **Patrón MVC:** Separación clara entre Modelos (gestión de datos), Vistas (presentación) y Controladores (lógica).
- **Gestión básica de vistas:** Renderizado de plantillas PHP según el controlador y la acción.
- **Modularidad:** Es posible añadir nuevos controladores y acciones fácilmente, siguiendo la estructura establecida.

---

## ✅ Requisitos funcionales

1. El sistema debe permitir recibir peticiones en URLs limpias y extraer parámetros GET usando `.htaccess`.
2. Toda petición debe ser gestionada por un controlador frontal, que decide qué controlador y acción ejecutar.
3. Debe existir una separación clara entre Modelos, Vistas y Controladores.
4. El usuario debe poder navegar por distintas rutas de la aplicación y ver vistas diferentes según la acción solicitada.
5. El sistema debe permitir la adición de nuevos controladores y acciones sin modificar el flujo principal.
6. Debe poder mostrar datos dinámicos provenientes de los modelos en las vistas.

---

## 🚦 Requisitos no funcionales

1. **Compatibilidad:** Debe funcionar en entornos con PHP nativo y configuración básica de Apache.
2. **Rendimiento:** Las respuestas deben ser rápidas, sin carga innecesaria de recursos.
3. **Simplicidad:** El código debe ser fácil de entender para estudiantes o personas interesadas en aprender el patrón MVC en PHP.
4. **Escalabilidad:** La estructura debe permitir ampliar funcionalidades sin perder la organización.
5. **Mantenibilidad:** Separación de responsabilidades y uso de buenas prácticas para facilitar el mantenimiento y la evolución del proyecto.
6. **Seguridad básica:** Validación de parámetros GET y manejo adecuado de las rutas para evitar acceso no autorizado a archivos internos.
7. **Presentación:** Uso de CSS para una presentación mínima y clara.

---

## 🏗️ Estructura del proyecto

- `/public`: Punto de entrada, contiene el archivo que actúa como controlador frontal.
- `/controllers`: Controladores PHP responsables de la lógica de cada acción.
- `/models`: Modelos para gestión de datos, si se requiere.
- `/views`: Vistas PHP que muestran la información al usuario.
- `.htaccess`: Archivo de configuración para reescritura de URLs y rutas limpias.

---

## 🧑‍💻 Ejemplos de código

### Enrutamiento con `.htaccess`
```apacheconf name=.htaccess
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.+)$ index.php?url=$1 [QSA,L]
```

### Controlador Frontal (`public/index.php`)
```php name=public/index.php
<?php
$url = isset($_GET['url']) ? $_GET['url'] : 'home/index';
$params = explode('/', $url);
$controller = ucfirst($params[0]) . 'Controller';
$action = isset($params[1]) ? $params[1] : 'index';

require_once '../controllers/' . $controller . '.php';
$ctrl = new $controller();
call_user_func_array([$ctrl, $action], array_slice($params, 2));
?>
```

### Ejemplo de Controlador (`controllers/HomeController.php`)
```php name=controllers/HomeController.php
<?php
class HomeController {
    public function index() {
        $message = "Bienvenido a CamiVerso";
        require '../views/home/index.php';
    }
    public function saludo($nombre = "visitante") {
        $message = "¡Hola, $nombre!";
        require '../views/home/saludo.php';
    }
}
?>
```

### Ejemplo de Vista (`views/home/index.php`)
```php name=views/home/index.php
<!DOCTYPE html>
<html>
<head>
    <title>Inicio - CamiVerso</title>
</head>
<body>
    <h1><?php echo $message; ?></h1>
</body>
</html>
```

### Ejemplo de Modelo (`models/User.php`)
```php name=models/User.php
<?php
class User {
    public function getAll() {
        // Esta función podría devolver datos desde una base de datos.
        return ["Ana", "Luis", "Carlos"];
    }
}
?>
```

### Ejemplo de uso de modelo en un controlador
```php name=controllers/UserController.php
<?php
require_once '../models/User.php';
class UserController {
    public function index() {
        $userModel = new User();
        $users = $userModel->getAll();
        require '../views/user/index.php';
    }
}
?>
```

### Vista para mostrar usuarios (`views/user/index.php`)
```php name=views/user/index.php
<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
</head>
<body>
    <h2>Listado de usuarios</h2>
    <ul>
        <?php foreach($users as $user): ?>
            <li><?php echo $user; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
```

---

## ⚙️ Instalación y uso

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Hugo-Parames-Baeza/CamiVerso.git
   ```
2. Coloca el proyecto en el directorio raíz de tu servidor Apache.
3. Asegúrate de tener activado el módulo `mod_rewrite` de Apache.
4. Accede a la URL principal y navega usando rutas limpias, por ejemplo:
   - `/home/index`
   - `/home/saludo/Luis`
   - `/user/index`

---

## 📚 Aprendizajes

Este proyecto sirvió como base para comprender la arquitectura de aplicaciones web en PHP, el funcionamiento de controladores frontales, el patrón MVC y la gestión de rutas antes de la existencia de frameworks modernos como Laravel o Symfony.

---

**Desarrollado por Hugo Parames Baeza. Proyecto de aprendizaje en PHP nativo.**
