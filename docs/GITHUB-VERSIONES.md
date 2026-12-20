# GitHub: crear el repositorio y subir la carpeta local

Crea en GitHub un repositorio vacío llamado `acampolis-seo-pro` (sin README, licencia ni .gitignore). Para subir directamente la carpeta existente de Windows, abre PowerShell y ejecuta:

```powershell
cd D:\xampp\htdocs\acampolis-seo
git init
git add .
git commit -m "Initial commit - ACAMPOLIS SEO PRO"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/acampolis-seo-pro.git
git push -u origin main
```

Reemplaza `TU_USUARIO` por tu usuario real de GitHub. Si ya existe un remoto, revisa `git remote -v`; para cambiarlo usa:

```powershell
git remote set-url origin https://github.com/TU_USUARIO/acampolis-seo-pro.git
```

## Subir cambios posteriores

```powershell
cd D:\xampp\htdocs\acampolis-seo
git status
git add .
git commit -m "Describe los cambios realizados"
git push
```

No publiques secretos, contraseñas, `.env`, `wp-config.php`, bases de datos ni copias del sitio. Mantén el repositorio privado durante desarrollo. No crees un tag estable hasta completar las pruebas en WordPress real.
