-- ==========================================================================
-- NexRoute Multi-Modal · Esquema de la base de datos SQLite
-- --------------------------------------------------------------------------
-- La aplicación crea estas tablas automáticamente la primera vez que se
-- ejecuta. Este archivo sirve como referencia y para recrear la base desde
-- la línea de comandos si se necesita.
-- ==========================================================================

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS mensajes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    email TEXT NOT NULL,
    telefono TEXT,
    asunto TEXT NOT NULL,
    mensaje TEXT NOT NULL,
    estado TEXT NOT NULL DEFAULT 'nuevo',
    creado_en TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS cotizaciones (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    origen TEXT NOT NULL,
    destino TEXT NOT NULL,
    modalidad TEXT NOT NULL,
    peso REAL NOT NULL,
    precio INTEGER NOT NULL,
    dias TEXT NOT NULL,
    creado_en TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_mensajes_estado ON mensajes (estado, creado_en);
CREATE INDEX IF NOT EXISTS idx_cotizaciones_fecha ON cotizaciones (creado_en);
