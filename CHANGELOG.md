# Historial de cambios

## 2.1.0 - 2026-12-19
- La descripción automática ahora utiliza exclusivamente el primer elemento HTML `<p>` de `post_content`; si no existe, queda vacía.
- La imagen SEO predeterminada utiliza el logo exacto de Acámpolis; no recurre a la imagen destacada de WordPress.
- Metadatos Open Graph y Twitter Cards ampliados.
- Schema con selección ampliada de tipos admitidos por la especificación.
- Nueva administración de robots.txt virtual mediante WordPress.
- Se añade control de datos sociales y URL de logo/imagen predeterminada en configuración.

Nota: no se certifica producción hasta probar en una instalación WordPress real, incluyendo Bold Builder, tema y coexistencia con otros plugins SEO.

## 2.2.0 - 2026-12-19
- Sitemap con generación desde el administrador, caché, actualización programada al guardar contenido y exclusión de noindex/canonicals externas.
- Pantalla de robots.txt con detección de archivo físico y combinación de reglas existentes.
- Schema JSON-LD ampliado con dirección PostalAddress, tipos controlados, autor, fechas y breadcrumbs jerárquicos.
- SEO individual para términos de taxonomía.
- Metabox ampliado con intención, público objetivo, ubicación y vista previa de Google.
- Auditoría con conteo de palabras Unicode, H1 repetidos, URL larga, títulos/descripciones duplicados y detección de páginas huérfanas en post_content.
- Corregida la prioridad del propietario de metadatos cuando se selecciona Tema/Otro.
- Imagen fallback fijada al logo indicado; imagen individual tiene prioridad.

## 2.2.0 - 2026-12-19
- Sitemap con generación desde el administrador, caché, actualización programada al guardar contenido y exclusión de noindex/canonicals externas.
- Pantalla de robots.txt con detección de archivo físico y combinación de reglas existentes.
- Schema JSON-LD ampliado con dirección PostalAddress, tipos controlados, autor, fechas y breadcrumbs jerárquicos.
- SEO individual para términos de taxonomía.
- Metabox ampliado con intención, público objetivo, ubicación y vista previa de Google.
- Auditoría con conteo de palabras Unicode, H1 repetidos, URL larga, títulos/descripciones duplicados y detección de páginas huérfanas en post_content.
- Corregida la prioridad del propietario de metadatos cuando se selecciona Tema/Otro.
- Imagen fallback fijada al logo indicado; imagen individual tiene prioridad.

## 3.0.0 — 2026-12-19
- Incorporado gestor de redirecciones 301/302 desde el administrador.
- Añadido aviso explícito en auditoría de que el conteo de enlaces no verifica estado HTTP.
- Ampliada comprobación de presencia de keyword y extracción de contenido.
- Incluida portada en sitemap.
- Actualizada documentación con límites y pruebas reales pendientes.
