# Tienda de Camisetas en PHP (MVC nativo)

Este proyecto consiste en una **aplicación web de e-commerce** desarrollada en **PHP nativo**, utilizando el patrón **MVC (Modelo-Vista-Controlador)** y un **controlador frontal (`index.php`)** para gestionar el enrutamiento de la aplicación mediante parámetros en la URL.

## Características principales

- **Autenticación y gestión de usuarios**:
  - Registro y login propios implementados en PHP.
  - Mantenimiento de sesión para usuarios autenticados.
- **Roles diferenciados**:
  - **Administrador**:
    - Gestión de productos (CRUD completo).
    - Gestión de categorías.
    - Gestión de pedidos.
    - Cierre de sesión.
  - **Usuario cliente**:
    - Navegación por el catálogo de camisetas.
    - Añadir productos al carrito.
    - Realizar pedidos (solo disponible para usuarios logueados).
- **Gestión de pedidos**:
  - Almacenamiento de pedidos en una **base de datos relacional** (**MariaDB/MySQL**).
  - Relación entre usuarios, productos y líneas de pedido.
- **Controlador frontal (`index.php`)** que centraliza las peticiones y redirige a controladores y acciones correspondientes.
- **Seguridad básica**:
  - Validación de login y permisos según rol.
  - Cierre de sesión seguro.

## Arquitectura del proyecto

El proyecto está organizado siguiendo el patrón **MVC**:
- /controllers -> Controladores de la aplicación (Usuario, Producto, Pedido, etc.)
- /models -> Modelos de la base de datos (clases PHP que interactúan con MariaDB/MySQL)
- /views -> Vistas HTML con lógica mínima
- /index.php -> Controlador frontal y punto de entrada de la aplicación
- /.htaccess -> Reescritura de URLs para una navegación limpia


## Tecnologías utilizadas

- **Lenguaje backend**: PHP 8+
- **Base de datos**: MariaDB / MySQL
- **Patrón de arquitectura**: MVC con controlador frontal
- **Servidor local**: WAMP / XAMPP
- **Gestión de sesiones**: PHP nativo

## Objetivo del proyecto

Este desarrollo se ha centrado en el **funcionamiento interno de un e-commerce sin frameworks externos**, priorizando la **lógica de negocio, la separación de responsabilidades y la interacción con la base de datos** antes que el diseño visual en CSS.

## Conceptos aplicados

- Organización de un proyecto en **MVC nativo**.
- Implementación de **login/registro** con control de roles.
- **CRUD** de productos, categorías y pedidos.
- Uso de **sesiones** en PHP para autenticación.
- Trabajo con **bases de datos relacionales** en un contexto real de comercio electrónico.

---

Proyecto desarrollado como ejercicio de práctica para comprender en profundidad cómo funcionan las tiendas online **desde cero con PHP nativo**, sin recurrir a frameworks.
