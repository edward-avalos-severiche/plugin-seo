# ACAMPOLIS SEO PRO 3.0.0

Sistema SEO propio para WordPress. No replica la interfaz ni el flujo de Yoast: organiza la automatización por contenido, control explícito de propietarios de metadatos, auditoría editorial/técnica, Schema JSON-LD, sitemap, robots.txt y redirecciones.

## Incluye
- SEO automático desde título y primer párrafo HTML real (`<p>`) del contenido almacenado. Si no existe ese párrafo con texto, la descripción queda vacía y la auditoría lo advierte.
- Modo automático/manual por contenido; el valor manual no vacío prevalece.
- Canonical, robots, Open Graph, Twitter Cards y selector de imagen nativo de WordPress. Fallback de imagen: `https://acampolis.com/wp-content/uploads/2017/05/logo.png`.
- Metabox para tipos públicos seleccionados; análisis de encabezados, texto, imágenes ALT, enlaces y metadatos.
- JSON-LD Organization, WebSite, WebPage, Article/BlogPosting, BreadcrumbList, Service, LocalBusiness, Person y FAQPage condicional.
- Sitemap XML en `/asp-sitemap.xml`, robots virtual con aviso de archivo físico y gestor de redirecciones 301/302.
- Configuración para elegir propietario por tipo de metadato y reducir duplicados con plugins SEO.

## Instalación
1. Haz copia de seguridad.
2. Sube `acampolis-seo-pro` a `/wp-content/plugins/` o instala el ZIP desde Plugins → Añadir nuevo → Subir plugin.
3. Activa ACAMPOLIS SEO PRO.
4. Abre ACAMPOLIS SEO → Configuración y elige un solo propietario para title, description, canonical, robots, Schema y social.
5. Guarda una vez Ajustes → Enlaces permanentes y revisa `/asp-sitemap.xml`.

## Alcance y límites
La auditoría analiza el contenido guardado en `post_content`; no ejecuta shortcodes ni inspecciona el DOM final de los constructores. La detección de enlaces entrantes/huérfanas es heurística sobre enlaces almacenados. Esta versión no realiza rastreo HTTP masivo de enlaces, no calcula PageRank ni datos de volumen/dificultad de keywords. El sitemap actual es un único XML y no implementa sitemap index paginado por encima de 50.000 URLs.

## Requisitos
WordPress 5.x+, PHP 7.2+ (PHP 8.x recomendado), permisos de escritura normales para WordPress.
