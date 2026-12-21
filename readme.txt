=== ACAMPOLIS SEO PRO ===
Contributors: acampolis
Tags: seo, sitemap, schema, audit, metadata
Requires at least: 5.0
Requires PHP: 7.2
Stable tag: 3.0.0
License: GPLv2 or later

Sistema SEO independiente para WordPress, basado en automatización por contenido, auditoría y control de metadatos. No es una copia de la interfaz de Yoast.

== Funcionalidades ==
* SEO Title automático desde el título real y descripción automática desde el primer párrafo HTML <p> almacenado.
* Modo Automático/Manual por contenido y campos SEO individuales.
* Canonical, robots, Open Graph, Twitter Cards e imagen seleccionada con el uploader nativo.
* Fallback de imagen fijo al logo de Acámpolis indicado en la configuración del proyecto.
* Auditoría de títulos, descripciones, H1, jerarquía, contenido, keyword, ALT, enlaces, canonical e indexación.
* JSON-LD Organization, WebSite, WebPage, Article, BlogPosting, BreadcrumbList, Service, LocalBusiness, Person y FAQPage condicional.
* Sitemap XML y editor de robots virtual.
* Gestor de redirecciones 301 y 302 desde WordPress.
* Detección de otros plugins SEO y selector de propietario por metadato.

== Instalación ==
1. Haz una copia de seguridad.
2. Sube el ZIP desde Plugins > Añadir nuevo > Subir plugin o copia la carpeta a wp-content/plugins/.
3. Activa ACAMPOLIS SEO PRO.
4. Configura el propietario de cada etiqueta en ACAMPOLIS SEO > Configuración.
5. Guarda Ajustes > Enlaces permanentes y comprueba el sitemap.

== Limitaciones ==
La auditoría analiza contenido almacenado y no el DOM final de cada constructor. No ejecuta shortcodes. No incorpora crawler HTTP automático de enlaces rotos ni análisis semántico avanzado de canibalización. El sitemap es un XML único, sin índice paginado para más de 50.000 URLs. Requiere pruebas de integración en staging antes de producción.

== Pruebas ==
La entrega incluye sintaxis PHP y pruebas unitarias aisladas de primer párrafo y fallback de imagen. No se afirma activación ni compatibilidad real con temas/constructores/plugins SEO sin una instalación WordPress de prueba.
