# ⚙️ Guía de Configuración Avanzada

Documentación completa de parámetros y opciones de configuración.

---

## 📋 Variables de Entorno (`.env`)

### MercadoPago

```env
# Public Key para SDK en frontend
# Obtener en: https://www.mercadopago.com/developers/es/
# Valores TEST: TEST-xxxxxxxxxxxxx
# Valores REAL: APP_xxxxxxxxxxxxx (producción)
MP_PUBLIC_KEY=TEST-284931e8-d828-4932-ab55-54e298a5e781

# Modo sandbox (true = prueba, false = producción)
SANDBOX_MODE=true
```

**Fases de MercadoPago:**

| Fase | Valor | Descripción |
|------|-------|-------------|
| 🧪 Testing | `TEST-xxxxx` | Pruebas sin dinero real |
| 🚀 Producción | `APP-xxxxx` | Cobros reales |

### Contacto y Comunicación

```env
# Número WhatsApp SIN espacios ni caracteres especiales
# Formato: +codigo_pais+numero
# Ejemplo: 573172289838 (Colombia +57)
WHATSAPP_PHONE=573172289838

# Teléfono alterno (opcional)
PHONE_ALTERNATE=+573012345678

# Email de contacto
CONTACT_EMAIL=contacto@tupagina.com
```

### URLs de Productos

```env
# URLs completas (con https://)
# Estas se usan para enlazar desde la landing
PRODUCT_URL_BOXESENCIAL=https://mapiscarvajal.com/neuromanifest-boxesencial/
PRODUCT_URL_NEURORESET=https://mapiscarvajal.com/neuroreset/
PRODUCT_URL_NEUROACCION=https://mapiscarvajal.com/neuroaccion/

# URL de tienda general (si existe)
SHOP_URL=https://mapiscarvajal.com/tienda/
```

### Políticas y Documentos

```env
# URLs a páginas de política/legal
PRIVACY_POLICY_URL=https://mapiscarvajal.com/privacy-policy/
REFUND_POLICY_URL=https://mapiscarvajal.com/reembolso_devoluciones/
TERMS_URL=https://mapiscarvajal.com/terminos-y-condiciones/
SHIPPING_POLICY_URL=https://mapiscarvajal.com/politica-envios/
```

### Redes Sociales

```env
# URLs completas de redes sociales
INSTAGRAM_URL=https://www.instagram.com/mapiscarvajal_/
TIKTOK_URL=https://www.tiktok.com/@mapiscarvajal
FACEBOOK_URL=https://www.facebook.com/mapiscarvajal
LINKEDIN_URL=https://www.linkedin.com/company/crecemoslab/
YOUTUBE_URL=https://www.youtube.com/@crecemoslab
```

### Configuración del Sitio

```env
# Dominio principal (sin https://)
MAIN_DOMAIN=mapiscarvajal.com

# Nombre de la empresa/marca
COMPANY_NAME=Mapis Carvajal

# Información de envío
SHIP_FROM_COUNTRY=CO
SHIP_FROM_CITY=Bogotá
SHIP_FROM_STATE=DC  # Departamento
```

### Debug y Logging

```env
# Habilitar modo debug (NUNCA en producción sin revisión)
DEBUG_MODE=false

# Registrar información sensible de pagos en logs
# ⚠️ NUNCA activar en producción
DEBUG_LOG_PAYMENT_INFO=false

# Nivel de log verbosity (error, warning, info, debug)
LOG_LEVEL=error
```

---

## 🎨 Configuración de Estilos

### Colores Principales

Editar en el archivo CSS o en variables del tema:

```css
/* En tu tema hijo (style.css) */

:root {
  --primary-color: #0a74da;     /* Azul principal */
  --primary-dark: #065fa8;      /* Azul oscuro */
  --accent-color: #d419e2;      /* Magenta/Acento */
  --text-dark: #1a1a1a;         /* Texto oscuro */
  --text-light: #666666;        /* Texto claro */
  --border-color: #e0e0e0;      /* Bordes */
  --success-color: #10b981;     /* Verde */
  --warning-color: #f97316;     /* Naranja */
  --error-color: #ef4444;       /* Rojo */
}
```

### Tipografía

```css
:root {
  --font-family-sans: 'Raleway', -apple-system, BlinkMacSystemFont, sans-serif;
  --font-family-serif: 'Georgia', serif;
  
  --font-size-base: 1rem;        /* 16px */
  --font-size-sm: 0.875rem;      /* 14px */
  --font-size-lg: 1.125rem;      /* 18px */
  --font-size-xl: 1.5rem;        /* 24px */
  --font-size-2xl: 2rem;         /* 32px */
  
  --font-weight-regular: 400;
  --font-weight-medium: 500;
  --font-weight-semibold: 600;
  --font-weight-bold: 700;
}
```

---

## 🛒 Configuración de WooCommerce

### Métodos de Pago

El plugin soporta todos los gateways habilitados en WooCommerce:

1. **MercadoPago** (recomendado)
2. Transferencia Bancaria
3. Efectivo contra entrega
4. Stripe (si está instalado)

### Impuestos

```php
// En functions.php del tema
// Aplicar IVA local (19% en Colombia)
add_filter('woocommerce_product_tax_class', function() {
    return 'taxable'; // o 'reduced-rate' según aplique
});
```

### Configuración de Envío

**Zonas de envío recomendadas:**

```
Zona 1: Bogotá D.C.
- Costo base: $15,000 COP
- Tiempo: 1-3 días hábiles

Zona 2: Ciudades principales (Medellín, Cali, Barranquilla, etc.)
- Costo base: $25,000 COP
- Tiempo: 3-5 días hábiles

Zona 3: Resto de Colombia
- Costo base: $35,000 COP
- Tiempo: 5-7 días hábiles
```

**Envío Gratis (automático):**
- Se activa al tener **2 o más productos** en el carrito
- No requiere cupón
- Se aplica en checkout

---

## 🔐 Configuración de Seguridad

### SSL/HTTPS

✅ **Obligatorio** para MercadoPago y pagos en general

```bash
# Verificar certificado (en terminal)
openssl s_client -connect tudominio.com:443
```

### Contraseñas y Autenticación

```php
// En wp-config.php
define('AUTH_KEY',         'pon_tu_frase_aleatoria_aqui');
define('SECURE_AUTH_KEY',  'pon_tu_frase_aleatoria_aqui');
define('LOGGED_IN_KEY',    'pon_tu_frase_aleatoria_aqui');
define('NONCE_KEY',        'pon_tu_frase_aleatoria_aqui');
```

### Rate Limiting

```php
// Limitar intentos de checkout (evitar spam/brute force)
// En functions.php
function neuromanifest_rate_limit_checkout() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $attempts = get_transient('checkout_attempts_' . $ip);
    
    if ($attempts > 10) { // Más de 10 intentos
        wp_die('Demasiados intentos. Intenta más tarde.');
    }
    
    set_transient('checkout_attempts_' . $ip, ++$attempts, 60 * 60); // 1 hora
}
```

---

## 📧 Configuración de Email

### Plantillas de Email

El plugin usa el sistema de emails de WooCommerce. Personalizar en:

**WordPress Admin → WooCommerce → Ajustes → Emails**

Plantillas soportadas:
- ✅ Orden recibida
- ✅ Procesando orden
- ✅ Orden completada
- ✅ Invoicing
- ✅ Confirmación pago

### SMTP Personalizado

```php
// En wp-config.php o functions.php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', '587');
define('MAIL_USER', 'tu@gmail.com');
define('MAIL_PASS', 'tu_contraseña_app');
define('MAIL_FROM', 'noreply@mapiscarvajal.com');
```

---

## 🗄️ Base de Datos

### Tablas Utilizadas

El plugin usa tablas estándar de WordPress/WooCommerce:

```sql
wp_posts                 -- Productos, páginas
wp_postmeta             -- Metadatos de posts
wp_woocommerce_order_items  -- Items de órdenes
wp_woocommerce_order_itemmeta -- Metadatos de items
wp_users                -- Usuarios
wp_usermeta             -- Datos de usuario
```

### Backup Automático

```bash
# Backup semanal (cron job)
0 2 * * 0 mysqldump -u tu_usuario --password=tu_password tu_db | gzip > /backups/db_$(date +\%Y\%m\%d).sql.gz
```

---

## 🚀 Optimización de Performance

### Caching

```php
// En wp-config.php
define('WP_CACHE', true);
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

### CDN para Assets Estáticos

```env
# Opcional: URL de CDN para imágenes/JS/CSS
CDN_URL=https://cdn.mapiscarvajal.com
```

### Lazy Loading de Imágenes

```html
<!-- Automático en WordPress 5.5+ -->
<img src="image.jpg" loading="lazy" />
```

---

## 🌍 Localización y Traducción

### Idiomas Soportados

- ✅ Español (es_ES) - Defecto
- ✅ Inglés (en_US)
- 🔄 Otros idiomas (vía traducción)

### Archivos de Traducción

```
neuromanifest-landing/
└── languages/
    ├── neuromanifest-es_ES.po
    ├── neuromanifest-es_ES.mo
    ├── neuromanifest-en_US.po
    └── neuromanifest-en_US.mo
```

### Función de Traducción

```php
// En cualquier archivo .php
$translated = __('Texto a traducir', 'neuromanifest');
```

---

## 📊 Analytics y Tracking

### Google Analytics

```php
// Agregar en functions.php o Google Tag Manager
ga('send', 'pageview');
ga('ecommerce:addTransaction', {
  'id': $order_id,
  'affiliation': 'Mapiscarvajal',
  'revenue': $total,
  'currency': 'COP'
});
```

### Pixel de Facebook

```php
// Instalar plugin "Facebook for WooCommerce"
// Configurar Pixel ID en admin
```

---

## ✅ Checklist de Configuración Completa

- [ ] Variables `.env` configuradas
- [ ] MercadoPago credenciales validadas
- [ ] HTTPS activo y certificado válido
- [ ] WooCommerce completamente configurado
- [ ] Métodos de envío definidos
- [ ] Métodos de pago habilitados
- [ ] Emails personalizados
- [ ] Analytics habilitado
- [ ] Backups automáticos activos
- [ ] Logs monitoreados
- [ ] Rate limiting implementado

---

## 📞 Soporte Técnico

¿Dudas con la configuración?

- 📧 desarrollo@crecemoslab.com
- 💬 WhatsApp: +57 317 2289838
- 🐛 GitHub Issues

---

**Próximo paso:** Lee [CONTRIBUYENTES.md](./CONTRIBUYENTES.md) para desarrollo colaborativo.
