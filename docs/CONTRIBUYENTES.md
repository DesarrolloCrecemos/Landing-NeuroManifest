# 👥 Guía de Contribución

¡Gracias por tu interés en contribuir a NeuroManifest Landing! Este documento describe cómo hacerlo.

---

## 📋 Código de Conducta

Todos los contribuidores deben seguir nuestro Código de Conducta:

- ✅ Respeto mutuo y profesionalismo
- ✅ Sin discriminación de ningún tipo
- ✅ Ambiente seguro y acogedor
- ✅ Focalización en el proyecto

---

## 🚀 Cómo Empezar

### 1. Fork el Repositorio

```bash
# En GitHub, click en "Fork"
https://github.com/DesarrolloCrecemos/neuromanifest-landing

# Clonar tu fork
git clone git@github.com:tu-usuario/neuromanifest-landing.git
cd neuromanifest-landing
```

### 2. Crear una Rama de Feature

```bash
# Actualizar main
git checkout main
git pull origin main

# Crear rama con nombre descriptivo
# Convención: feature/nombre-caracteristica o fix/nombre-bug
git checkout -b feature/tu-nueva-caracteristica
```

**Nombres de rama recomendados:**

```
feature/agregar-widget-testimonios
fix/carrito-total-incorrecto
docs/mejorar-readme
refactor/limpiar-css
test/agregar-tests-checkout
```

### 3. Realizar tus Cambios

Editar archivos necesarios siguiendo nuestros estándares.

### 4. Commit con Mensajes Claros

```bash
# Commit siguiendo convención Conventional Commits
git add .
git commit -m "feat: agregar filtro de productos por categoría"

# Ejemplos válidos:
# feat(checkout): agregar validación de RUC
# fix(carrito): corregir cálculo de envío gratis
# docs(readme): actualizar instrucciones de instalación
# style(css): mejorar responsive en móvil
# test(payment): agregar tests para MercadoPago
```

**Prefijos válidos:**

| Prefijo | Uso |
|---------|-----|
| `feat` | Nueva característica |
| `fix` | Corrección de bug |
| `docs` | Cambios en documentación |
| `style` | Cambios CSS/formato |
| `refactor` | Reorganización de código |
| `test` | Agregar o actualizar tests |
| `chore` | Tareas de mantenimiento |
| `perf` | Mejora de performance |

### 5. Push a tu Fork

```bash
git push origin feature/tu-nueva-caracteristica
```

### 6. Crear Pull Request (PR)

1. Ir a GitHub: https://github.com/DesarrolloCrecemos/neuromanifest-landing
2. Click en "Compare & pull request"
3. Llenar descripción:

```markdown
## Descripción
Breve descripción de qué cambio realiza.

## Tipo de Cambio
- [ ] Bug fix (cambio que corrige un problema)
- [ ] Característica nueva
- [ ] Breaking change (cambio que rompe compatibilidad)
- [ ] Cambio en documentación

## Testing
Describe cómo has probado los cambios.

## Checklist
- [ ] Mi código sigue los estándares del proyecto
- [ ] He actualizado la documentación
- [ ] He agregado tests (si aplica)
- [ ] Mis cambios no generan warnings
- [ ] He probado en navegadores (Chrome, Firefox, Safari)

## Screenshots (si aplica)
[Agregar capturas de pantalla aquí]

## Issues Relacionados
Cierra #[número de issue]
```

---

## 📝 Estándares de Código

### PHP (WordPress)

Seguir [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/) con PSR-2:

```php
<?php
/**
 * Descripción clara de la función
 *
 * @param string $param1 Descripción del parámetro
 * @param int $param2 Descripción del parámetro
 * @return array Descripción del retorno
 *
 * @since 1.0
 */
function neuromanifest_mi_funcion( $param1, $param2 = 0 ) {
    // Validdar inputs
    if ( empty( $param1 ) ) {
        return new WP_Error( 'invalid_param', 'Parámetro inválido' );
    }
    
    // Lógica aquí
    $result = array(
        'status' => 'success',
        'data'   => $param1,
    );
    
    return $result;
}
```

**Reglas clave:**
- ✅ Nomenclatura snake_case para funciones
- ✅ Documentación phpDoc en toda función
- ✅ Indentación: 4 espacios
- ✅ Máximo 100 caracteres por línea
- ✅ Usar `sanitize_*` y `esc_*` para datos

### JavaScript

Seguir [Google JavaScript Style Guide](https://google.github.io/styleguide/javascriptguide.html):

```javascript
/**
 * Descripción de la función
 * @param {string} param1 - Descripción
 * @param {number} [param2=0] - Parámetro opcional
 * @returns {void}
 */
(function($) {
  'use strict';

  function miFunction(param1, param2 = 0) {
    // Validar input
    if (!param1) {
      console.error('param1 es requerido');
      return;
    }

    // Lógica aquí
    const result = {
      status: 'success',
      data: param1
    };

    return result;
  }

  // Exportar si es necesario
  window.neuromanifest = window.neuromanifest || {};
  window.neuromanifest.miFunction = miFunction;
})(jQuery);
```

**Reglas clave:**
- ✅ camelCase para variables y funciones
- ✅ UPPER_SNAKE_CASE para constantes
- ✅ JSDoc para funciones complejas
- ✅ Usar const/let en lugar de var
- ✅ No usar window globals sin necesidad

### CSS

Seguir [SMACSS](http://smacss.com/) y [BEM](http://getbem.com/):

```css
/* Componente principal */
.prolend-button {
  display: inline-block;
  padding: 12px 24px;
  background: var(--primary-color);
  color: white;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
}

/* Modificador */
.prolend-button--secondary {
  background: var(--secondary-color);
}

.prolend-button--small {
  padding: 8px 16px;
  font-size: 0.875rem;
}

/* Pseudo-clase */
.prolend-button:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}

/* Elemento dentro del componente */
.prolend-button__icon {
  margin-right: 8px;
  vertical-align: middle;
}
```

**Reglas clave:**
- ✅ Nomenclatura BEM (Block__Element--Modifier)
- ✅ Usar custom properties (variables CSS)
- ✅ Mobile-first (media queries progresivas)
- ✅ Sin IDs para estilos (solo para JS)
- ✅ Máximo 80 caracteres por línea

---

## 🧪 Testing

### Pruebas Unitarias (PHPUnit para PHP)

```bash
# Instalar PHPUnit
composer require --dev phpunit/phpunit

# Crear test
php ./vendor/bin/phpunit tests/TestMiClase.php

# Correr todos los tests
php ./vendor/bin/phpunit
```

**Ejemplo de test:**

```php
<?php
class NeuromanifestTest extends WP_UnitTestCase {
    public function test_function_returns_array() {
        $result = neuromanifest_mi_funcion('test');
        $this->assertIsArray($result);
        $this->assertEquals('success', $result['status']);
    }
}
```

### Pruebas Manuales

Antes de hacer PR, probar:

- [ ] Landing se carga correctamente
- [ ] Responsive en móvil (375px, 768px, 1024px)
- [ ] Buttons y forms funcionan
- [ ] No hay errores en console del navegador
- [ ] Validación de formularios funciona
- [ ] Carrito calcula correctamente
- [ ] Checkout procesa órdenes

---

## 📚 Documentación

Cada característica nueva debe incluir:

- ✅ Comentarios en el código
- ✅ README actualizado
- ✅ Ejemplos de uso
- ✅ Configuración en `.env.example`
- ✅ Cambios en CHANGELOG.md

### Actualizar Documentación

```bash
# 1. Actualizar README.md con tu feature
# 2. Agregar instrucciones en docs/CONFIGURACION.md
# 3. Crear/actualizar docs/FEATURE-tu-feature.md (si es compleja)
```

---

## 🐛 Reportar Bugs

### Usar GitHub Issues

1. Ir a: https://github.com/DesarrolloCrecemos/neuromanifest-landing/issues
2. Click en "New Issue"
3. Llenar:

```markdown
## Descripción del Bug
Descripción clara del problema.

## Pasos para Reproducir
1. Ir a [página]
2. Click en [elemento]
3. Resultado inesperado: [qué sucede]

## Resultado Esperado
[Qué debería suceder]

## Entorno
- SO: [Windows/Mac/Linux]
- Navegador: [Chrome/Firefox/Safari]
- Versión WordPress: [5.8]
- Versión WooCommerce: [4.5]
- PHP: [7.4]

## Logs/Screenshots
[Agregar error logs o capturas]

## Severity
- [ ] Critical (no funciona nada)
- [ ] High (función principal rota)
- [ ] Medium (impacta funcionalidad)
- [ ] Low (cosmético)
```

---

## 📌 Requisitos para PR Aceptados

Todos los PRs deben:

- ✅ Pasar los tests automáticos (GitHub Actions)
- ✅ Tener al menos 1 review aprobado
- ✅ No tener conflictos de merge
- ✅ Seguir estándares de código
- ✅ Incluir documentación
- ✅ Mensaje commit descriptivo
- ✅ Branch actualizada contra main

---

## 🔄 Proceso de Review

1. **Validación Automática** (~5 min)
   - ✅ Linting
   - ✅ Tests unitarios
   - ✅ Build

2. **Review Manual** (~24h)
   - ✅ Code review
   - ✅ Pruebas manuales
   - ✅ Documentación

3. **Merge** (si está aprobado)
   - ✅ Squash and merge a main
   - ✅ Cerrar rama

---

## 🎯 Áreas de Contribución Necesitadas

Ayuda especialmente en:

- 🐛 **Bugs** - Reportados en issues
- ✨ **Características** - Solicitadas en discussions
- 📖 **Documentación** - Mejorar guías
- 🧪 **Tests** - Aumentar cobertura
- 🌍 **Traducción** - Idiomas adicionales
- ♿ **Accesibilidad** - WCAG compliance
- 📱 **Mobile** - Optimizaciones

---

## 💰 Reconocimiento

Todos los contribuidores serán reconocidos en:

- ✅ GitHub Contributors
- ✅ CHANGELOG.md
- ✅ README.md (sección Contributors)

---

## 📞 Contacto

¿Preguntas o sugerencias?

- 💬 Discussions en GitHub
- 📧 desarrollo@crecemoslab.com
- 💬 WhatsApp: +57 317 2289838

---

## ✅ Checklist Pre-Commit

Antes de hacer push:

- [ ] Código sigue estándares
- [ ] Sin archivos sensibles (`.env`, contraseñas)
- [ ] Tests pasan localmente
- [ ] Documentación actualizada
- [ ] Mensaje commit descriptivo
- [ ] Branch nombre válido
- [ ] `.env` no está commiteado
- [ ] No hay conflictos de merge

---

**¡Gracias por contribuir a NeuroManifest Landing! 🙌**

Tu aporte ayuda a mejorar la herramienta para todos.
