# Estructuras de Control y Arreglos en PHP

Autores: Abner Moises Sarmiento Valencia, Carlos Roberto Silva Chacón, Miriam Vázquez Guzmán

Mini sitio web de ejemplo que muestra **condicionales** (`if`, `elseif`, `else`, `switch`), **bucles** (`for`, `while`, `foreach`) y **arreglos** (indexados, asociativos, multidimensionales) en PHP.

## Estructura
```
/ (raíz)
├── index.php
├── condicionales.php
├── bucles.php
├── arreglos.php
├── css/
│   └── styles.css
├── includes/
│   ├── header.php
│   ├── menu.php
│   └── footer.php
└── img/
```

## Requisitos cubiertos
- 4 páginas PHP conectadas con `<nav>` (reutilizado con `include()`).
- CSS externo (`/css/styles.css`).
- Variables, `echo`, `date()`, `count()`.
- Condicionales (`if/elseif/else`, `switch`), bucles (`for/while/foreach`).
- Arreglos indexados, asociativos y multidimensionales, recorridos con control de flujo.
- Comentarios breves en el código.

## Cómo ejecutar localmente
1. Instala PHP (8.x recomendado).
2. En la carpeta del proyecto, abre una terminal y ejecuta:
   ```bash
   php -S localhost:8000
   ```
3. Abre <http://localhost:8000> en tu navegador.

> Nota: Las rutas de los enlaces asumen que el proyecto está en la raíz del virtual host. En 000webhost/InfinityFree suele ser `public_html/`. Sube todo el contenido de este proyecto a esa carpeta.

## Publicación
- **000webhost**: Crea sitio → Administrar sitio → Administrador de archivos → sube el contenido a `public_html/`.
- **InfinityFree**: Crea cuenta → File Manager o FTP → sube a `htdocs/`.
- Asegúrate de que tu `index.php` esté en la raíz pública.

## GitHub
1. Crea el repositorio (por ejemplo, `estructuras-php`).
2. Sube los archivos.
3. Añade este README y actualiza aquí los enlaces:
   - Repositorio público: `https://github.com/tu_usuario/estructuras-php`
   - Sitio publicado: `https://tu_usuario.000webhostapp.com`

---

> Autor/Equipo: *(edita aquí tu nombre o equipo)*