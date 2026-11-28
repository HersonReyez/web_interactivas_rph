<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111111">
    <meta name="description" content="Portafolio de Herson, estudiante de Ingeniería en Sistemas Inteligentes en la UASLP.">
    <title>{{ $title ?? 'Portafolio | Herson' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <a class="skip-link" href="#main-content">Saltar al contenido</a>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Herson, ir al inicio">
                <span class="brand-image image-frame image-frame--logo">
                    <img src="{{ asset('images/brand-logo.png') }}" alt="Ilustración de Herson" onerror="this.hidden = true">
                    <span class="image-fallback image-fallback--logo" aria-hidden="true">H.</span>
                </span>
                <span class="brand-copy"><strong>Herson</strong><span>Portafolio personal</span></span>
            </a>

            <nav class="main-nav" aria-label="Navegación principal">
                <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
                <a href="{{ route('technologies') }}" @class(['is-active' => request()->routeIs('technologies')]) @if (request()->routeIs('technologies')) aria-current="page" @endif>Tecnologías</a>
                <a href="{{ route('experience') }}" @class(['is-active' => request()->routeIs('experience')]) @if (request()->routeIs('experience')) aria-current="page" @endif>Experiencia</a>
                <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif>Contacto</a>
            </nav>
        </div>
    </header>

    <main id="main-content">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="section-shell footer-inner">
            <a class="footer-brand" href="{{ route('home') }}">Herson<span>.</span></a>
            <p>Hecho con curiosidad en San Luis Potosí.</p>
            <a class="back-top" href="{{ route('home') }}">Ir al inicio ↑</a>
        </div>
    </footer>
    @livewireScripts
</body>
</html>
