# Reporte de implementación

## Proyecto

- Proyecto creado con Laravel 12 en la raíz de esta carpeta (framework 12.70.2).
- Livewire 3.8.11 instalado y usado para renderizar la página del portafolio.
- Frontend preparado con Vite, npm y estilos adaptables a escritorio y móvil.

## Interfaces implementadas

- **Inicio** (`/`): presentación, fotografía, introducción y enlaces a las otras páginas.
- **Tecnologías** (`/tecnologias`): tarjetas de proyectos para C/C++, Python/OpenCV y desarrollo web.
- **Experiencia** (`/experiencia`): certificaciones, cursos, competencias e investigación de las referencias.
- **Contacto** (`/contacto`): GitHub, Instagram y correo electrónico.

La barra de navegación compartida lleva a páginas independientes. El diseño conserva el encabezado negro y las tarjetas oscuras de las referencias, con ajustes para pantallas pequeñas.

## Datos y enlaces

Los textos, imágenes, URLs de proyectos y datos de contacto se editan en `config/portfolio.php`. Cada tarjeta de tecnología abre su repositorio específico; GitHub, Instagram y Gmail tienen sus propios enlaces.

## Imágenes

La carpeta `public/images` incluye un README con los nombres y tamaños recomendados para tus imágenes. Mientras falten, la interfaz muestra marcadores integrados.

## Base de datos

El portafolio no consulta ni requiere una base de datos. `.env` no contiene variables de conexión; sesiones y caché usan archivos, y la cola funciona de forma síncrona.

## Ejecución

```bash
npm install
npm run build
php artisan serve
```

Vite se compiló correctamente y el servidor quedó iniciado en [http://127.0.0.1:8080](http://127.0.0.1:8080). El puerto 8000 y los siguientes hasta el 8010 no aceptaron la escucha, por eso se usó el 8080.
