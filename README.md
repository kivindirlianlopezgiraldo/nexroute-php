# NexRoute Multi-Modal — Sitio web corporativo en PHP

Sitio web profesional para una empresa ficticia de logística ubicada en Quibdó (Chocó, Colombia). El proyecto integra en una sola aplicación el **componente frontend interactivo** (cotizador en línea) y el **sitio web desarrollado con PHP**, con conexión a base de datos SQLite y panel administrativo.

Desarrollado como entrega de las evidencias **GA7-220501096-AA4-EV02** (componente frontend) y **GA7-220501096-AA4-EV03** (sitio web con PHP) del programa **Análisis y Desarrollo de Software (ADSO)** del SENA.

---

## 1. Descripción general

NexRoute Multi-Modal es una empresa de transporte y logística que conecta el departamento del Chocó con el resto de Colombia mediante rutas terrestres, aéreas y marítimas. El sitio presenta los servicios, las rutas, el proceso de rastreo de envíos y un cotizador de tarifas que calcula el valor estimado de un despacho en tiempo real.

La aplicación está construida con **PHP 8**, **HTML5 semántico**, **CSS3** y **JavaScript vanilla**, sin frameworks ni dependencias externas. La información se almacena en una base de datos **SQLite**, que se crea automáticamente en el primer arranque.

### Funcionalidades principales

- Páginas públicas: inicio, servicios, rutas, rastreo, nosotros, contacto y cotizador.
- **Cotizador interactivo** que consulta la API interna y muestra flete, seguro, manejo, total y tiempo estimado.
- **Rastreo de envíos** por número de guía con línea de tiempo de eventos.
- **Formulario de contacto** con validación en servidor, protección CSRF y antispam.
- **Panel administrativo** con inicio de sesión, resumen de indicadores, bandeja de mensajes y listado/exportación de cotizaciones.
- Diseño adaptable (móvil, tableta y escritorio), navegación accesible y metadatos SEO.
- Protección con tokens CSRF, contraseña con hash `bcrypt`, cookies `HttpOnly`/`SameSite` y consultas preparadas (PDO).

---

## 2. Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| PHP 8.1 o superior | Lógica del servidor, plantillas y API JSON |
| SQLite 3 (PDO) | Persistencia de mensajes y cotizaciones |
| HTML5 | Estructura semántica del sitio |
| CSS3 | Diseño responsivo, variables y componentes |
| JavaScript (ES6) | Menú móvil, preguntas frecuentes y consumo de la API |
| Apache / servidor embebido de PHP | Publicación local |

> El proyecto no requiere Composer ni `npm`. Solo necesita un intérprete de PHP con las extensiones `pdo_sqlite` y `mbstring`.

---

## 3. Estructura del proyecto

```
NexRouteWeb/
├── index.php              Página de inicio
├── servicios.php          Servicios de transporte y logística
├── rutas.php              Rutas y frecuencias
├── rastreo.php            Consulta de envíos por guía
├── nosotros.php           Historia, misión, visión y valores
├── contacto.php           Formulario de contacto
├── cotizador.php          Componente frontend de cotización
├── api/
│   └── cotizar.php        Endpoint JSON del cotizador
├── admin/
│   ├── login.php          Inicio de sesión
│   ├── logout.php         Cierre de sesión
│   ├── index.php          Resumen del panel
│   ├── mensajes.php       Bandeja de mensajes
│   ├── cotizaciones.php   Historial y exportación CSV
│   ├── _header.php        Encabezado del panel
│   └── _footer.php        Pie del panel
├── includes/
│   ├── config.php         Datos del sitio y parámetros
│   ├── functions.php      Sesión, CSRF, PDO y cálculos
│   ├── icons.php          Iconos SVG en línea
│   ├── header.php         Cabecera pública
│   └── footer.php         Pie público
├── assets/
│   ├── css/styles.css     Estilos del sitio público
│   ├── css/admin.css      Estilos del panel
│   ├── js/main.js         Interacciones y cotizador
│   └── img/favicon.svg    Icono del sitio
├── data/
│   └── README.md          Base SQLite (se genera sola)
├── sql/
│   └── schema.sql         Esquema de referencia
├── docs/
│   ├── capturas/          Capturas del funcionamiento
│   └── informe-AA4.html   Informe de la evidencia
├── .gitignore
├── .htaccess              Configuración de Apache
├── GUIA_PUBLICACION_GITHUB.md
└── README.md
```

---

## 4. Instalación y ejecución

### Opción A — Servidor embebido de PHP (recomendado para pruebas)

Requisitos: PHP 8.1 o superior con `pdo_sqlite` y `mbstring` habilitados.

```bash
cd NexRouteWeb
php -S localhost:8080
```

Abrir en el navegador: <http://localhost:8080>

### Opción B — XAMPP / WAMP / Laragon

1. Copiar la carpeta `NexRouteWeb` dentro de `htdocs` (XAMPP) o `www` (WAMP).
2. Iniciar Apache desde el panel de control.
3. Abrir <http://localhost/NexRouteWeb>.
4. Si se publica en una subcarpeta, ajustar la constante `BASE_URL` en `includes/config.php`:

```php
define('BASE_URL', '/NexRouteWeb');
```

### Base de datos

No es necesario ejecutar scripts manualmente. En el primer acceso se crea automáticamente `data/nexroute.sqlite` con las tablas `mensajes` y `cotizaciones`, además de algunos registros de demostración. La carpeta `data/` debe tener permisos de escritura.

---

## 5. Acceso al panel administrativo

| Campo | Valor de demostración |
|---|---|
| URL | `/admin/login.php` |
| Usuario | `admin` |
| Contraseña | `NexRoute2026*` |

> **Importante:** antes de publicar el sitio, cambie la contraseña. Para generar un nuevo hash:

```bash
php -r "echo password_hash('SuNuevaClave', PASSWORD_DEFAULT), PHP_EOL;"
```

Copie el resultado en `ADMIN_CLAVE_HASH` dentro de `includes/config.php` y no comparta la contraseña en el repositorio.

---

## 6. API del cotizador

**Endpoint:** `POST /api/cotizar.php`

Recibe los datos del formulario, valida el token CSRF y responde en JSON.

| Campo | Tipo | Descripción |
|---|---|---|
| `origen` | texto | Ciudad de origen (debe existir en `CIUDADES`) |
| `destino` | texto | Ciudad de destino |
| `peso` | número | Peso en kilogramos (1 a 5000) |
| `modalidad` | texto | `terrestre`, `aereo`, `maritimo` o `express` |
| `csrf` | texto | Token de la sesión actual |

**Ejemplo de respuesta correcta:**

```json
{
  "ok": true,
  "cotizacion": {
    "origen": "Quibdó",
    "destino": "Bogotá",
    "modalidad": "aereo",
    "peso": 18,
    "distancia": 405,
    "flete": 390175,
    "seguro": 7804,
    "manejo": 8000,
    "total": 406000,
    "dias_texto": "1 a 2 días",
    "nombre_modalidad": "Aéreo"
  }
}
```

La fórmula es **demostrativa** y no constituye una tarifa comercial definitiva.

---

## 7. Seguridad implementada

- Tokens CSRF en todos los formularios y en la API.
- Contraseña administrativa almacenada con `password_hash` (bcrypt, costo 12).
- Regeneración del identificador de sesión al iniciar sesión.
- Límite de cinco intentos fallidos por sesión.
- Cookies de sesión con `HttpOnly`, `SameSite=Lax` y `Secure` cuando hay HTTPS.
- Validación y saneamiento de todos los datos de entrada.
- Consultas preparadas con PDO (sin concatenación de SQL).
- Escape de salida con `htmlspecialchars`.
- Campo trampa (`sitio_web`) para reducir spam en el formulario de contacto.
- Bloqueo de acceso directo a `data/`, `includes/` y `sql/` mediante `.htaccess`.

---

## 8. Capturas del sitio

Las imágenes del funcionamiento están en `docs/capturas/`:

| Archivo | Contenido |
|---|---|
| `01-home-hero.jpg` | Página de inicio |
| `02-servicios.jpg` | Servicios |
| `03-rutas.jpg` | Rutas y frecuencias |
| `04-rastreo.jpg` | Rastreo de envíos |
| `05-nosotros.jpg` | Nosotros |
| `06-contacto.jpg` | Contacto |
| `07-cotizador.jpg` | Cotizador con resultado |
| `08-admin-login.jpg` | Acceso al panel |
| `09-admin-dashboard.jpg` | Resumen administrativo |
| `10-admin-mensajes.jpg` | Bandeja de mensajes |
| `11-admin-cotizaciones.jpg` | Historial de cotizaciones |

---

## 9. Publicación en GitHub

El proyecto se puede publicar como repositorio público. PHP no se ejecuta en GitHub Pages; el repositorio sirve para entregar el código y el sitio se despliega en un hosting con PHP (por ejemplo InfinityFree, 000webhost, Hostinger o un servidor propio).

Los pasos detallados están en [`GUIA_PUBLICACION_GITHUB.md`](GUIA_PUBLICACION_GITHUB.md).

Resumen:

```bash
git init
git add .
git commit -m "Sitio web NexRoute Multi-Modal en PHP"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/nexroute-php.git
git push -u origin main
```

---

## 10. Datos académicos

| Campo | Información |
|---|---|
| Aprendiz | Kivin Dirlian López Giraldo |
| Programa | Tecnólogo en Análisis y Desarrollo de Software (ADSO) |
| Ficha | 3336142 |
| Instructor | Juan Antonio Hernández Estrada |
| Centro de formación | Centro de Comercio — Quibdó, Antioquia |
| Evidencias | GA7-220501096-AA4-EV02 y GA7-220501096-AA4-EV03 |

---

## 11. Licencia y uso

Proyecto desarrollado con fines académicos para el SENA. La marca NexRoute y los datos de la empresa son ficticios y se usan únicamente como demostración.
