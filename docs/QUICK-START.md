# ⚡ Quick Start - 5 minutos

Inicia con NeuroManifest Landing en menos de 5 minutos.

---

## ✅ Step 1: Descargar & Activar (1 min)

```bash
# 1. Clonar el repositorio
git clone git@github.com-crecemos:DesarrolloCrecemos/neuromanifest-landing.git

# 2. Mover a plugins de WordPress
mv neuromanifest-landing /ruta/a/wordpress/wp-content/plugins/
```

En **WordPress Admin**:
- Ir a **Plugins**
- Buscar "NeuroManifest Landing"
- Click en **Activar**

---

## ✅ Step 2: Configurar Entorno (2 min)

```bash
# 1. Entrar a la carpeta del plugin
cd wp-content/plugins/neuromanifest-landing

# 2. Crear archivo .env
cp .env.example .env

# 3. Editar .env con tus valores
# (Ejemplo en Windows: abrir con Notepad)
notepad .env
```

**Mínimo requerido en `.env`:**

```env
MP_PUBLIC_KEY=TEST-284931e8-d828-4932-ab55-54e298a5e781
WHATSAPP_PHONE=573172289838
SANDBOX_MODE=true
```

---

## ✅ Step 3: Crear Páginas (2 min)

En **WordPress Admin → Páginas → Nueva Página**:

### Página 1: Landing
- **Título**: Inicio
- **URL**: `/`
- **Contenido**:
  ```
  [neuromanifest_landing]
  ```

### Página 2: Tienda
- **Título**: Tienda
- **URL**: `/tienda/`
- **Contenido**:
  ```
  [neuromanifest_shop]
  ```

### Página 3: Carrito
- **Título**: Carrito
- **URL**: `/carrito/`
- **Contenido**:
  ```
  [neuromanifest_cart]
  ```

### Página 4: Checkout
- **Título**: Checkout
- **URL**: `/checkout/`
- **Contenido**:
  ```
  [neuromanifest_checkout]
  ```

Guardar cada página como **Borrador** o **Publicada**.

---

## ✅ Step 4: Configurar WooCommerce (opcional pero recomendado)

En **WooCommerce → Ajustes**:

1. **General** → País: Colombia (CO)
2. **Impuestos** → Zona de impuestos (dejar por defecto)
3. **Envío** → Agregar zona de envío para Colombia

---

## ✅ ¡Listo! 🎉

Tu landing está activa en:
- Landing: `https://tudominio.com/`
- Tienda: `https://tudominio.com/tienda/`
- Carrito: `https://tudominio.com/carrito/`
- Checkout: `https://tudominio.com/checkout/`

---

## 🔧 Próximos Pasos Recomendados

- [ ] Configurar MercadoPago en producción (cambiar a credenciales reales)
- [ ] Agregar productos en WooCommerce
- [ ] Personalizar colores y fuentes (en tu tema hijo)
- [ ] Configurar políticas de privacidad
- [ ] Testing en navegadores (Chrome, Safari, Firefox, Edge)

---

## 💬 ¿Problemas?

Ver [README.md](./README.md#-problemas-comunes) para solución de problemas comunes.

Contactar: desarrollo@crecemoslab.com
