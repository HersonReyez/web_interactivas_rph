<section class="section section--contact page-section" aria-labelledby="contact-title">
    <div class="section-shell">
        <div class="section-heading section-heading--light contact-heading">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> Encontremos una idea</p>
                <h1 id="contact-title">Contacto<span class="heading-period">.</span></h1>
            </div>
            <p class="section-intro">¿Tienes un proyecto, una pregunta o simplemente quieres saludar? Aquí me encuentras.</p>
        </div>

        <div class="contact-grid">
            @foreach ($contacts as $contact)
                <article class="contact-card">
                    <div class="contact-image image-frame">
                        <img src="{{ asset('images/' . $contact['image']) }}" alt="{{ $contact['alt'] }}" onerror="this.hidden = true">
                        <span class="image-fallback image-fallback--contact" aria-hidden="true">{{ $contact['fallback'] }}</span>
                    </div>
                    <p class="contact-label">{{ $contact['title'] }}</p>
                    <h2>{{ $contact['value'] }}</h2>
                    <a class="contact-link" href="{{ $contact['href'] }}" target="_blank" rel="noreferrer">
                        {{ $contact['label'] }} <span aria-hidden="true">↗</span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
