<section class="section section--ink page-section" aria-labelledby="tech-title">
    <div class="section-shell">
        <div class="section-heading section-heading--light">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> Lo que uso</p>
                <h1 id="tech-title">Tecnologías<span class="heading-period">.</span></h1>
            </div>
            <p class="section-intro">Herramientas que uso para resolver problemas, explorar ideas y construir proyectos.</p>
        </div>

        <div class="technology-grid">
            @foreach ($technologies as $index => $technology)
                <article class="tech-card tech-card--{{ $technology['tone'] }}">
                    <div class="tech-card-top"><span>0{{ $index + 1 }}</span><span class="card-arrow" aria-hidden="true">↗</span></div>
                    <div class="tech-art image-frame">
                        <img src="{{ asset('images/' . $technology['image']) }}" alt="{{ $technology['alt'] }}" onerror="this.hidden = true">
                        <span class="image-fallback image-fallback--tech" aria-hidden="true">{{ $technology['fallback'] }}</span>
                    </div>
                    <h2>{{ $technology['title'] }}</h2>
                    <p>{{ $technology['description'] }}</p>
                    <a class="card-link" href="{{ $technology['href'] }}" target="_blank" rel="noreferrer">
                        Ver proyecto <span aria-hidden="true">↗</span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
