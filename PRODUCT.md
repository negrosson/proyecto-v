# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Novios y particulares en Chile:** Organizan matrimonios, aniversarios o celebraciones privadas en Santiago (RM) o regiones; necesitan explorar vajilla, sillas, mesas y decoración reales y armar una cotización rápida por WhatsApp sin registrarse ni pagar en línea a ciegas.
- **Banqueteras, productoras y empresas:** Coordinan eventos corporativos, cenas de gala y banquetes masivos; buscan stock verificable en tiempo real, precios claros en CLP, equipamiento gastronómico confiable y despacho/retiro puntual.

## Product Purpose

Catálogo digital oficial y cotizador directo por WhatsApp para **VYS · Productora de Eventos**. Permite revisar disponibilidad por categoría, buscar por nombre o código, armar una lista de arriendo en el navegador y enviarla con fecha y comuna directo al WhatsApp comercial o formulario web para confirmar reserva.

## Positioning

- **Lavado y sanitización 100% incluidos** en vajilla, cristalería y mantelería (el cliente devuelve sin lavar, retirando solo restos sólidos).
- **Cobertura real en toda la Región Metropolitana y Regiones** con despacho y retiro coordinado desde dirección única (`Central Nino García 3541`).
- **Transparencia de stock y precios unitarios en CLP**, respaldado por galería de montajes propios reales.

## Operating Context

- El usuario suele cotizar desde el celular o computador mientras compara proveedores o coordina con su banquetera/pareja.
- El flujo comercial real cierra por **WhatsApp** tras verificar disponibilidad de fecha, flete según comuna y abono de reserva/garantía.
- Atención administrativa y logística: Lunes a Viernes de 09:00 a 17:00 hrs (`productoraeventosvys@gmail.com`).

## Capabilities and Constraints

- Stack existente: Laravel + Blade + Tailwind CSS v4 + Alpine.js (frontend público) y Filament 3 (panel administrativo).
- Carrito de cotización persistido en `localStorage` del navegador (sin cuentas de usuario ni pasarela de pago online).
- Modo claro y modo oscuro soportados en todo el sitio público.
- Páginas públicas principales: Portada + Catálogo (`/`), Landings por categoría (`/arriendo/{slug}`), Montajes (`/montajes`), Cómo Cotizar (`/como-cotizar`) y marco legal (`/terminos-y-condiciones`, `/politica-de-privacidad`, `/politica-de-cookies`).
- Restricciones técnicas: CSP estricta en rutas públicas (`script-src 'self' 'unsafe-inline' 'unsafe-eval'`), prohibición de CDN externos para scripts y optimización para móviles sin scroll horizontal.

## Brand Commitments

- **Nombre oficial:** VYS · Productora de Eventos (Servicios Integrales: Catering, Mobiliario, Mesas, Sillas, Carpas, Toldos).
- **RUT:** `13.697.300-2`
- **Dirección única:** `Central Nino García 3541, Santiago, Región Metropolitana`
- **Correo oficial:** `productoraeventosvys@gmail.com`
- **Identidad visual confirmada:** Estética editorial cálida y sobria (`Cormorant Garamond` para títulos + `Plus Jakarta Sans` para UI), paleta base neutra (`zinc`) con acentos oro/ámbar (`amber`) y verde WhatsApp (`emerald`) para CTAs de contacto.

## Evidence on Hand

- Más de 190 productos activos organizados en 5 categorías reales (`Vajilla`, `Mobiliario`, `Mantelería`, `Equipamiento Cocina`, `Accesorios Bar & Decoración`) con fotos optimizadas en `public/images/products/`.
- Galería de montajes propios en `public/images/hero/` (`hero-1.webp`..`hero-4.webp`) y `public/images/montajes/`.
- Testimonios individuales de productos o reseñas verificadas de clientes en ficha: **no existen aún en la web** (no deben fabricarse).

## Product Principles

1. **Cero fricción hasta WhatsApp:** Agregar artículos y enviar la lista debe tomar segundos, sin login ni formularios burocráticos.
2. **Confianza visual con material real:** Priorizar fotografías reales de productos y montajes propios sobre textos largos o promesas genéricas.
3. **Claridad operativa antes de cotizar:** Stock máximo visible, lavado incluido, garantía y políticas de despacho siempre fáciles de encontrar.
4. **Legibilidad y velocidad en móvil:** La mayoría de las consultas llegan desde el teléfono; todo debe operar cómodamente con una mano.
