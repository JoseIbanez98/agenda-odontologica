# 🦷 Sistema de Agenda Odontológica

Aplicación web para la gestión de clínicas dentales. Permite administrar pacientes, citas y tratamientos de forma sencilla y centralizada.

---

## 🚀 Tecnologías utilizadas

* PHP (API REST)
* MySQL (Base de datos)
* JavaScript (Frontend)
* HTML5 / CSS3
* Fetch API (consumo de endpoints)
* XAMPP / Laragon (entorno local)

---

## 📦 Requisitos

Antes de ejecutar el proyecto, asegúrate de tener:

* PHP >= 7.4
* MySQL / MariaDB
* Servidor local (XAMPP, Laragon, WAMP, etc.)
* Navegador web moderno

---

## ⚙️ Instalación en entorno de desarrollo

### 1. Clonar repositorio

```bash
git clone https://github.com/TU_USUARIO/odontologia-app.git
cd odontologia-app
```

---

### 2. Configurar servidor local

Coloca el proyecto en tu servidor local:

* XAMPP: `htdocs/`
* Laragon: `www/`

Ejemplo:

```
C:\xampp\htdocs\odontologia-app
```

---

### 3. Crear base de datos

En MySQL crea la base de datos:

```sql
CREATE DATABASE agenda_odontologica;
```

---

### 4. Ejecutar script de base de datos

El script SQL ya está incluido en el proyecto:

```
/config/database.sql
```

Importa ese archivo en la base de datos `agenda_odontologica`.

#### Opción 1: phpMyAdmin

1. Selecciona `agenda_odontologica`
2. Ir a **Importar**
3. Seleccionar `/config/database.sql`
4. Ejecutar

#### Opción 2: consola

```bash
mysql -u root -p agenda_odontologica < config/database.sql
```

---

### 5. Configurar conexión

Edita el archivo de conexión:

```
/config/database.php
```

Configura tus credenciales:

```php
$host = "localhost";
$db   = "agenda_odontologica";
$user = "root";
$pass = "";
```

---

### 6. Ejecutar backend (API)

Asegúrate de que tu servidor esté corriendo y accede a:

```
http://localhost/odontologia-app/
```

---

### 7. Ejecutar frontend

Si el frontend está separado o en HTML plano, ábrelo en el navegador o con Live Server.

La app consume endpoints como:

```
GET    /api/pacientes
GET    /api/citas
POST   /api/citas
PUT    /api/pacientes/{id}
DELETE /api/pacientes/{id}
```

---

## 🔌 Endpoints principales

### 🧑 Pacientes

* `GET /api/pacientes` → listar pacientes
* `POST /api/pacientes` → crear paciente
* `PUT /api/pacientes/{id}` → actualizar
* `DELETE /api/pacientes/{id}` → eliminar

### 📅 Citas

* `GET /api/citas` → listar citas
* `POST /api/citas` → crear cita
* `PUT /api/citas/{id}` → actualizar estado
* `DELETE /api/citas/{id}` → eliminar

---

## 📁 Estructura del proyecto

```
/controllers   → Controladores (lógica de endpoints)
/models        → Modelos (acceso a BD)
/config        → Configuración + script SQL
/api           → Rutas de la API
/index.php     → Punto de entrada
```

---

## 🧪 Modo desarrollo

* No requiere build
* Cambios se reflejan en tiempo real
* Ideal para pruebas con:

  * Insomnia
  * Postman

---

## 🔐 Notas

* Proyecto enfocado a desarrollo/local
* No incluye autenticación (dependiendo versión)
* Para producción se recomienda:

  * JWT o sesiones
  * Validaciones backend más robustas
  * Manejo de errores estructurado

---

## 📈 Roadmap (mejoras futuras)

* [ ] Autenticación con JWT
* [ ] Roles (odontólogo / asistente)
* [ ] Historial clínico completo
* [ ] Recordatorios automáticos de citas
* [ ] Dashboard con métricas

---

## 👨‍💻 Autor

Desarrollado por Miguel Ibañez
Software Developer | Sistemas a medida

---
