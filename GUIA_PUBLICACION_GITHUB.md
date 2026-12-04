# Guía para publicar NexRoute en GitHub y entregar la evidencia

Esta guía explica, paso a paso, cómo subir el proyecto a GitHub, cómo comprobarlo y cómo entregar las evidencias **GA7-220501096-AA4-EV02** y **GA7-220501096-AA4-EV03**.

> **Estado:** el proyecto ya está publicado en <https://github.com/kivindirlianlopezgiraldo/nexroute-php>. Las instrucciones siguientes sirven para actualizarlo o para replicarlo en otra cuenta.

---

## 1. Antes de empezar

1. Tener instalado **Git** (<https://git-scm.com/downloads>).
2. Tener una cuenta en **GitHub** (<https://github.com>).
3. Verificar que la carpeta del proyecto no contenga la base de datos ni archivos temporales. El archivo `.gitignore` ya excluye `data/*.sqlite`, `data/*.log`, `.env` y archivos del sistema.

Comprobar que Git está disponible:

```bash
git --version
```

---

## 2. Crear el repositorio local

Abra una terminal dentro de la carpeta `NexRouteWeb` y ejecute:

```bash
git init
git add .
git commit -m "Sitio web NexRoute Multi-Modal en PHP"
git branch -M main
```

Si Git pide configurar la identidad:

```bash
git config --global user.name "Kivin Dirlian Lopez Giraldo"
git config --global user.email "kivindirlianlopezgiraldo@users.noreply.github.com"
```

---

## 3. Repositorio remoto en GitHub

El repositorio público del proyecto es:

```
https://github.com/kivindirlianlopezgiraldo/nexroute-php
```

Se creó sin README, sin `.gitignore` y sin licencia adicionales, porque el proyecto ya incluye esos archivos.

---

## 4. Conectar y subir el proyecto

Si parte de una copia nueva del proyecto, ejecute:

```bash
git remote add origin https://github.com/kivindirlianlopezgiraldo/nexroute-php.git
git branch -M main
git push -u origin main
```

Para publicar cambios posteriores:

```bash
git add .
git commit -m "Descripción del cambio"
git push
```

Si GitHub solicita autenticación, use un **token de acceso personal** (Settings → Developer settings → Personal access tokens → Tokens (classic) → Generate new token, con permiso `repo`).

---

## 5. Verificar que el repositorio quedó completo

En GitHub deben aparecer, como mínimo:

- `index.php` y las demás páginas públicas.
- Las carpetas `admin/`, `api/`, `assets/`, `includes/`, `docs/` y `sql/`.
- `README.md`, `.gitignore`, `.htaccess` y esta guía.
- Las capturas en `docs/capturas/`.

**No** debe aparecer:

- `data/nexroute.sqlite` ni archivos `*.log`.
- Contraseñas reales ni tokens.
- Archivos temporales del sistema.

Si por error subió la base de datos:

```bash
git rm --cached data/nexroute.sqlite
git commit -m "Excluir base de datos del repositorio"
git push
```

---

## 6. Enlaces oficiales de la entrega

El informe, el README y el archivo `ENLACE_REPOSITORIO.txt` ya apuntan al repositorio definitivo:

```
https://github.com/kivindirlianlopezgiraldo/nexroute-php
```

Si el repositorio cambia de nombre o de cuenta, actualice el enlace en:

1. **`docs/informe-AA4.html`** — tabla de enlaces de entrega.
2. **`README.md`** — sección 9.
3. **`ENLACE_REPOSITORIO.txt`** — archivo de la carpeta de entrega.
4. **`LEEME_PRIMERO.txt`** — instrucciones de la entrega.

---

## 7. Cómo probar el sitio en local

### Con el servidor embebido de PHP

```bash
cd NexRouteWeb
php -S localhost:8080
```

Abrir: <http://localhost:8080>

### Con XAMPP

1. Copiar la carpeta a `C:\xampp\htdocs\NexRouteWeb`.
2. Iniciar Apache.
3. Abrir: <http://localhost/NexRouteWeb>.
4. Si se publica en subcarpeta, cambiar en `includes/config.php`:

```php
define('BASE_URL', '/NexRouteWeb');
```

### Lista de comprobación del sitio

- [ ] La página de inicio carga sin errores.
- [ ] El menú funciona en escritorio y en móvil.
- [ ] El cotizador calcula y muestra el resultado.
- [ ] El rastreo encuentra las guías `NX-2026-001`, `NX-2026-002` y `NX-2026-003`.
- [ ] El formulario de contacto guarda el mensaje y muestra el aviso de éxito.
- [ ] El panel administrativo permite iniciar sesión con `admin` / `NexRoute2026*`.
- [ ] La bandeja de mensajes muestra el mensaje enviado desde el formulario.
- [ ] El historial de cotizaciones muestra la cotización generada y permite exportar CSV.
- [ ] La base `data/nexroute.sqlite` se crea automáticamente.

---

## 8. Cómo publicar el sitio en un hosting con PHP

GitHub Pages no ejecuta PHP. Para que el sitio funcione en línea se necesita un hosting con PHP. Opciones gratuitas o económicas:

- **InfinityFree**: <https://infinityfree.net>
- **000webhost**: <https://www.000webhost.com>
- **Hostinger**: <https://www.hostinger.com>
- Un servidor propio con Apache y PHP.

Pasos generales:

1. Crear una cuenta y un sitio en el hosting.
2. Subir el contenido de `NexRouteWeb` por el administrador de archivos o por FTP.
3. Verificar que la carpeta `data/` tenga permisos de escritura (por ejemplo `755` o `775`).
4. Abrir el dominio asignado y comprobar el funcionamiento.
5. Si el sitio queda en una subcarpeta, ajustar `BASE_URL` en `includes/config.php`.
6. Cambiar la contraseña del panel antes de publicar.

---

## 9. Generar el PDF de la evidencia

El PDF se construye desde el archivo `docs/informe-AA4.html`. Puede exportarlo con Microsoft Edge o Google Chrome:

1. Abrir `docs/informe-AA4.html` en el navegador.
2. Presionar `Ctrl + P`.
3. Destino: **Guardar como PDF**.
4. Tamaño: **A4**, márgenes **Predeterminados**, activar **Gráficos de fondo**.
5. Guardar como:

```
GA7-220501096-AA4-EV02-EV03_Informe_NexRoute_PHP.pdf
```

También se puede generar por consola con Edge:

```powershell
& "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe" `
  --headless=new --disable-gpu --no-pdf-header-footer `
  --virtual-time-budget=8000 `
  --print-to-pdf="GA7-220501096-AA4-EV02-EV03_Informe_NexRoute_PHP.pdf" `
  "file:///C:/ruta/al/informe-AA4.html"
```

---

## 10. Armar el paquete de entrega

La carpeta de entrega debe contener:

```
KIVINDIRLIANLOPEZGIRALDO_AA4_EV02_EV03/
├── GA7-220501096-AA4-EV02-EV03_Informe_NexRoute_PHP.pdf
├── LEEME_PRIMERO.txt
└── NexRouteWeb/
    ├── (todo el código fuente)
    └── docs/capturas/
```

Comprimir la carpeta en un ZIP con el nombre:

```
KIVINDIRLIANLOPEZGIRALDO_AA4_EV02_EV03.zip
```

---

## 11. Entregar en la plataforma del SENA

1. Adjuntar el PDF del informe.
2. Adjuntar el ZIP del proyecto **o** incluir el enlace público de GitHub dentro del PDF.
3. Verificar que el repositorio sea público y que el enlace abra sin iniciar sesión.
4. Enviar la evidencia.

---

## 12. Solución de problemas frecuentes

| Problema | Causa probable | Solución |
|---|---|---|
| La página se ve sin estilos | `BASE_URL` incorrecto | Ajustar la constante en `includes/config.php` |
| Error al guardar mensajes | La carpeta `data/` no tiene permisos | Asignar permisos de escritura a `data/` |
| «La sesión expiró» | Cookies bloqueadas por el navegador | Permitir cookies para el sitio y recargar |
| El panel no abre | No hay sesión activa | Iniciar sesión en `/admin/login.php` |
| La base no se crea | Falta `pdo_sqlite` | Habilitar la extensión en `php.ini` |
| Acentos dañados | Codificación incorrecta | Guardar los archivos en UTF-8 sin BOM |

---

**Aprendiz:** Kivin Dirlian López Giraldo  
**Programa:** ADSO — Ficha 3336142  
**Instructor:** Juan Antonio Hernández Estrada  
**Centro de Comercio — Quibdó, Antioquia**
