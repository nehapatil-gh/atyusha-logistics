<section class="about-history section" id="about" aria-labelledby="about-history-title">
    <div class="container about-history__layout">
        <figure class="about-history__media" data-reveal>
            <span class="about-history__frame" aria-hidden="true"></span>
            <div class="about-history__image-wrap">
                <img
                    class="about-history__image about-history__image--branded"
                    src="{{ asset('images/atyusha-branded/atyusha-container-truck-highway.webp') }}"
                    srcset="{{ asset('images/atyusha-branded/atyusha-container-truck-highway-960.webp') }} 960w, {{ asset('images/atyusha-branded/atyusha-container-truck-highway.webp') }} 1280w"
                    sizes="(max-width: 991px) 92vw, 560px"
                    alt="ATYUSHA LOGISTICS LLP container truck carrying a branded blue container on a highway."
                    width="1280"
                    height="689"
                    loading="lazy"
                    decoding="async"
                    data-parallax="0.035"
                >
            </div>
        </figure>
        <div class="about-history__copy" data-reveal>
            <p class="eyebrow">@content('about.eyebrow')</p>
            <h2 class="section-heading" id="about-history-title">@content('about.title') <span class="heading-accent">@content('about.title_accent')</span></h2>
            <p class="about-history__lead">@content('about.lead')</p>
            <p>@content('about.body')</p>
            <dl class="about-history__facts">
                @foreach ([1, 2, 3] as $fact)
                    <div>
                        <dt><x-counter-figure :figure="\App\Models\SiteContent::text('about.fact_'.$fact.'_value')" /></dt>
                        <dd>@content('about.fact_'.$fact.'_label')</dd>
                    </div>
                @endforeach
            </dl>
            <a class="text-link" href="#services">@content('about.link') <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div class="container about-growth">
        <div class="company-growth__timeline" data-reveal>
        <p class="eyebrow">@content('about.growth_eyebrow')</p>
        <h3>@content('about.growth_title')</h3>
        <div class="company-growth__timeline-items">
            @foreach ([1, 2, 3] as $milestone)
                <article class="timeline-card">
                    <span class="timeline-card__year">@content('about.milestone_'.$milestone.'_label')</span>
                    <p>@content('about.milestone_'.$milestone.'_text')</p>
                </article>
            @endforeach
        </div>
    </div>
    </div>
</section>

