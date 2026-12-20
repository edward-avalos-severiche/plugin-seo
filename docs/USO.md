# Manual de uso

## SEO individual
Edita una página, entrada o CPT habilitado y utiliza el metabox **ACAMPOLIS SEO PRO**. El modo Automático deriva el título del título real y la descripción del primer párrafo HTML `<p>` de `post_content`. Si no existe un párrafo con texto, no inventa una descripción. El modo Manual usa los valores manuales no vacíos y mantiene los valores automáticos como respaldo cuando el campo queda vacío.

Configura keyword principal/secundarias, intención, público, ubicación, canonical, robots, tipo Schema e imagen social. La imagen se selecciona mediante la biblioteca multimedia nativa; ALT y título se guardan por contenido.

## Auditoría
La puntuación es orientativa. Cada regla muestra estado, detalle y recomendación. La auditoría se basa en el contenido almacenado y puede no detectar elementos que un constructor inserte solo durante el renderizado. Los enlaces se cuentan, pero no se comprueba automáticamente su estado HTTP.

## Sitemap y robots
El sitemap se publica en `/asp-sitemap.xml`. El editor robots modifica la salida virtual de WordPress; si existe un `robots.txt` físico en la raíz, Apache/Nginx/cPanel puede servirlo en su lugar.

## Redirecciones
En **ACAMPOLIS SEO → Redirecciones**, agrega la ruta antigua, URL destino y código 301/302. Las reglas se ejecutan en peticiones 404 gestionadas por WordPress. No reemplazan reglas del servidor web.
