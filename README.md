# Gestión de Productos - Laravel 12

Sistema completo de gestión de proveedores, categorías y productos con autenticación, autorización granular (RBAC) e implementación dual de arquitectura MVC + Clean Architecture.

Desarrollado con **Laravel 12**, **Bootstrap 5.3**, **Livewire 3**, **Spatie Permissions** y **MySQL**.

## Requisitos previos

Antes de comenzar, asegúrate de tener instalados los siguientes programas en tu computadora:

- **PHP 8.2 o superior** — para ejecutar Laravel
- **Composer** — gestor de dependencias de PHP
- **MySQL 8.0 o superior** — base de datos
- **Node.js y npm** — para gestionar dependencias de frontend (opcional)
- **Git** — para clonar el proyecto

## Instalación

### 1. Clonar o descargar el proyecto

```bash
git clone https://github.com/usuario/laravel-products.git
cd laravel_01
```

O si lo tienes como archivo comprimido:

```bash
unzip laravel_01.zip
cd laravel_01
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias de Node.js (opcional)

```bash
npm install
```

### 4. Copiar y configurar el archivo `.env`

```bash
cp .env.example .env
```

Luego edita el archivo `.env` y configura la conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=icacs2026
DB_USERNAME=admin
DB_PASSWORD=3nNsqNSY
```

Reemplaza los valores según tu configuración local de MySQL.

### 5. Generar clave de aplicación

```bash
php artisan key:generate
```

### 6. Ejecutar las migraciones

Crea las tablas en la base de datos:

```bash
php artisan migrate
```

### 7. Popular la base de datos con seeders

Para insertar datos de prueba automáticamente incluyendo roles, permisos y usuarios de demostración:

```bash
php artisan db:seed
```

O si deseas hacer una migración limpia desde cero:

```bash
php artisan migrate:fresh --seed
```

Esto creará:
- **2 roles:** admin, sub
- **15 permisos:** 3 features × 5 actions (index, find, create, update, delete)
- **3 usuarios seeded:**
  - `admin@demo.com` (rol: admin, contraseña: `1234567890`)
  - `sub1@demo.com` (rol: sub, contraseña: `1234567890`)
  - `sub2@demo.com` (rol: sub, contraseña: `1234567890`)
- **10 proveedores**
- **8 categorías**
- **30 productos** con relaciones aleatorias

### 8. Levantar el servidor de desarrollo

```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## Autenticación y Autorización

El sistema implementa autenticación completa con control basado en roles (RBAC) usando Spatie Permissions.

### Roles y Permisos

#### 2 Roles Disponibles

| Rol | Permisos | Descripción |
|-----|----------|-------------|
| **admin** | Todos (15 permisos) | Acceso completo a CRUD de todas las entidades |
| **sub** | Solo lectura (6 permisos) | index, find de providers, categories y products |

#### 15 Permisos Granulares

```
providers: index, find, create, update, delete
categories: index, find, create, update, delete
products: index, find, create, update, delete
```

### Usuarios de Demostración

Para propósitos de desarrollo y demostración, el seeder crea 3 usuarios:

| Email | Rol | Contraseña | Acceso |
|-------|-----|-----------|--------|
| admin@demo.com | admin | 1234567890 | Todas las operaciones |
| sub1@demo.com | sub | 1234567890 | Solo lectura (listas y detalles) |
| sub2@demo.com | sub | 1234567890 | Solo lectura (listas y detalles) |

### Autenticación Web

#### Login

```bash
# Acceder al formulario de login
GET /login
```

Navega a `http://localhost:8000/login` e ingresa con cualquier usuario de demostración.

El navbar mostrará tu nombre de usuario y rol.

#### Logout

```bash
# Cerrar sesión (formulario POST)
POST /logout
```

### Autenticación API (Sanctum)

#### Obtener Token

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@demo.com",
    "password": "1234567890"
  }'
```

**Respuesta:**

```json
{
  "token": "1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c",
  "user": {
    "id": 1,
    "name": "Administrador",
    "email": "admin@demo.com",
    "created_at": "2026-05-27T06:38:48.000000Z"
  }
}
```

#### Usar Token en Requests

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

# Acceder a endpoint protegido
curl -X GET http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $TOKEN"
```

#### Logout API

```bash
TOKEN="tu_token_aqui"

curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer $TOKEN"
```

### Comportamiento de Permisos

#### Usuarios Admin

- ✅ Acceso a **TODOS** los endpoints (GET, POST, PUT, DELETE)
- ✅ Pueden crear, editar y eliminar recursos
- ✅ En las vistas ven todos los botones de acción

#### Usuarios Sub (Lectura)

- ✅ Acceso a **index** (listar) y **find** (ver detalle)
- ❌ **NO pueden** crear, editar o eliminar
- ❌ En las vistas no ven botones create/edit/delete
- ❌ Intentar acceder a create/edit/delete retorna **403 Forbidden**

### Ejemplo: Intento de Operación No Permitida

```bash
# Token de usuario 'sub'
SUB_TOKEN="2|s5E8BaFY60cAPbK3PVANsw7CObzECb5rJXKEKPCQ328c239b"

# Intentar crear un proveedor (falla)
curl -X POST http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $SUB_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@example.com","phone":"123456"}'

# Resultado: 403 Forbidden
```

Pero el mismo usuario SÍ puede listar:

```bash
# Listar proveedores (éxito)
curl -X GET http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $SUB_TOKEN"

# Resultado: 200 OK con array de 10 proveedores
```

## Uso

### Interfaz Web

#### Página de Inicio

`http://localhost:8000/` — Muestra dos secciones:
- **Arquitectura MVC Tradicional:** Acceso a proveedores, categorías y productos con CRUD estándar
- **Arquitectura Limpia (Clean Architecture + Livewire 3):** Mismo CRUD pero con búsqueda en tiempo real

#### Operaciones MVC Estándar

Requiere autenticación (login en `/login`). Las vistas respetan los permisos de cada usuario:

- **Proveedores:** `http://localhost:8000/providers`
  - GET `/providers` — Listar (con paginación)
  - GET `/providers/{id}` — Ver detalles
  - GET `/providers/create` — Formulario crear
  - POST `/providers` — Guardar nuevo
  - GET `/providers/{id}/edit` — Formulario editar
  - PUT `/providers/{id}` — Actualizar
  - DELETE `/providers/{id}` — Eliminar

- **Categorías:** `http://localhost:8000/categories` (mismo patrón)
- **Productos:** `http://localhost:8000/products` (mismo patrón)

#### Operaciones Clean Architecture (Livewire)

Accesibles en `/clean-architecture/`:

- **Proveedores:** `http://localhost:8000/clean-architecture/providers`
  - Búsqueda en tiempo real
  - Mismas operaciones CRUD que MVC
  - Componentes Livewire reactivos

- **Categorías:** `http://localhost:8000/clean-architecture/categories`
- **Productos:** `http://localhost:8000/clean-architecture/products`

### API REST

Todos los endpoints de la API requieren **autenticación con Bearer token** (excepto POST `/login`).

Base URL: `http://localhost:8000/api/v1/`

#### Autenticación API
```
POST   /api/v1/login                — Obtener token Bearer
POST   /api/v1/logout               — Cerrar sesión (requiere token)
```

#### Proveedores
```
GET    /api/v1/providers            — Listar todos (paginado, requiere: providers.index)
POST   /api/v1/providers            — Crear nuevo (requiere: providers.create)
GET    /api/v1/providers/{id}       — Ver detalles (requiere: providers.find)
PUT    /api/v1/providers/{id}       — Actualizar (requiere: providers.update)
DELETE /api/v1/providers/{id}       — Eliminar (requiere: providers.delete)
```

#### Categorías
```
GET    /api/v1/categories           — Listar todos (paginado, requiere: categories.index)
POST   /api/v1/categories           — Crear nuevo (requiere: categories.create)
GET    /api/v1/categories/{id}      — Ver detalles (requiere: categories.find)
PUT    /api/v1/categories/{id}      — Actualizar (requiere: categories.update)
DELETE /api/v1/categories/{id}      — Eliminar (requiere: categories.delete)
```

#### Productos
```
GET    /api/v1/products             — Listar todos (paginado, requiere: products.index)
POST   /api/v1/products             — Crear nuevo (requiere: products.create)
GET    /api/v1/products/{id}        — Ver detalles (requiere: products.find)
PUT    /api/v1/products/{id}        — Actualizar (requiere: products.update)
DELETE /api/v1/products/{id}        — Eliminar (requiere: products.delete)
```

#### API Clean Architecture
```
GET    /api/v1/clean-architecture/providers     — Proveedores (CA)
POST   /api/v1/clean-architecture/providers     — Crear proveedor (CA)
...
```

(Mismo patrón para categorías y productos en Clean Architecture)

### Ejemplos de solicitudes con curl

#### 1. Obtener un token (Admin)

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@demo.com",
    "password": "1234567890"
  }' | jq '.token'
```

**Resultado:** `1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c`

#### 2. Listar proveedores (sin autenticación inicial, pero se requiere token después)

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X GET http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $TOKEN" | jq '.data | length'
```

**Resultado:** `10` (lista paginada)

#### 3. Crear un nuevo proveedor (Admin)

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X POST http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Mi Empresa",
    "email": "contacto@empresa.com",
    "phone": "1234567890"
  }'
```

**Resultado:** `201 Created` con detalles del proveedor

#### 4. Intentar crear con usuario Sub (falla - permisos insuficientes)

```bash
SUB_TOKEN="2|s5E8BaFY60cAPbK3PVANsw7CObzECb5rJXKEKPCQ328c239b"

curl -X POST http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $SUB_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@example.com","phone":"123456"}'
```

**Resultado:** `403 Forbidden` (usuario sub no tiene permiso 'providers.create')

#### 5. Ver detalles de un proveedor

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X GET http://localhost:8000/api/v1/providers/1 \
  -H "Authorization: Bearer $TOKEN" | jq '.name'
```

#### 6. Actualizar un proveedor (Admin)

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X PUT http://localhost:8000/api/v1/providers/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Nombre Actualizado",
    "email": "nuevo@email.com"
  }'
```

#### 7. Eliminar un proveedor (Admin)

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X DELETE http://localhost:8000/api/v1/providers/1 \
  -H "Authorization: Bearer $TOKEN"
```

**Resultado:** `204 No Content`

#### 8. Cerrar sesión

```bash
TOKEN="1|ZIzdrr7Eig0eZPsbD3LYbGaykOEl7c3rfqfYNu5T4ae4999c"

curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer $TOKEN"
```

## Estructura de la Base de Datos

### Relaciones

El proyecto implementa las siguientes relaciones entre entidades:

```
Provider (1) ────────── (N) Product
    ↑                        ↓
    │                    (N:N) Category
    │                    (via tabla pivote category__product)
    └────────── (1) Category
```

**Explicación:**
- Un **Provider** (Proveedor) puede tener **muchos** Products (Productos)
- Un **Product** (Producto) pertenece a **un solo** Provider (Proveedor)
- Un **Product** (Producto) puede pertenecer a **muchas** Categories (Categorías)
- Una **Category** (Categoría) puede tener **muchos** Products (Productos)
- La relación muchos-a-muchos se almacena en la tabla pivote `category__product`

### Tablas

#### `providers`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (Primary Key) | Identificador único |
| name | VARCHAR(255) | Nombre del proveedor |
| email | VARCHAR(255) | Email único (nullable) |
| phone | VARCHAR(255) | Teléfono (nullable) |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

#### `categories`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (Primary Key) | Identificador único |
| name | VARCHAR(255) | Nombre de la categoría |
| slug | VARCHAR(255) | URL amigable (único) |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

#### `products`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (Primary Key) | Identificador único |
| name | VARCHAR(255) | Nombre del producto |
| description | TEXT | Descripción (nullable) |
| price | DECIMAL(10,2) | Precio |
| stock | INT | Cantidad en stock (default: 0) |
| provider_id | INT (Foreign Key) | ID del proveedor (cascada) |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

#### `category__product` (Tabla Pivote)
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (Primary Key) | Identificador único |
| product_id | INT (Foreign Key) | ID del producto (cascada) |
| category_id | INT (Foreign Key) | ID de la categoría (cascada) |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

**Nota:** Las claves foráneas utilizan `cascadeOnDelete()`, por lo que eliminar un proveedor elimina todos sus productos y sus asociaciones con categorías.

## Estructura de Directorios

```
laravel_01/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php                 ← Login/Logout web
│   │   │   ├── ProviderController.php             ← CRUD MVC
│   │   │   ├── CategoryController.php
│   │   │   ├── ProductController.php
│   │   │   └── Api/
│   │   │       ├── AuthController.php             ← Login API (Sanctum)
│   │   │       ├── ProviderController.php         ← API MVC
│   │   │       ├── CategoryController.php
│   │   │       └── ProductController.php
│   │   └── Requests/
│   │       ├── StoreProviderRequest.php           ← Validación form
│   │       ├── UpdateProviderRequest.php
│   │       └── ...
│   ├── Models/
│   │   ├── User.php                              ← Con HasApiTokens, HasRoles
│   │   ├── Provider.php
│   │   ├── Category.php
│   │   └── Product.php
│   └── Src/                                       ← Clean Architecture
│       ├── Provider/
│       │   ├── Domain/
│       │   │   └── Entities/
│       │   │       └── ProviderEntity.php
│       │   ├── Application/
│       │   │   ├── DTOs/
│       │   │   │   ├── CreateProviderDTO.php
│       │   │   │   └── UpdateProviderDTO.php
│       │   │   └── UseCases/
│       │   │       ├── ListProvidersUseCase.php
│       │   │       ├── GetProviderUseCase.php
│       │   │       ├── CreateProviderUseCase.php
│       │   │       ├── UpdateProviderUseCase.php
│       │   │       └── DeleteProviderUseCase.php
│       │   ├── Infrastructure/
│       │   │   ├── Repositories/
│       │   │   │   └── ProviderRepository.php
│       │   │   └── Providers/
│       │   │       └── ProviderServiceProvider.php
│       │   └── Presentation/
│       │       ├── Http/
│       │       │   ├── Controllers/
│       │       │   │   ├── ProviderController.php (Livewire)
│       │       │   │   └── Api/ProviderApiController.php
│       │       │   ├── FormRequests/
│       │       │   └── Livewire/
│       │       │       ├── ProviderIndex.php
│       │       │       ├── ProviderShow.php
│       │       │       ├── ProviderEdit.php
│       │       │       └── ProviderCreate.php
│       │       ├── Routes/
│       │       │   ├── web.php
│       │       │   └── api.php
│       │       └── Views/
│       │           └── ...
│       ├── Category/  ← Misma estructura
│       └── Product/   ← Misma estructura
│
├── routes/
│   ├── web.php                                   ← Rutas web (con auth middleware)
│   └── api.php                                   ← Rutas API (con auth:sanctum)
│
├── resources/views/
│   ├── auth/
│   │   └── login.blade.php                      ← Formulario login
│   ├── layouts/
│   │   └── app.blade.php                        ← Layout con navbar y user dropdown
│   ├── providers/
│   │   ├── index.blade.php                      ← Con @can guards
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── categories/  ← Misma estructura
│   └── products/    ← Misma estructura
│
├── database/
│   ├── migrations/
│   │   ├── create_permission_tables.php          ← Spatie Permissions
│   │   ├── create_personal_access_tokens_table.php  ← Sanctum
│   │   ├── create_providers_table.php
│   │   ├── create_categories_table.php
│   │   ├── create_products_table.php
│   │   └── create_category__product_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RolePermissionSeeder.php             ← Roles y permisos
│       ├── UserSeeder.php                       ← Usuarios demo
│       ├── ProviderSeeder.php
│       ├── CategorySeeder.php
│       └── ProductSeeder.php
│
├── bootstrap/
│   └── app.php                                   ← Middleware aliases Spatie
│
├── config/
│   ├── permission.php                           ← Spatie config
│   └── sanctum.php                              ← Sanctum config
│
├── storage/
│   └── api-docs/
│       └── api-docs.json                        ← OpenAPI 3.0.0 spec
│
└── .env                                         ← Variables de entorno
```

## Validaciones

La aplicación implementa validaciones tanto en el servidor como en los formularios:

### Proveedor
- **Nombre:** requerido, máximo 255 caracteres
- **Email:** opcional, debe ser email válido, único en la tabla
- **Teléfono:** opcional, máximo 20 caracteres

### Categoría
- **Nombre:** requerido, máximo 255 caracteres
- **Slug:** requerido, único en la tabla, máximo 255 caracteres

### Producto
- **Nombre:** requerido, máximo 255 caracteres
- **Descripción:** opcional, texto libre
- **Precio:** requerido, número decimal, mínimo 0
- **Stock:** requerido, número entero, mínimo 0
- **Proveedor:** requerido, debe existir en la tabla `providers`
- **Categorías:** opcional, debe ser array de IDs válidos de categorías

## Características

### Arquitectura y Patrones
✅ **Doble arquitectura:** MVC tradicional + Clean Architecture con Livewire 3
✅ CRUD completo para proveedores, categorías y productos
✅ Relaciones muchos-a-muchos con tabla pivote personalizada
✅ Domain-Driven Design (DDD) en Clean Architecture
✅ Patrón Repository para acceso a datos
✅ Use Cases para encapsular lógica de negocio
✅ DTOs para comunicación entre capas

### Autenticación y Autorización
✅ **Autenticación web** con sesiones Laravel
✅ **Autenticación API** con Laravel Sanctum (tokens Bearer)
✅ **Control basado en roles (RBAC)** con Spatie Permissions
✅ **15 permisos granulares** (5 actions × 3 features)
✅ **2 roles predefinidos:** admin (acceso total) y sub (lectura)
✅ **3 usuarios de demostración** seeded automáticamente
✅ Protección de rutas web (`auth` middleware)
✅ Protección de API (`auth:sanctum` middleware)
✅ Guards en vistas Blade (`@can` directives)
✅ Autorización en controladores (`$this->authorize()`, `abort_if()`)

### API y Documentación
✅ API REST con endpoints para todas las operaciones
✅ Documentación OpenAPI 3.0.0 en `/storage/api-docs/api-docs.json`
✅ Endpoints separados para MVC y Clean Architecture
✅ Validaciones con Form Requests

### Frontend
✅ Paginación en listas (10 elementos por página, Bootstrap 5.3)
✅ Vistas Livewire 3 reactivas con búsqueda en tiempo real
✅ Vistas Blade con Bootstrap 5.3 y diseño responsivo
✅ Navbar con autenticación y dropdown de usuario
✅ Formularios con validación frontend y backend
✅ Validaciones de formularios con mensajes en español

### Base de Datos
✅ Eliminación en cascada (al borrar proveedor se borran sus productos)
✅ Seeders con datos de prueba (Faker)
✅ Migraciones con verificación de existencia de tablas
✅ Tabla de permisos y roles (Spatie)
✅ Tabla de tokens API (Sanctum)

## Solución de Problemas

### Error de conexión a la base de datos

Verifica que:
1. MySQL está en ejecución
2. Los datos en `.env` son correctos (host, puerto, usuario, contraseña)
3. La base de datos existe: `icacs2026`

```bash
# Ver estado de MySQL (en Mac)
brew services list

# Iniciar MySQL (si está detenido)
brew services start mysql
```

### Las migraciones no se ejecutan

```bash
# Verificar qué migraciones se han ejecutado
php artisan migrate:status

# Si hay problemas, hacer rollback y reintentar
php artisan migrate:reset
php artisan migrate
```

### Error "tabla no existe"

Asegúrate de haber ejecutado:

```bash
php artisan migrate
```

### Las vistas no cargan Bootstrap

Bootstrap 5.3 se carga desde CDN. Verifica tu conexión a internet. Si prefieres instalarlo localmente:

```bash
npm install bootstrap
```

### Error 403 al intentar operaciones

**Síntoma:** Obtuviste un 403 cuando intentaste crear/editar/eliminar.

**Causa:** Tu usuario no tiene el permiso requerido.

**Solución:**
1. Verifica que estés logueado con un usuario admin
2. Verifica el rol del usuario:
   ```bash
   php artisan tinker
   >>> App\Models\User::where('email','tu@email.com')->first()->getRoleNames()
   ```
3. Si es 'sub', solo tienes permisos de lectura (index, find)

### Error "419 Page Expired" al hacer login

**Síntoma:** El formulario de login falla con "Page Expired"

**Causa:** Token CSRF expirado o sesión no inicializada

**Solución:**
1. Limpia la caché:
   ```bash
   php artisan cache:clear
   php artisan route:cache
   ```
2. Borra cookies del navegador para http://localhost:8000
3. Intenta nuevamente

### API retorna 401 Unauthorized

**Síntoma:** Endpoint API retorna 401 sin token o con token inválido

**Causa:** Token no está siendo enviado o es inválido

**Solución:**
1. Verifica que enviaste el header `Authorization: Bearer TOKEN_AQUI`
2. Verifica que el token sea válido:
   ```bash
   # Obtén uno nuevo
   curl -X POST http://localhost:8000/api/v1/login \
     -H "Content-Type: application/json" \
     -d '{"email":"admin@demo.com","password":"1234567890"}'
   ```
3. Verifica que el token no haya expirado (Sanctum no expira tokens por defecto)

### Livewire no funciona (componentes estáticos)

**Síntoma:** Los componentes Livewire no reaccionan a cambios

**Causa:** Livewire no está cargando correctamente

**Solución:**
1. Verifica que `@livewireStyles` y `@livewireScripts` están en layout
2. Limpia caché:
   ```bash
   php artisan livewire:clear-cache
   ```
3. Verifica la consola del navegador para errores JavaScript

### Los permisos no se aplican

**Síntoma:** Los botones de acción aparecen cuando no deberían

**Causa:** El usuario no está autenticado o los permisos no se cargaron

**Solución:**
1. Verifica que estés logueado:
   ```blade
   @auth
     {{ Auth::user()->name }}
   @endauth
   ```
2. Verifica que los permisos se asignaron:
   ```bash
   php artisan tinker
   >>> App\Models\User::find(2)->getAllPermissions()->pluck('name')
   ```

## Primeros Pasos Después de la Instalación

### 1. Verifica que todo esté funcionando

```bash
# Servidor corriendo
php artisan serve
# Accede a http://localhost:8000
```

### 2. Prueba la autenticación web

```bash
# Haz clic en la página de inicio
# Serás redirigido a /login
# Ingresa con: admin@demo.com / 1234567890
```

### 3. Explora las arquitecturas

- **MVC:** Haz click en "Proveedores" en la sección "Arquitectura MVC Tradicional"
- **Clean Architecture:** Haz click en "Proveedores" en la sección "Clean Architecture + Livewire 3"

### 4. Prueba la API con tokens

```bash
# Obtén un token
TOKEN=$(curl -s -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.com","password":"1234567890"}' | jq -r '.token')

# Prueba un endpoint
curl -X GET http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $TOKEN" | jq '.data | length'
```

### 5. Prueba restricciones de permisos

```bash
# Intenta crear un proveedor con usuario 'sub'
SUB_TOKEN=$(curl -s -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"sub1@demo.com","password":"1234567890"}' | jq -r '.token')

# Esto debe fallar con 403
curl -X POST http://localhost:8000/api/v1/providers \
  -H "Authorization: Bearer $SUB_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@example.com"}'
```

## Comandos Útiles

```bash
# Ver todas las rutas disponibles
php artisan route:list

# Ver lista de roles y permisos
php artisan tinker
>>> Spatie\Permission\Models\Role::all()
>>> Spatie\Permission\Models\Permission::all()
exit

# Verificar usuarios y sus roles
php artisan tinker
>>> App\Models\User::with('roles')->get()
exit

# Limpiar caché
php artisan cache:clear

# Ver logs
tail -f storage/logs/laravel.log

# Crear un nuevo modelo, migración y controlador en un comando
php artisan make:model NombreModelo -mcr

# Ejecutar un seeder específico
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=UserSeeder

# Resetear la base de datos y re-seedear
php artisan migrate:fresh --seed

# Ver estado de migraciones
php artisan migrate:status
```

## Tecnologías utilizadas

### Backend
- **Laravel 12** — Framework full-stack
- **PHP 8.2** — Lenguaje de programación
- **Eloquent ORM** — Mapeo objeto-relacional
- **Laravel Sanctum** — Autenticación API con tokens
- **Spatie Permissions** — Control basado en roles y permisos
- **Livewire 3** — Componentes reactivos PHP

### Frontend
- **Blade** — Motor de plantillas Laravel
- **Bootstrap 5.3** — Framework CSS (via CDN)
- **JavaScript** — Interactividad

### Base de Datos
- **MySQL 8.0** — Base de datos relacional

### Patrones y Arquitectura
- **MVC** — Modelo Vista Controlador (estándar Laravel)
- **Clean Architecture** — Capas independientes (Domain, Application, Infrastructure, Presentation)
- **Repository Pattern** — Abstracción de acceso a datos
- **Use Cases** — Encapsulación de lógica de negocio
- **DTOs** — Data Transfer Objects para comunicación entre capas

## Objetivos Educativos

Este proyecto fue desarrollado como ejercicio integral de aprendizaje en Laravel 12, cubriendo:

✅ **Arquitectura MVC:** Controladores, modelos, vistas y rutas tradicionales
✅ **Clean Architecture:** Separación de capas, DDD, repositorios y use cases
✅ **Bases de Datos:** Migraciones, relaciones, seeders y pivotes personalizados
✅ **Autenticación:** Sesiones web, tokens API, roles y permisos
✅ **Validación:** Form Requests, custom rules, mensajes en español
✅ **API REST:** Endpoints documentados, manejo de errores, autenticación
✅ **Frontend:** Blade templating, Livewire reactivo, Bootstrap styling
✅ **Testing:** Seeders y verificación de funcionalidad

## Flujo de Ejercicio Completo

Para repetir el ejercicio desde cero:

1. **Instalación inicial:** Sigue los pasos 1-8 en la sección Instalación
2. **Verificación de datos:** Usa `php artisan tinker` para verificar roles/usuarios/permisos
3. **Pruebas web:** Inicia sesión con cada rol y verifica acceso
4. **Pruebas API:** Obtén tokens y prueba endpoints con diferentes usuarios
5. **Pruebas de restricción:** Intenta operaciones sin permisos y verifica 403
6. **Exploración de código:** Navega por:
   - `app/Http/Controllers/` — Lógica MVC
   - `app/Src/*/` — Clean Architecture
   - `routes/web.php` y `routes/api.php` — Definición de rutas
   - `database/seeders/` — Datos y configuración inicial

## Estructura Completa Entendida

Al completar este ejercicio, comprenderás:

- Cómo estructura Laravel las aplicaciones con MVC
- Cómo implementar Clean Architecture en Laravel
- Cómo usar Spatie Permissions para control granular
- Cómo proteger APIs con Sanctum
- Cómo implementar RBAC (Role-Based Access Control)
- Cómo usar Livewire para componentes reactivos
- Cómo organizar migrations, seeders y relaciones
- Cómo validar en backend con Form Requests
- Cómo hacer responder una aplicación a diferentes niveles de acceso

## Extensiones Posibles

Para continuar aprendiendo, puedes:

1. **Agregar más roles:** Ej. "moderator", "viewer", etc.
2. **Implementar auditoría:** Log de quién cambió qué y cuándo
3. **Agregar notificaciones:** Email cuando se crean nuevos productos
4. **Implementar búsqueda:** Full-text search en productos
5. **Agregar estadísticas:** Dashboard con gráficos de ventas
6. **Tests automatizados:** Feature tests, unit tests
7. **API avanzada:** Filtros, ordenamiento, búsqueda
8. **OAuth:** Autenticación con GitHub, Google, etc.

## Autor

Desarrollado como ejercicio integral de aprendizaje en Laravel 12.

## Licencia

Este proyecto es de código abierto bajo licencia MIT.

---

**¿Necesitas ayuda?** Revisa la sección de "Solución de Problemas" o verifica que hayas completado todos los pasos de instalación en orden.

**¿Encontraste un error?** Por favor, abre un issue en GitHub con detalles del problema y los pasos para reproducirlo.
