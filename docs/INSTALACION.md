# 📦 Guía de Instalación Completa

Instrucciones detalladas paso a paso para instalar NeuroManifest Landing.

---

## 📋 Pre-requisitos

Antes de comenzar, asegúrate de tener:

### Stack Requerido

- ✅ **WordPress 5.8+** instalado y funcionando
- ✅ **WooCommerce 4.0+** activado
- ✅ **PHP 7.2+** instalado en el servidor
- ✅ **HTTPS/SSL** habilitado (obligatorio para MercadoPago)
- ✅ **Git** instalado (para clonación)
- ✅ Acceso a **FTP/SFTP** o **SSH** al servidor

### Credenciales Necesarias

- 🔑 Credenciales de **MercadoPago** (Public Key)
- 📞 Número de **WhatsApp** para contacto
- 🔗 URLs de **productos** en tu dominio
- 🌐 Acceso admin a WordPress

---

## 🚀 Instalación Paso a Paso

### Paso 1: Descargar/Clonar el Código

#### Opción A: Git Cloning (Recomendado)

```bash
# Navegar a la carpeta de plugins
cd /ruta/a/wordpress/wp-content/plugins/

# Clonar el repositorio
git clone git@github.com-crecemos:DesarrolloCrecemos/neuromanifest-landing.git

# Entrar a la carpeta
cd neuromanifest-landing
```

#### Opción B: Descargar ZIP Manualmente

1. Ir a: https://github.com/DesarrolloCrecemos/neuromanifest-landing
2. Click en **Code → Download ZIP**
3. Extraer ZIP en `/wp-content/plugins/`
4. Renombrar carpeta a `neuromanifest-landing`

---

### Paso 2: Establecer Permisos

```bash
# En Linux/Mac (SSH)
chmod 755 neuromanifest-landing
chmod 644 neuromanifest-landing/*.{php,js,css}
chmod 755 neuromanifest-landing/assets
```

**En Windows (FTP):**
- Asegurar que los archivos tengan permisos de lectura para el servidor web

---

### Paso 3: Configurar Variables de Entorno

```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Editar con tu editor favorito
nano .env  # En Linux/Mac
# O abrir con Notepad en Windows
```

**Contenido mínimo de `.env`:**

```env
################################################################################
# MERCADOPAGO
################################################################################
MP_PUBLIC_KEY=TEST-tu-public-key-aqui

################################################################################
# CONTACTO
################################################################################
WHATSAPP_PHONE=573172289838

################################################################################
# URLS PRODUCTOS
################################################################################
PRODUCT_URL_BOXESENCIAL=https://tudominio.com/tu-producto-1/
PRODUCT_URL_NEURORESET=https://tudominio.com/tu-producto-2/
PRODUCT_URL_NEUROACCION=https://tudominio.com/tu-producto-3/

################################################################################
# REDES SOCIALES
################################################################################
INSTAGRAM_URL=https://www.instagram.com/tu-cuenta/
TIKTOK_URL=https://www.tiktok.com/@tu-cuenta

################################################################################
# SEGURIDAD Y DEBUG
################################################################################
SANDBOX_MODE=true
DEBUG_MODE=false
DEBUG_LOG_PAYMENT_INFO=false
```

**⚠️ Seguridad CRÍTICA:**
- ✅ **NUNCA** commitear `.env` con valores reales
- ✅ **SIEMPRE** usar valores TEST primero
- ✅ **NUNCA** compartir credenciales en chats/emails

---

### Paso 4: Verificar Instalación de WooCommerce

En **WordPress Admin**:

1. Ir a **Plugins**
2. Buscar "WooCommerce"
3. Confirmar que esté **Activado**

Si no está instalado:
- Click en **Agregar nuevo**
- Buscar "WooCommerce"
- Click en **Instalar ahora** → **Activar**

---

### Paso 5: Activar el Plugin

En **WordPress Admin**:

1. Ir a **Plugins**
2. Buscar "NeuroManifest Landing Page"
3. Click en **Activar**

✅ Deberías ver el mensaje: "Plugin activado correctamente"

---

### Paso 6: Crear Páginas del Sitio

En **WordPress Admin → Páginas → Agregar nueva página**

#### Crear 4 páginas:

| Página | Título | Slug | Shortcode |
|--------|--------|------|-----------|
| 1 | Inicio | `inicio` | `[neuromanifest_landing]` |
| 2 | Tienda | `tienda` | `[neuromanifest_shop]` |
| 3 | Carrito | `carrito` | `[neuromanifest_cart]` |
| 4 | Checkout | `checkout` | `[neuromanifest_checkout]` |

**Proceso para cada página:**

1. Click en "Agregar nueva página"
2. Título: `[nombre_página]`
3. Slug (URL): `[slug_minuscula]`
4. En el editor, pegar el `[shortcode]` correspondiente
5. Click en **Publicar**

---

### Paso 7: Configurar WooCommerce Settings

En **WordPress Admin → WooCommerce → Ajustes**

#### Sección: General
- ✅ País por defecto: **Colombia (CO)**
- ✅ Dirección: Tu dirección comercial
- ✅ Moneda: **Peso Colombiano (COP)**

#### Sección: Productos
- ✅ Medidas: Según tu preferencia
- ✅ Cálculo de impuestos: **Según tu legislación**

#### Sección: Envío
1. Click en **Zonas de envío**
2. Click en **Agregar zona**
3. Nombre: "Colombia"
4. Regiones: Seleccionar "Colombia"
5. Métodos de envío: Agregar método (ej: "Envío Estándar")

#### Sección: Pagos
1. Click en **Configuración de pagos**
2. Buscar "MercadoPago" (si el gateway está disponible)
3. Habilitar y configurar credenciales

---

### Paso 8: Crear Productos de Prueba

En **WordPress Admin → Productos → Agregar producto**

**Crear 3 productos de ejemplo:**

```
Producto 1:
- Nombre: NeuroManifest Box Esencial
- Precio: $50000
- Descripción breve: "Tu primer ritual de expansión consciencia"

Producto 2:
- Nombre: NeuroReset
- Precio: $85000
- Descripción corta: "Resetea patrones mentales limitantes"

Producto 3:
- Nombre: NeuroAcción
- Precio: $120000
- Descripción corta: "Convierte intención en acción"
```

---

### Paso 9: Verificar Funcionalidad

Abre tu navegador y prueba:

1. **Landing:** `https://tudominio.com/inicio/`
   - ✅ Nav aparece
   - ✅ Hero section visible
   - ✅ Botones funcionales

2. **Tienda:** `https://tudominio.com/tienda/`
   - ✅ Productos aparecen
   - ✅ Botón "Agregar carrito" funciona

3. **Carrito:** `https://tudominio.com/carrito/`
   - ✅ Items aparecen
   - ✅ Cantidades editables
   - ✅ Totales calculan correctamente

4. **Checkout:** `https://tudominio.com/checkout/`
   - ✅ Formulario aparece
   - ✅ Campos requeridos marcados
   - ✅ MercadoPago SDK carga

---

## ⚠️ Checklist de Instalación

- [ ] WordPress 5.8+ instalado
- [ ] WooCommerce 4.0+ activado
- [ ] HTTPS habilitado
- [ ] Plugin descargado/clonado
- [ ] `.env` creado con credenciales
- [ ] Plugin activado en Admin
- [ ] 4 páginas creadas con shortcodes
- [ ] WooCommerce configurado
- [ ] 3+ productos de prueba creados
- [ ] Funcionalidad básica verificada
- [ ] `.env` está en `.gitignore` (no commitear)

---

## 🔐 Consideraciones de Seguridad

### Antes de Ir a Producción

- ✅ Cambiar `SANDBOX_MODE=true` a `SANDBOX_MODE=false`
- ✅ Actualizar credenciales a valores **REALES** de MercadoPago
- ✅ Verificar HTTPS certificado válido
- ✅ Revisar que `.env` **NO esté en Git**
- ✅ Configurar backups automáticos
- ✅ Pruebas de pago con tarjeta TEST

### Credenciales de Prueba MercadoPago

```
Tarjeta TEST: 5031 7557 3453 2430
Expiración: 11/25
CVV: 123
```

---

## 🆘 Solución de Problemas

### Plugin no aparece en Admin

**Solución:**
```bash
# Verificar permisos
chmod 755 neuromanifest-landing

# Regenerar lista de plugins
wp plugin list # Si tienes WP-CLI
```

### MercadoPago SDK no carga

**Solución:**
- ✅ Verificar HTTPS activo
- ✅ Verificar `MP_PUBLIC_KEY` en `.env`
- ✅ Limpiar caché del navegador (Ctrl+F5)

### Estilos CSS no aparecen

**Solución:**
```bash
# Limpiar caché de WordPress transients
# En WordPress Admin:
# - Ir a Tools → Site Health → Debug
# - O agregar en functions.php:
delete_transient('neuromanifest_css_version');
```

### Carrito vacío después de agregar producto

**Solución:**
- ✅ Verificar WooCommerce activado
- ✅ Verificar cookies habilitadas
- ✅ Revisar error_log del servidor

---

## 📞 Soporte

¿Problemas? Contacta a:
- 📧 Email: desarrollo@crecemoslab.com
- 💬 WhatsApp: +57 317 2289838
- 🐛 Issues: GitHub Issues repository

---

**Felicidades 🎉 - ¡Tu instalación está completa!**

Lee [QUICK-START.md](./QUICK-START.md) para saber qué hacer a continuación.
