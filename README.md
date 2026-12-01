# Distribuidora Halcón - Sistema de Gestión y Rastreo de Pedidos

Plataforma web para la automatización de procesos internos, control logístico y seguimiento de pedidos en tiempo real para clientes y personal operativo.

---

## Información del Proyecto
- **Desarrollador:** Maximus Cristian Hernandez Garcia
- **Rol:** Análisis de Requerimientos, Arquitectura de Software, Modelado de Datos y Desarrollo Full Stack

---

## Alcance del Sistema
- **Portal Público de Clientes:** Rastreo de pedidos mediante número de cliente y folio de factura.
- **Control de Acceso Basado en Roles (RBAC):** Módulos administrativos para Ventas, Compras, Almacén, Ruta y Administración.
- **Ciclo de Vida del Pedido:** Flujo secuencial guiado (*Ordered* ➔ *In process* ➔ *In route* ➔ *Delivered*).
- **Gestión de Evidencias en Ruta:** Registro fotográfico de unidad cargada y comprobante de entrega en destino.
- **Auditoría y Seguridad:** Borrado lógico (*soft delete*) y pantalla de restauración de pedidos.

---

## Tecnologías Utilizadas
- **Backend:** PHP 8.2+, Laravel 11
- **Autenticación y Seguridad API:** Laravel Sanctum (Tokens Bearer) + Middleware personalizado `CheckRole`
- **Base de Datos:** MySQL (Eloquent ORM, Migraciones, Seeders y Factories)
- **Frontend:** Blade Templates, Vite, Tailwind CSS / CSS personalizado, JavaScript
- **Pruebas y Control de Versiones:** Postman, Git & GitHub (GitFlow + Conventional Commits)

---

## Instalación, Configuración y Ejecución

### Requisitos Previos
- PHP >= 8.2 con extensiones habilitadas (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- MySQL / MariaDB (XAMPP, Laragon o servicio local)
- Node.js y NPM

### Pasos de Instalación
1. **Clonar el repositorio y entrar a la carpeta del código fuente:**
   - `git clone https://github.com/CristhianMA/halcon-distribution-system.git`
   - `cd halcon-distribution-system/src`
2. **Instalar dependencias de PHP y compilar recursos frontend:**
   - `composer install`
   - `npm install && npm run build`
3. **Crear el archivo de entorno y generar la clave de aplicación:**
   - `cp .env.example .env`
   - `php artisan key:generate`
4. **Configurar la base de datos en `src/.env`:**
   - Crea una base de datos vacía en MySQL llamada `halcon_db` y configura `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=halcon_db`, `DB_USERNAME=root` y tu contraseña local en `DB_PASSWORD=` (sin subir el archivo `.env` al repositorio).
5. **Ejecutar migraciones, seeders y enlazar almacenamiento público:**
   - `php artisan migrate --seed`
   - `php artisan storage:link` *(indispensable para visualizar las fotografías de evidencia de entrega)*
6. **Levantar el servidor local:**
   - `php artisan serve` (disponible en `http://127.0.0.1:8000`).

---

## Roles del Sistema y Permisos

| Rol | Responsabilidades y Permisos |
| :--- | :--- |
| **Admin (Administrador)** | Acceso total: CRUD de empleados, asignación de roles, creación, consulta, edición, borrado lógico y restauración de pedidos. |
| **Sales (Ventas)** | Creación de pedidos, consulta de órdenes, edición de datos de entrega y eliminación lógica de pedidos. |
| **Warehouse (Almacén)** | Consulta de pedidos activos y actualización de estatus operativo (*Ordered* ➔ *In process*). |
| **Route (Ruta)** | Consulta de pedidos asignados, actualización de entrega (*In route* ➔ *Delivered*) y carga de evidencia fotográfica. |
| **Purchasing (Compras)** | Consulta y seguimiento de pedidos para control de abastecimiento e inventario. |

---

## Ciclo de Vida del Pedido

1. **`Ordered` (Ordenado):** **Ventas** o **Admin** registra el pedido asociándolo a un cliente y un folio de factura.
2. **`In process` (En proceso):** **Almacén** recibe la orden, surte los productos y prepara la carga.
3. **`In route` (En ruta):** El operador de **Ruta** inicia el traslado hacia el domicilio de entrega.
4. **`Delivered` (Entregado):** El operador de **Ruta** adjunta la evidencia fotográfica de entrega y cierra el pedido; a partir de aquí el cliente puede ver tanto el estatus como la fotografía en el portal público.

*(Desde el panel administrativo, cualquier orden puede archivarse mediante **borrado lógico** y restaurarse desde la sección de **Pedidos Archivados**).*

---

## Diagrama Entidad-Relación (DER)

A continuación se presenta el modelo relacional implementado en la base de datos MySQL mediante migraciones de Laravel:

![Diagrama Entidad-Relación](docs/diagrams/Diagrama%20Entidad-Relación%20(DER).png)

---

## Documentación de la API (Evidencia 2 y Evidencia 3)

La API está protegida mediante **Laravel Sanctum** (`Authorization: Bearer <TOKEN>`) y el middleware `CheckRole` (`role:...`), devolviendo `401 Unauthenticated` cuando falta el token y `403 Forbidden` cuando el rol no tiene autorización.

### Endpoints Implementados

| Método | Endpoint | Controlador / Acción | Descripción |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | `AuthController@login` | Autentica credenciales y devuelve un token Bearer personal |
| `POST` | `/api/orders/track` | `OrderController@trackOrder` | Rastreo público por número de cliente y folio de factura |
| `GET` | `/api/me` | `AuthController@me` | Devuelve el perfil y rol del usuario autenticado (`auth:sanctum`) |
| `POST` | `/api/logout` | `AuthController@logout` | Revoca el token Bearer activo del usuario (`auth:sanctum`) |
| `GET` | `/api/users` | `UserController@index` | Listado paginado de usuarios (`Admin`) |
| `POST` | `/api/users` | `UserController@store` | Registro de usuario con validación y asignación de rol (`Admin`) |
| `GET` | `/api/users/{id}` | `UserController@show` | Consulta de usuario por ID con relación de rol (`Admin`) |
| `PUT` | `/api/users/{id}` | `UserController@update` | Actualización de datos de usuario (`Admin`) |
| `DELETE` | `/api/users/{id}` | `UserController@destroy` | Eliminación de usuario (`Admin`) |
| `GET` | `/api/orders` | `OrderController@index` | Listado general de órdenes paginado |
| `POST` | `/api/orders` | `OrderController@store` | Creación de orden asociada a cliente y usuario (`Admin`, `Sales`) |
| `GET` | `/api/orders/{id}` | `OrderController@show` | Consulta de orden por ID cargando relaciones (`customer`, `user`) |
| `GET` | `/api/orders/invoice/{invoice}` | `OrderController@searchByInvoice` | Búsqueda directa por folio de factura |
| `PUT` | `/api/orders/{id}` | `OrderController@update` | Modificación de estatus (`In route`, etc.) y datos de entrega |
| `DELETE` | `/api/orders/{id}` | `OrderController@destroy` | Borrado lógico (*soft delete*) de la orden (`Admin`, `Sales`) |
| `GET` | `/api/orders/archived` | `OrderController@archived` | Consulta del histórico de órdenes archivadas |

### Flujo de Pruebas en Postman
1. **POST `/api/users`:** Registro de operador (`Operador Entrega`), asignándole `role_id: 1` y obteniendo el `id: 5`.
2. **POST `/api/orders`:** Creación de orden asignada al nuevo usuario (`user_id: 5`), con folio `"99901"`, estatus `"Ordered"` y generación del `id: 51`.
3. **GET `/api/orders/51`:** Consulta individual verificando persistencia y relaciones con cliente y operador.
4. **GET `/api/orders/invoice/99901`:** Búsqueda y validación por folio de factura.
5. **PUT `/api/orders/51`:** Actualización de estatus a `"In route"` y cambio de dirección de entrega.
6. **GET `/api/orders/51`:** Verificación de cambios reflejados en base de datos.
7. **DELETE `/api/orders/51`:** Ejecución de borrado lógico (*soft delete*) mediante Eloquent.
8. **GET `/api/orders/archived`:** Comprobación de la orden `51` archivada con marca temporal en `deleted_at`.

---

## Autenticación de Empleados y Control por Roles (Actividad 13)

El registro público (`/register`) se encuentra deshabilitado (`404 Not Found`) para impedir el alta de usuarios externos. El acceso al portal administrativo es exclusivo para personal registrado mediante `/login`.

### Credenciales de Prueba (`php artisan migrate --seed`)
> **Nota de seguridad:** Estas credenciales corresponden únicamente al entorno local de pruebas generado por `UserSeeder`. No existen secretos ni contraseñas reales de producción en el repositorio.

| Rol | Nombre | Correo Corporativo | Contraseña |
| :--- | :--- | :--- | :--- |
| **Admin** | Carlos Administrador | `admin@halcon.com` | `password123` |
| **Almacén** | Usuario Almacén | `almacen@halcon.com` | `password123` |
| **Ruta** | Route | `ruta@halcon.com` | `password123` |

### Rutas Web Protegidas

| Método | Ruta | Middleware | Descripción |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | Público | Pantalla de rastreo de órdenes para clientes |
| `GET` | `/login` | `guest` | Formulario de inicio de sesión para empleados |
| `GET` | `/dashboard` | `auth` | Panel administrativo dinámico según el rol asignado |
| `GET` | `/admin/users` | `auth`, `role:Admin` | Gestión completa (CRUD) de empleados y asignación de roles |

---

## Flujo de Trabajo en Git (GitFlow)
- `main`: Rama de producción con versiones estables.
- `develop`: Rama de integración principal.
- `feature/<nombre>`: Ramas por funcionalidad específica (ej. `feature/auth-rbac`, `feature/order-tracking`).

### Convención de Commits (Conventional Commits)
- `feat:` Nueva funcionalidad para el usuario.
- `fix:` Corrección de errores.
- `docs:` Cambios o adición de documentación y diagramas.
- `style:` Ajustes visuales o de formato sin alterar lógica.
- `refactor:` Optimización de código sin alterar comportamiento.

---

## Estructura del Repositorio
- `/docs`: Especificación de requerimientos y diagramas del sistema (BPMN, UML, DER).
- `/src`: Código fuente de la solución desarrollado en Laravel.