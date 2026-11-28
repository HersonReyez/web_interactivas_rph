<section class="hero section-shell" id="inicio" aria-labelledby="hero-title">
    <div class="hero-photo-wrap">
        <div class="hero-orbit hero-orbit--one"></div>
        <div class="hero-orbit hero-orbit--two"></div>
        <div class="hero-photo image-frame image-frame--portrait">
            <img src="{{ asset('images/profile.jpg') }}" alt="Fotografía de Herson en la UASLP" onerror="this.hidden = true">
            <span class="image-fallback image-fallback--portrait" aria-hidden="true"><span>HR</span></span>
        </div>
        <span class="photo-caption"><span class="status-dot"></span> San Luis Potosí, México</span>
    </div>

    <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-line"></span> Portafolio · 2026</p>
        <h1 id="hero-title">Hola, soy <span>Herson.</span></h1>
        <p class="hero-description">Estudiante de Ingeniería en Sistemas Inteligentes en la UASLP. Apasionado por el arte y la tecnología.</p>
        <p class="hero-note">Me gusta convertir ideas en proyectos y aprender algo nuevo en cada reto.</p>
        <div class="hero-actions">
            <a class="button button--dark" href="{{ route('technologies') }}">Conoce mis proyectos <span aria-hidden="true">↗</span></a>
            <a class="text-link" href="{{ route('contact') }}">Hablemos <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-index"><span>01</span><span class="hero-index-rule"></span><span>04 páginas</span></div>
    </div>
    <a class="scroll-cue" href="{{ route('experience') }}" aria-label="Conoce mi experiencia"><span></span> Explorar</a>
</section>
