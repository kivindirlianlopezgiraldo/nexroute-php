<?php
/**
 * Configuración general del sitio NexRoute Multi-Modal.
 *
 * Este archivo concentra los datos institucionales, la información que se
 * muestra en las páginas y los parámetros usados por el cotizador. Al
 * centralizar los datos se evita repetir contenido en cada archivo PHP.
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// Entorno y rutas
// ---------------------------------------------------------------------------

// Ruta absoluta de la carpeta del proyecto.
define('APP_ROOT', dirname(__DIR__));

// URL base del sitio. Si se publica en una subcarpeta, por ejemplo
// https://dominio.com/nexroute, se debe cambiar por '/nexroute'.
define('BASE_URL', '');

// Zona horaria usada para registrar fechas y horas.
date_default_timezone_set('America/Bogota');

// ---------------------------------------------------------------------------
// Datos institucionales
// ---------------------------------------------------------------------------

const SITE = [
    'nombre' => 'NexRoute',
    'eslogan' => 'Multi-Modal',
    'descripcion' => 'Logística inteligente para conectar el Chocó y Colombia.',
    'telefono' => '+57 604 123 4567',
    'whatsapp' => '+57 300 123 4567',
    'whatsapp_url' => 'https://wa.me/573001234567',
    'correo' => 'hola@nexroute.com.co',
    'direccion' => 'Calle 24 # 6-45, Centro, Quibdó, Chocó',
    'horario' => 'Lunes a viernes, 7:00 a. m. – 6:00 p. m.',
    'ciudad' => 'Quibdó, Chocó',
    'pais' => 'Colombia',
    'nit' => '901.245.780-3',
    'anio' => '2026',
];

// Enlaces del menú principal.
const NAVEGACION = [
    'index.php' => 'Inicio',
    'servicios.php' => 'Servicios',
    'rutas.php' => 'Rutas',
    'rastreo.php' => 'Rastreo',
    'nosotros.php' => 'Nosotros',
    'contacto.php' => 'Contacto',
];

// ---------------------------------------------------------------------------
// Servicios
// ---------------------------------------------------------------------------

const SERVICIOS = [
    'terrestre' => [
        'nombre' => 'Carga terrestre',
        'icono' => 'truck',
        'resumen' => 'Conexión directa entre Quibdó, Medellín, Bogotá y el occidente colombiano.',
        'descripcion' => 'Operamos flotas propias y aliadas para mover carga seca, refrigerada y de alto valor con seguimiento en cada tramo del recorrido.',
        'caracteristicas' => [
            'Vehículos de 1 a 32 toneladas',
            'Carga refrigerada y seca',
            'Seguro de mercancía incluido',
            'Seguimiento satelital',
        ],
        'tiempo' => '2 a 5 días',
    ],
    'aereo' => [
        'nombre' => 'Carga aérea',
        'icono' => 'plane',
        'resumen' => 'Entregas urgentes con conexión a los principales aeropuertos del país.',
        'descripcion' => 'Para mercancías que no pueden esperar, coordinamos la ruta aérea más conveniente y gestionamos la recogida y la entrega puerta a puerta.',
        'caracteristicas' => [
            'Entregas en 24 a 48 horas',
            'Manejo de carga perecedera',
            'Embalaje técnico certificado',
            'Trazabilidad en tiempo real',
        ],
        'tiempo' => '1 a 2 días',
    ],
    'maritimo' => [
        'nombre' => 'Carga marítima',
        'icono' => 'ship',
        'resumen' => 'Movilizamos carga por el Pacífico con conexión al puerto de Buenaventura.',
        'descripcion' => 'Integramos el transporte terrestre con la operación portuaria para mover carga consolidada y contenedores hacia destinos nacionales e internacionales.',
        'caracteristicas' => [
            'Carga consolidada y contenedores',
            'Trámites portuarios gestionados',
            'Conexión con Buenaventura',
            'Cobertura nacional e internacional',
        ],
        'tiempo' => '5 a 10 días',
    ],
    'almacenamiento' => [
        'nombre' => 'Almacenamiento',
        'icono' => 'warehouse',
        'resumen' => 'Bodegas seguras y organizadas para almacenar, preparar y despachar pedidos.',
        'descripcion' => 'Contamos con espacios de almacenamiento con control de inventario, preparación de pedidos y despacho coordinado con nuestra red de transporte.',
        'caracteristicas' => [
            'Control de inventario',
            'Preparación de pedidos',
            'Cámaras de seguridad',
            'Reportes mensuales',
        ],
        'tiempo' => 'Permanencia flexible',
    ],
];

// ---------------------------------------------------------------------------
// Ciudades y rutas
// ---------------------------------------------------------------------------

// La distancia se expresa en kilómetros desde Quibdó y se usa como factor
// para calcular la tarifa estimada de cada envío.
const CIUDADES = [
    'Quibdó' => ['departamento' => 'Chocó', 'distancia' => 0, 'zona' => 'Centro'],
    'Medellín' => ['departamento' => 'Antioquia', 'distancia' => 320, 'zona' => 'Andina'],
    'Bogotá' => ['departamento' => 'Cundinamarca', 'distancia' => 405, 'zona' => 'Andina'],
    'Cali' => ['departamento' => 'Valle del Cauca', 'distancia' => 430, 'zona' => 'Pacífico'],
    'Pereira' => ['departamento' => 'Risaralda', 'distancia' => 350, 'zona' => 'Andina'],
    'Manizales' => ['departamento' => 'Caldas', 'distancia' => 390, 'zona' => 'Andina'],
    'Buenaventura' => ['departamento' => 'Valle del Cauca', 'distancia' => 310, 'zona' => 'Pacífico'],
    'Barranquilla' => ['departamento' => 'Atlántico', 'distancia' => 780, 'zona' => 'Caribe'],
    'Cartagena' => ['departamento' => 'Bolívar', 'distancia' => 760, 'zona' => 'Caribe'],
    'Santa Marta' => ['departamento' => 'Magdalena', 'distancia' => 850, 'zona' => 'Caribe'],
    'Montería' => ['departamento' => 'Córdoba', 'distancia' => 480, 'zona' => 'Caribe'],
    'Villavicencio' => ['departamento' => 'Meta', 'distancia' => 620, 'zona' => 'Orinoquía'],
    'Pasto' => ['departamento' => 'Nariño', 'distancia' => 720, 'zona' => 'Pacífico'],
    'Bucaramanga' => ['departamento' => 'Santander', 'distancia' => 620, 'zona' => 'Andina'],
];

// Tarifas por kilogramo y tiempos de tránsito de cada modalidad.
const MODALIDADES = [
    'terrestre' => [
        'nombre' => 'Terrestre',
        'icono' => 'truck',
        'tarifa_kg' => 6500,
        'dias_min' => 2,
        'dias_max' => 5,
        'factor' => 1.00,
    ],
    'aereo' => [
        'nombre' => 'Aéreo',
        'icono' => 'plane',
        'tarifa_kg' => 11000,
        'dias_min' => 1,
        'dias_max' => 2,
        'factor' => 1.65,
    ],
    'maritimo' => [
        'nombre' => 'Marítimo',
        'icono' => 'ship',
        'tarifa_kg' => 4200,
        'dias_min' => 5,
        'dias_max' => 10,
        'factor' => 0.78,
    ],
    'express' => [
        'nombre' => 'Express',
        'icono' => 'bolt',
        'tarifa_kg' => 9500,
        'dias_min' => 1,
        'dias_max' => 1,
        'factor' => 1.40,
    ],
];

// Rutas destacadas que se muestran en la página de rutas.
const RUTAS_DESTACADAS = [
    ['origen' => 'Quibdó', 'destino' => 'Medellín', 'modalidad' => 'terrestre', 'frecuencia' => 'Diaria'],
    ['origen' => 'Quibdó', 'destino' => 'Bogotá', 'modalidad' => 'aereo', 'frecuencia' => 'Lun, mié y vie'],
    ['origen' => 'Quibdó', 'destino' => 'Cali', 'modalidad' => 'terrestre', 'frecuencia' => 'Lun, mié y vie'],
    ['origen' => 'Quibdó', 'destino' => 'Buenaventura', 'modalidad' => 'maritimo', 'frecuencia' => 'Martes y jueves'],
    ['origen' => 'Quibdó', 'destino' => 'Barranquilla', 'modalidad' => 'aereo', 'frecuencia' => 'Mar y sáb'],
    ['origen' => 'Quibdó', 'destino' => 'Pereira', 'modalidad' => 'terrestre', 'frecuencia' => 'Lun a vie'],
];

// ---------------------------------------------------------------------------
// Indicadores y contenido institucional
// ---------------------------------------------------------------------------

const INDICADORES = [
    ['valor' => '1.250+', 'etiqueta' => 'Envíos gestionados', 'icono' => 'box'],
    ['valor' => '98,2%', 'etiqueta' => 'Entregas a tiempo', 'icono' => 'clock'],
    ['valor' => '24', 'etiqueta' => 'Ciudades conectadas', 'icono' => 'pin'],
    ['valor' => '12', 'etiqueta' => 'Años de experiencia', 'icono' => 'shield'],
];

const VALORES = [
    ['icono' => 'shield', 'titulo' => 'Confianza', 'texto' => 'Cuidamos cada envío como si fuera propio y respondemos por él en todo el recorrido.'],
    ['icono' => 'clock', 'titulo' => 'Puntualidad', 'texto' => 'Planeamos cada ruta con margen operativo para cumplir las fechas acordadas.'],
    ['icono' => 'route', 'titulo' => 'Cercanía', 'texto' => 'Conocemos el territorio y acompañamos a nuestros clientes con atención directa.'],
    ['icono' => 'leaf', 'titulo' => 'Sostenibilidad', 'texto' => 'Optimizamos recorridos y consolidamos cargas para reducir el impacto ambiental.'],
];

const TESTIMONIOS = [
    [
        'nombre' => 'María Fernanda Ríos',
        'cargo' => 'Gerente, Comercializadora del Pacífico',
        'texto' => 'NexRoute nos ayudó a llegar a Medellín y Bogotá sin perder la trazabilidad. Hoy despachamos cada semana con total confianza.',
        'iniciales' => 'MR',
    ],
    [
        'nombre' => 'Andrés Mosquera',
        'cargo' => 'Coordinador logístico, Agromercado Chocó',
        'texto' => 'La recogida puerta a puerta y el seguimiento por WhatsApp nos ahorran tiempo. El equipo responde rápido y cumple lo que promete.',
        'iniciales' => 'AM',
    ],
    [
        'nombre' => 'Laura Córdoba',
        'cargo' => 'Fundadora, Tienda Nativa',
        'texto' => 'Pasamos de enviar pedidos de forma improvisada a tener una operación organizada. El cotizador en línea nos facilita planear cada venta.',
        'iniciales' => 'LC',
    ],
];

const PREGUNTAS = [
    [
        'pregunta' => '¿Cómo puedo rastrear mi envío?',
        'respuesta' => 'Ingresa el número de guía en la página de rastreo. Si no lo tienes a mano, escríbenos por WhatsApp y lo consultamos con tu documento o número de factura.',
    ],
    [
        'pregunta' => '¿La tarifa del cotizador es definitiva?',
        'respuesta' => 'La tarifa es una estimación informativa. El valor final depende del peso real, las dimensiones, el embalaje, el seguro y las condiciones de recogida y entrega.',
    ],
    [
        'pregunta' => '¿Qué mercancías no pueden transportarse?',
        'respuesta' => 'No movilizamos materiales peligrosos, sustancias ilegales, armas, animales vivos sin certificación ni mercancía sin documentación válida. Consúltanos antes de despachar.',
    ],
    [
        'pregunta' => '¿Ofrecen recogida a domicilio?',
        'respuesta' => 'Sí. Coordinamos la recogida en Quibdó y en las ciudades donde tenemos operación. El costo se incluye en la cotización según la dirección y el horario.',
    ],
    [
        'pregunta' => '¿Puedo asegurar mi mercancía?',
        'respuesta' => 'Todas las rutas incluyen cobertura básica. Para carga de alto valor ofrecemos un seguro adicional calculado sobre el valor declarado de la mercancía.',
    ],
    [
        'pregunta' => '¿Trabajan con empresas y personas naturales?',
        'respuesta' => 'Sí. Atendemos envíos individuales y operaciones recurrentes para empresas, con facturación electrónica y reportes mensuales.',
    ],
];

// ---------------------------------------------------------------------------
// Rastreo de demostración
// ---------------------------------------------------------------------------

const ENVIOS_DEMO = [
    'NX-2026-001' => [
        'estado' => 'En tránsito',
        'origen' => 'Quibdó',
        'destino' => 'Bogotá',
        'modalidad' => 'Aéreo',
        'peso' => '18 kg',
        'fecha' => '02/12/2026',
        'eta' => '04/12/2026',
        'destinatario' => 'Distribuciones Andinas S.A.S.',
        'eventos' => [
            ['fecha' => '02/12/2026 · 08:10', 'titulo' => 'Envío recibido', 'detalle' => 'Paquete recibido en el centro de operaciones de Quibdó.', 'completado' => true],
            ['fecha' => '02/12/2026 · 14:25', 'titulo' => 'En tránsito', 'detalle' => 'Carga despachada hacia el aeropuerto de Medellín.', 'completado' => true],
            ['fecha' => '03/12/2026 · 09:40', 'titulo' => 'En centro de conexión', 'detalle' => 'Llegó al centro de conexión aéreo de Bogotá.', 'completado' => true],
            ['fecha' => '04/12/2026 · 08:00', 'titulo' => 'En reparto', 'detalle' => 'El envío está programado para entrega en el transcurso del día.', 'completado' => false],
        ],
    ],
    'NX-2026-002' => [
        'estado' => 'Entregado',
        'origen' => 'Quibdó',
        'destino' => 'Medellín',
        'modalidad' => 'Terrestre',
        'peso' => '42 kg',
        'fecha' => '28/11/2026',
        'eta' => '30/11/2026',
        'destinatario' => 'Comercializadora del Pacífico',
        'eventos' => [
            ['fecha' => '28/11/2026 · 07:30', 'titulo' => 'Envío recibido', 'detalle' => 'Carga recibida y verificada en Quibdó.', 'completado' => true],
            ['fecha' => '28/11/2026 · 13:00', 'titulo' => 'En tránsito', 'detalle' => 'Vehículo despachado por la vía Quibdó–Medellín.', 'completado' => true],
            ['fecha' => '30/11/2026 · 10:15', 'titulo' => 'Entregado', 'detalle' => 'Recibido por el área de compras del destinatario.', 'completado' => true],
        ],
    ],
    'NX-2026-003' => [
        'estado' => 'Pendiente de recogida',
        'origen' => 'Quibdó',
        'destino' => 'Cali',
        'modalidad' => 'Terrestre',
        'peso' => '7 kg',
        'fecha' => '04/12/2026',
        'eta' => '07/12/2026',
        'destinatario' => 'Tienda Nativa',
        'eventos' => [
            ['fecha' => '04/12/2026 · 11:00', 'titulo' => 'Guía generada', 'detalle' => 'La guía fue creada y está pendiente de recogida.', 'completado' => true],
            ['fecha' => 'Pendiente', 'titulo' => 'Recogida', 'detalle' => 'Un mensajero recogerá el paquete en la dirección indicada.', 'completado' => false],
            ['fecha' => 'Pendiente', 'titulo' => 'En tránsito', 'detalle' => 'La carga iniciará el recorrido hacia Cali.', 'completado' => false],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Seguridad del panel administrativo
// ---------------------------------------------------------------------------

// Usuario del panel. La contraseña se almacena como hash, nunca en texto plano.
const ADMIN_USUARIO = 'admin';

// Contraseña de demostración: NexRoute2026*
// Se recomienda cambiarla antes de publicar el sitio.
const ADMIN_CLAVE_HASH = '$2y$12$HaStebItI1ODdq.jlc.bWePwCTFzZJJdua534HuSKo.SYg8txEnGS';

// Ruta de la base de datos SQLite.
const DB_RUTA = APP_ROOT . '/data/nexroute.sqlite';
