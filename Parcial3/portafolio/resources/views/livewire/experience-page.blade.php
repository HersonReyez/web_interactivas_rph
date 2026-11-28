<section class="section section--paper page-section" aria-labelledby="experience-title">
    <div class="section-shell experience-shell">
        <div class="section-heading">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> Aprender haciendo</p>
                <h1 id="experience-title">Experiencia<span class="heading-period">.</span></h1>
            </div>
            <p class="section-intro">Cursos, competencias y proyectos que forman parte de mi camino.</p>
        </div>

        <div class="experience-list">
            @foreach ($experience as $item)
                <article class="experience-item">
                    <div class="experience-year">{{ $item['year'] }}</div>
                    <div class="experience-copy">
                        <p class="experience-type">{{ $item['type'] }}</p>
                        <h2>{{ $item['title'] }}</h2>
                        <p class="experience-detail">{{ $item['detail'] }}</p>
                    </div>
                    <span class="experience-arrow" aria-hidden="true">↗</span>
                </article>
            @endforeach
        </div>
    </div>
</section>
