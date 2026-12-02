# 🚀 API REST en PHP

API REST desarrollada en **PHP puro** con autenticación **JWT**, registro de usuarios, CRUD de productos y conexión a **MySQL** mediante **PDO**.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?logo=mysql&logoColor=white)
![JWT](https://img.shields.io/badge/Auth-JWT-000000?logo=jsonwebtokens&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-885630?logo=composer&logoColor=white)

---

## ✨ Características

- 🔐 **Autenticación JWT**: todas las rutas están protegidas con un token `Bearer`, excepto el registro.
- 👤 **Registro de usuarios**.
- 📦 **CRUD de productos**: crear, listar, actualizar y eliminar.
- 🗄️ **MySQL con PDO** y consultas preparadas.
- ⚙️ **Configuración por variables de entorno** (`.env`), fuera del control de versiones.
- 🧱 **Arquitectura con controladores** separados por responsabilidad (`AuthControler`, `UserController`, `ProductControler`).
- 📨 **Respuestas JSON** con códigos HTTP adecuados (`401`, `404`, `405`, `500`).

---

## 🛠️ Tecnologías

| Tecnología | Uso |
| --- | --- |
| PHP | Lenguaje del backend |
| MySQL | Base de datos |
| PDO | Acceso a datos |
| JWT | Autenticación basada en tokens |
| Composer | Gestión de dependencias |

---

## 📁 Estructura del proyecto

```
api-rest-php/
├── config/              # Configuración (conexión a la base de datos)
├── public/
│   └── index.php        # Punto de entrada y enrutador
├── src/
│   ├── AuthControler.php
│   ├── UserController.php
│   └── ProductControler.php
├── .env                 # Variables de entorno (no se sube al repo)
├── composer.json
└── composer.lock
```

---

## ⚙️ Instalación

### Requisitos

- PHP 8 o superior
- MySQL / MariaDB
- Composer

### Pasos

1. **Clona el repositorio**

   ```bash
   git clone git@github.com:haiberdelgadodev/api-rest-php.git
   cd api-rest-php
   ```

2. **Instala las dependencias**

   ```bash
   composer install
   ```

3. **Crea la base de datos** e importa las tablas de usuarios y productos.

4. **Crea el archivo `.env`** en la raíz del proyecto:

   ```ini
   DB_HOST=localhost
   DB_NAME=nombre_de_tu_bd
   DB_USER=tu_usuario
   DB_PASS=tu_contraseña
   JWT_SECRET=una_clave_larga_y_segura
   ```

   > Ajusta los nombres de las variables a los que usa tu proyecto.

5. **Inicia el servidor de desarrollo**

   ```bash
   php -S localhost:8000 -t public
   ```

---

## 📡 Endpoints

La API usa el parámetro `user` en la URL para identificar la ruta. Todas las rutas requieren el header `Authorization: Bearer <token>`, excepto `register`.

| Método | Ruta | Descripción | Requiere token |
| --- | --- | --- | --- |
| `POST` | `/?user=register` | Registrar un usuario | ❌ |
| `POST` | `/?user=create-product` | Crear un producto | ✅ |
| `GET` | `/` | Listar productos | ✅ |
| `PUT` | `/` | Actualizar un producto | ✅ |
| `DELETE` | `/` | Eliminar un producto | ✅ |

### Ejemplos

**Registrar usuario**

```bash
curl -X POST "http://localhost:8000/?user=register" \
  -H "Content-Type: application/json" \
  -d '{"name": "Juan", "email": "juan@ejemplo.com", "password": "123456"}'
```

**Listar productos (ruta protegida)**

```bash
curl "http://localhost:8000/" \
  -H "Authorization: Bearer TU_TOKEN_JWT"
```

**Crear producto**

```bash
curl -X POST "http://localhost:8000/?user=create-product" \
  -H "Authorization: Bearer TU_TOKEN_JWT" \
  -H "Content-Type: application/json" \
  -d '{"name": "Teclado", "price": 120000}'
```

### Respuestas de error

| Código | Cuándo ocurre |
| --- | --- |
| `401` | Token ausente, inválido o expirado |
| `404` | Ruta no encontrada |
| `405` | Método HTTP no permitido |
| `500` | Error al leer el archivo `.env` |

---

## 🔒 Seguridad

- Validación del token JWT en cada petición a rutas protegidas.
- Consultas preparadas con PDO contra inyección SQL.
- Credenciales y clave JWT en `.env`, excluido con `.gitignore`.

---

## 🗺️ Mejoras futuras

- [ ] Endpoint de login dedicado
- [ ] Rutas REST con identificadores (`/products/{id}`)
- [ ] Validación avanzada de datos de entrada
- [ ] Configuración de CORS más restrictiva
- [ ] Documentación con Swagger / OpenAPI
- [ ] Pruebas con PHPUnit
- [ ] Dockerización

---

## 👨‍💻 Autor

**Haiber Delgado**
GitHub: [@haiberdelgadodev](https://github.com/haiberdelgadodev)

