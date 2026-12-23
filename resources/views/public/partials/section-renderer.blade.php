@php
    $isAr = app()->getLocale() === 'ar';
    $data = $isAr ? ($section->content_ar ?: $section->content_en ?: []) : ($section->content_en ?: $section->content_ar ?: []);
    $title = $section->translated('title');
    $type = $section->type;
@endphp

@switch($type)
    @case('hero')
        <section class="pub-section pub-blueprint text-white">
            <div class="container py-3" data-reveal>
                @if(!empty($data['eyebrow']))
                    <div class="pub-hero-eyebrow">{{ $data['eyebrow'] }}</div>
                @endif
                <h2 class="pub-hero-title mb-3">{{ $data['heading'] ?? $title }}</h2>
                @if(!empty($data['subtitle']))
                    <p class="pub-hero-lead">{{ $data['subtitle'] }}</p>
                @endif
                @if(!empty($data['cta_label']))
                    <a href="{{ $data['cta_url'] ?? '#' }}" class="pub-btn-gold">{{ $data['cta_label'] }} &rarr;</a>
                @endif
            </div>
        </section>
        @break

    @case('rich_text')
        <section class="pub-section">
            <div class="container" style="max-width: 900px;" data-reveal>
                @if($title)<h2 class="pub-section-title mb-3">{{ $title }}</h2>@endif
                <div class="pub-prose">{!! $data['body'] ?? $data['html'] ?? '' !!}</div>
            </div>
        </section>
        @break

    @case('statistics')
        <section class="pub-stats-band">
            <div class="container">
                <div class="row g-0">
                    @foreach(($data['items'] ?? []) as $st)
                        <div class="col-6 col-lg-3 pub-stat-cell" data-reveal>
                            <div class="pub-stat-val" data-count-up="{{ $st['value'] ?? '0' }}">{{ $st['value'] ?? '0' }}</div>
                            <div class="pub-stat-label">{{ $st['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @case('cards')
    @case('partners')
    @case('staff')
        <section class="pub-section">
            <div class="container" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                <div class="row g-4">
                    @foreach(($data['items'] ?? []) as $card)
                        <div class="col-md-6 col-lg-4">
                            <div class="pub-card p-4 h-100" data-tilt-card data-tilt-max="4">
                                <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $card['title'] ?? $card['name'] ?? '' }}</h3>
                                @if(!empty($card['role']))<div class="small fw-semibold mb-2" style="color: var(--pub-accent);">{{ $card['role'] }}</div>@endif
                                <p class="small text-muted mb-0">{{ $card['description'] ?? $card['body'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @case('cta')
        <section class="pub-section">
            <div class="container" data-reveal>
                <div class="pub-hero-3d-canvas text-white p-4 p-md-5 d-flex flex-wrap align-items-center justify-content-between gap-4">
                    <div>
                        <h2 class="h3 fw-bold mb-2">{{ $data['heading'] ?? $title }}</h2>
                        @if(!empty($data['body']))<p class="small mb-0" style="color:#CBD5E1;">{{ $data['body'] }}</p>@endif
                    </div>
                    <a href="{{ $data['button_url'] ?? $faculty->publicUrl().'#apply' }}" class="pub-btn-gold">
                        {{ $data['button_label'] ?? ($isAr ? 'اعرف المزيد' : 'Learn More') }} &rarr;
                    </a>
                </div>
            </div>
        </section>
        @break

    @case('accordion')
        <section class="pub-section bg-white border-top">
            <div class="container" style="max-width: 900px;" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                <div class="accordion pub-accordion" id="secAcc_{{ $section->id }}">
                    @foreach(($data['items'] ?? []) as $i => $item)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#secAccItem_{{ $section->id }}_{{ $i }}">
                                    {{ $item['question'] ?? $item['title'] ?? '' }}
                                </button>
                            </h3>
                            <div id="secAccItem_{{ $section->id }}_{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#secAcc_{{ $section->id }}">
                                <div class="accordion-body small text-muted">{{ $item['answer'] ?? $item['body'] ?? '' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @case('image')
    @case('gallery')
        <section class="pub-section">
            <div class="container" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                @if(!empty($data['url']))
                    <figure class="mb-0">
                        <img src="{{ $data['url'] }}" alt="{{ $data['alt'] ?? $title }}" class="img-fluid rounded-4 border">
                        @if(!empty($data['caption']))<figcaption class="small text-muted mt-2">{{ $data['caption'] }}</figcaption>@endif
                    </figure>
                @elseif(!empty($data['images']) && is_array($data['images']))
                    <div class="row g-3">
                        @foreach($data['images'] as $img)
                            <div class="col-md-4"><img src="{{ $img['url'] ?? $img }}" alt="{{ $img['alt'] ?? '' }}" class="img-fluid rounded-3 border w-100"></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @break

    @case('video')
        <section class="pub-section">
            <div class="container" style="max-width: 920px;" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                @if(!empty($data['embed_url']))
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden border">
                        <iframe src="{{ $data['embed_url'] }}" title="{{ $title }}" allowfullscreen loading="lazy"></iframe>
                    </div>
                @endif
            </div>
        </section>
        @break

    @case('programs')
        <section class="pub-section">
            <div class="container" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                <div class="row g-4">
                    @foreach(($programs ?? collect()) as $prog)
                        <div class="col-md-6 col-lg-4">
                            <a href="{{ $faculty->publicUrl('programs/'.$prog->slug_en) }}" class="pub-program-card text-decoration-none">
                                <div>
                                    <span class="pub-code-pill-light mb-2 d-inline-block">{{ $prog->code }}</span>
                                    <h3 class="h5 fw-bold mb-2" style="color: var(--pub-navy);">{{ $prog->translated('name') }}</h3>
                                    <p class="small text-muted mb-0">{{ $prog->translated('summary') }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @case('news')
        <section class="pub-section">
            <div class="container" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                <div class="row g-4">
                    @foreach(($news ?? collect())->take(3) as $item)
                        <div class="col-md-4">
                            <a href="{{ $faculty->publicUrl('news/'.$item->slug_en) }}" class="pub-card p-4 d-block text-decoration-none h-100">
                                <div class="small text-muted mb-2">{{ $item->published_at?->format('d M Y') }}</div>
                                <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $item->translated('title') }}</h3>
                                <p class="small text-muted mb-0">{{ $item->translated('excerpt') }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @case('events')
        <section class="pub-section">
            <div class="container" data-reveal>
                @if($title)<h2 class="pub-section-title mb-4">{{ $title }}</h2>@endif
                <div class="row g-4">
                    @foreach(($events ?? collect())->take(3) as $ev)
                        <div class="col-md-4">
                            <a href="{{ $faculty->publicUrl('events/'.$ev->slug_en) }}" class="pub-card p-4 d-block text-decoration-none h-100">
                                <div class="small fw-semibold mb-1" style="color: var(--pub-accent);">{{ $ev->starts_at?->format('d M Y') }}</div>
                                <h3 class="h6 fw-bold mb-2" style="color: var(--pub-navy);">{{ $ev->translated('title') }}</h3>
                                <p class="small text-muted mb-0">{{ $ev->translated('summary') }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    @default
        @if($title || !empty($data))
            <section class="pub-section">
                <div class="container" data-reveal>
                    @if($title)<h2 class="pub-section-title mb-3">{{ $title }}</h2>@endif
                    @if(!empty($data['body']))<div class="pub-prose">{!! $data['body'] !!}</div>@endif
                </div>
            </section>
        @endif
@endswitch
