# 📄 Sistema de Generación de Archivos Estáticos

Este sistema genera automáticamente archivos HTML estáticos de tus posts y páginas para mejorar el rendimiento y permitir servir contenido desde CDN.

## 🚀 Funcionamiento Automático

### Generación Individual (Automática)
Cuando creas o editas un **post** o **página** desde el admin de Filament:
- ✅ Se genera/actualiza **automáticamente** el archivo estático de ese elemento
- ✅ Si es un post, también se regenera el índice del blog (`/blog/index.html`)
- ✅ Si despublicas (publicado = false), el archivo estático se elimina
- ✅ Si borras un post/página, su archivo estático también se borra

**Gracias a:**
- `PostObserver` - Observa cambios en posts
- `PageObserver` - Observa cambios en páginas
- Registrados en `AppServiceProvider`

### Archivos Generados
```
public/static/
├── blog/
│   ├── index.html                  (Listado de posts)
│   ├── mi-primer-post.html         (Post individual)
│   └── otro-post.html
├── pages/
│   ├── inicio.html
│   └── contacto.html
└── _last_build.json                (Metadata de la última generación)
```

## 🔄 Regeneración Manual

### 1. Comando Artisan
Para regenerar **todos** los archivos estáticos (posts + páginas + blog index):

```bash
php artisan static:regenerate
```

Con confirmación automática:
```bash
php artisan static:regenerate --force
```

**Usa esto cuando:**
- Modificas componentes globales (navbar, footer, etc.)
- Actualizas estilos CSS
- Cambias el layout principal

### 2. Desde el Admin de Filament

#### Botón Global (Regenerar Todo)
En las tablas de **Posts** o **Páginas**:
- Botón: **🔄 Regenerar Todos los Estáticos** (arriba de la tabla)
- Regenera posts + páginas + blog index
- Muestra notificación con estadísticas

#### Botón Individual
En cada fila de la tabla:
- Acción: **Regenerar Estático** (icono de flecha circular)
- Regenera solo ese post/página específico
- Útil si detectas algún problema en un archivo

## ⚡ Servir Archivos Estáticos

El middleware `ServeStaticIfExists` intercepta las peticiones:

```
Usuario solicita: /blog/mi-post
       ↓
Middleware verifica: ¿Existe public/static/blog/mi-post.html?
       ↓
    SÍ → Sirve HTML estático (ultra-rápido) ⚡
       ↓
    NO → Laravel procesa la ruta normalmente
```

**Ventajas:**
- ⚡ Carga ultra-rápida (sin consultas a BD)
- 🌐 Compatible con CDN
- 📊 Mejor SEO
- 💰 Menos carga en el servidor
- 🔍 Header `X-Static-Cache: HIT` para debugging

**El middleware ignora:**
- Rutas del admin (`/admin/*`)
- Métodos que no sean GET
- Rutas que no existen

## 📝 Metadata

El archivo `public/static/_last_build.json` contiene:

```json
{
    "last_build": "2026-01-16T12:34:34+00:00",
    "stats": {
        "posts": 15,
        "pages": 8,
        "errors": 0
    }
}
```

## 🛠️ Archivos del Sistema

```
app/
├── Services/
│   └── StaticGenerator.php         (Lógica de generación)
├── Observers/
│   ├── PostObserver.php            (Auto-genera al guardar posts)
│   └── PageObserver.php            (Auto-genera al guardar páginas)
├── Console/Commands/
│   └── RegenerateStaticFiles.php   (Comando artisan)
└── Http/Middleware/
    └── ServeStaticIfExists.php     (Sirve estáticos si existen)
```

## 🔧 Consideraciones

### Componentes Globales
Si modificas:
- `navbar.blade.php`
- `footer.blade.php`
- `layouts/app.blade.php`
- Cualquier componente global

**Debes regenerar TODO:**
```bash
php artisan static:regenerate --force
```

O desde el admin: **🔄 Regenerar Todos los Estáticos**

### .gitignore
Los archivos estáticos están ignorados en git:
```gitignore
/public/static
```

Se regeneran automáticamente en producción cuando:
- Haces deploy
- Creas/editas contenido

## 🚀 Deploy en Producción

Agrega al script de deploy:

```bash
# Después de composer install y migrations
php artisan static:regenerate --force

# O en un cron job (cada hora)
0 * * * * cd /ruta/proyecto && php artisan static:regenerate --force
```

## 📈 Siguiente Nivel

Para llevar esto más allá, podrías agregar:

1. **Sitemap.xml estático** - Generar automáticamente
2. **RSS Feed estático** - Para lectores RSS
3. **Versionado de componentes** - Detectar cambios en componentes
4. **Warming de cache** - Pre-generar al hacer deploy
5. **CDN sync** - Subir automáticamente a S3/CloudFront
6. **Service Worker** - Cache en el navegador

## ❓ Preguntas Frecuentes

**¿Los estáticos se actualizan al editar un post?**
✅ Sí, automáticamente cuando guardas desde Filament.

**¿Qué pasa si borro un post?**
✅ Se elimina automáticamente el archivo estático.

**¿Cómo sé si estoy viendo la versión estática?**
🔍 Busca el header: `X-Static-Cache: HIT` en las DevTools del navegador.

**¿El admin sigue funcionando normal?**
✅ Sí, el middleware ignora todas las rutas `/admin/*`.

**¿Funciona con el sistema de preview?**
✅ Sí, el botón "Ver" en Filament funciona normalmente.
