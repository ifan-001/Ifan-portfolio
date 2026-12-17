@php
    $projects = collect($portfolio['projects'])->values();
    $catLabels = ['professional' => 'Professional', 'web' => 'Web', 'mobile' => 'Mobile', 'desktop' => 'Desktop', 'ai' => 'AI & Vision'];
    $counts = $projects->groupBy('category')->map->count();
    // Real order of events in each featured product, drawn as a live pipeline.
    $flows = [
        'doctor-qr' => ['Scan QR', 'Pick a slot', 'Pay', 'Video consult', 'Prescription'],
        'newsifly' => ['Write', 'AI assist', 'Edit', 'Publish', 'App alert'],
        'quizifly' => ['Join battle', 'Connect live', 'Answer', 'Score', 'Win coins'],
    ];
    // Featured work first, then the index, keeping the admin's order inside each group.
    $projects = $projects->sortByDesc(fn ($p) => (int) ($p['featured'] ?? false))->values();
    $featuredNo = 0;
    // Product screens for the moving strip: web and app shots of the featured work, mixed so neighbours differ.
    $reel = $projects->filter(fn ($p) => !empty($p['featured']))
        ->map(fn ($p) => collect($p['showcase']['gallery'] ?? [])->slice(1, 3)->map(fn ($g) => $g + ['phone' => false])
            ->zip(collect($p['showcase']['mobile_gallery'] ?? [])->slice(1, 3)->map(fn ($g) => $g + ['phone' => true]))
            ->flatten(1)->filter()->map(fn ($g) => $g + ['slug' => $p['slug'], 'name' => $p['showcase']['name'] ?? $p['title']])->values())
        ->values();
    $reel = collect(range(0, 5))->flatMap(fn ($i) => $reel->map(fn ($set) => $set[$i] ?? null))->filter()->values();
    $reelShown = false;
@endphp
<section class="section pp-projects" id="projects">
    <div class="container">
        <div class="pp-section-head reveal">
            <div class="pp-head-row">
                <h2 class="pp-title">{{ $portfolio['texts']['projects_title'] ?? "Projects I've engineered" }}</h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAddProjectModal()" title="Create and showcase a new software project">+ Add New Project</button>
                @endauth
            </div>
            <p class="pp-lead">{{ $portfolio['texts']['projects_lead'] ?? '' }}</p>
        </div>

        <div class="pj-tabs" role="tablist" aria-label="Project categories">
            <button class="pp-filter active" data-pp-filter="all" role="tab" aria-selected="true">All <span>{{ $projects->count() }}</span></button>
            @foreach($catLabels as $key => $label)
                @if(($counts[$key] ?? 0) > 0)
                    <button class="pp-filter" data-pp-filter="{{ $key }}" role="tab" aria-selected="false">{{ $label }} <span>{{ $counts[$key] }}</span></button>
                @endif
            @endforeach
        </div>

        <div class="pj-list">
            @foreach($projects as $i => $p)
                @php
                    $s = $p['showcase'] ?? [];
                    $accent = $s['accent'] ?? '#3B82F6';
                    $name = $s['name'] ?? $p['title'];
                    $isFeatured = (bool) ($p['featured'] ?? false);
                    $screens = array_column(array_slice($s['gallery'] ?? [], 0, 3), 'src');
                    if (!$screens && !empty($p['thumbnail'])) $screens = [$p['thumbnail']];
                    $phones = array_column(array_slice($s['mobile_gallery'] ?? [], 0, 3), 'src');
                    $isAcademic = (bool) preg_match('/academic|capstone/i', $s['status'] ?? '');
                    $line = !empty($s['tagline']) && !$isAcademic ? $s['tagline'] : \Illuminate\Support\Str::words($p['summary'] ?? '', 20);
                    $tech = array_slice($s['tech'] ?? ($p['tech_stack'] ?? []), 0, $isFeatured ? 7 : 4);
                    $flipped = $isFeatured && ($featuredNo++ % 2 === 1);
                @endphp
                @if(!$isFeatured && !$reelShown && $reel->count() >= 6)
                    @php $reelShown = true; @endphp
                    <div class="pj-reel" data-live data-pj-reel>
                        <div class="pj-reel-track">
                            @foreach([0, 1] as $copy)
                                <div class="pj-reel-set" @if($copy) aria-hidden="true" @endif>
                                    @foreach($reel as $g)
                                        <button type="button" class="pj-shot {{ $g['phone'] ? 'is-phone' : '' }}" data-pp-open="{{ $g['slug'] }}" @if($copy) tabindex="-1" @endif aria-label="{{ $g['name'] }}: {{ $g['caption'] ?? 'screenshot' }}"><img src="{{ asset(ltrim($g['src'], '/')) }}" alt="" loading="lazy" decoding="async"></button>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <article class="pj {{ $isFeatured ? 'pj-feature' : 'pj-row' }} {{ $flipped ? 'is-flipped' : '' }}" data-live data-pp-cat="{{ $p['category'] }}" id="project-{{ $p['slug'] }}" style="--pp-accent: {{ $accent }}">
                    <button type="button" class="{{ $isFeatured ? 'pj-stage' : 'pj-thumb' }}" data-pp-open="{{ $p['slug'] }}" aria-label="Open {{ $name }} case study">
                        @if($isFeatured && $screens)
                            <span class="pj-screen"><span data-cycle>@foreach($screens as $k => $src)<img class="{{ $k === 0 ? 'is-on' : '' }}" src="{{ asset(ltrim($src, '/')) }}" alt="" loading="lazy" decoding="async">@endforeach</span></span>
                            @if($phones)
                                <span class="pj-phone"><span data-cycle>@foreach($phones as $k => $src)<img class="{{ $k === 0 ? 'is-on' : '' }}" src="{{ asset(ltrim($src, '/')) }}" alt="" loading="lazy" decoding="async">@endforeach</span></span>
                            @endif
                        @elseif($screens)
                            <img src="{{ asset(ltrim($screens[0], '/')) }}" alt="" loading="lazy" decoding="async">
                        @else
                            @include('partials.project-scene', ['scene' => $p['slug']])
                        @endif
                    </button>

                    <div class="pj-text">
                        @if($isFeatured && !empty($s['status']))<span class="pj-status {{ !empty($p['live_url']) ? 'is-online' : '' }}">{{ str_replace(' · ', ', ', $s['status']) }}</span>@endif
                        <h3 class="pj-name">{{ $name }}</h3>
                        @if(!empty($s['type']))<span class="pj-kind">{{ str_replace(' · ', ', ', $s['type']) }}</span>@endif
                        <p class="pj-line">{{ $line }}</p>
                        @if($isFeatured && !empty($s['features']))
                            <ul class="pj-points">
                                @foreach(array_slice($s['features'], 0, 4) as $f)<li>{{ $f['title'] }}</li>@endforeach
                            </ul>
                        @endif
                        @if($tech)<p class="pj-tech">{{ implode(', ', $tech) }}</p>@endif
                        @if($isFeatured)
                            @include('partials.project-links')
                        @endif
                    </div>
                    @if(!$isFeatured)
                        @include('partials.project-links')
                    @elseif(isset($flows[$p['slug']]) || !empty($s['stats']))
                        <div class="pj-foot">
                            @if(isset($flows[$p['slug']]))
                                <ol class="pj-flow" aria-label="How {{ $name }} works">
                                    @foreach($flows[$p['slug']] as $n => $step)
                                        <li style="--n: {{ $n }}">@if(!$loop->last)<i aria-hidden="true"></i>@endif {{ $step }}</li>
                                    @endforeach
                                </ol>
                            @endif
                            @if(!empty($s['stats']))
                                <dl class="pj-figures">
                                    @foreach(array_slice($s['stats'], 0, 3) as $st)
                                        <div><dt>{{ $st['label'] }}</dt><dd>{{ $st['value'] }}</dd></div>
                                    @endforeach
                                </dl>
                            @endif
                        </div>
                    @endif
                </article>

                {{-- Case study content, opened in the modal --}}
                <template id="pp-case-{{ $p['slug'] }}">
                    <div class="pc" style="--pp-accent: {{ $accent }}">
                        <header class="pc-head">
                            <div>
                                <span class="pc-type">{{ $s['type'] ?? '' }}@if(!empty($s['status'])) &middot; {{ $s['status'] }}@endif</span>
                                <h3 class="pc-title">{{ $name }}</h3>
                                @if(!empty($s['tagline']))<p class="pc-tagline">{{ $s['tagline'] }}</p>@endif
                            </div>
                            <div class="pc-links">
                                @if(!empty($p['live_url']))<a class="pp-btn pp-btn-primary" href="{{ $p['live_url'] }}" target="_blank" rel="noopener noreferrer">Visit live site</a>@endif
                                @if(!empty($p['repo_url']))<a class="pp-btn" href="{{ $p['repo_url'] }}" target="_blank" rel="noopener noreferrer">Source code</a>@endif
                            </div>
                        </header>

                        @if(!empty($s['gallery']))
                            <div class="pc-gallery" data-pc-gallery>
                                <figure class="pc-stage">
                                    <span class="pp-browser" aria-hidden="true"><i></i><i></i><i></i></span>
                                    <img src="{{ asset(ltrim($s['gallery'][0]['src'], '/')) }}" alt="{{ $s['gallery'][0]['caption'] }}" data-pc-main>
                                    <figcaption data-pc-caption>{{ $s['gallery'][0]['caption'] }}</figcaption>
                                    <button type="button" class="pc-nav prev" data-pc-step="-1" aria-label="Previous screenshot">&#8249;</button>
                                    <button type="button" class="pc-nav next" data-pc-step="1" aria-label="Next screenshot">&#8250;</button>
                                </figure>
                                <div class="pc-thumbs">
                                    @foreach($s['gallery'] as $gi => $g)
                                        <button type="button" class="{{ $gi === 0 ? 'active' : '' }}" data-pc-thumb="{{ $gi }}" data-src="{{ asset(ltrim($g['src'], '/')) }}" data-caption="{{ $g['caption'] }}" aria-label="{{ $g['caption'] }}">
                                            <img src="{{ asset(ltrim($g['src'], '/')) }}" alt="" loading="lazy">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="pc-cols">
                            <div>
                                @if(!empty($p['summary']))
                                    <h4>Overview</h4>
                                    <p>{{ $p['summary'] }}</p>
                                @endif
                                @if(!empty($s['problem']))
                                    <h4>The problem it solves</h4>
                                    <p>{{ $s['problem'] }}</p>
                                @endif
                                @if(!empty($s['role']))
                                    <h4>My role</h4>
                                    <p>{{ $s['role'] }}</p>
                                @endif
                            </div>
                            <aside>
                                @if(!empty($s['stats']))
                                    <div class="pc-stats">
                                        @foreach($s['stats'] as $st)
                                            <div><strong>{{ $st['value'] }}</strong><span>{{ $st['label'] }}</span></div>
                                        @endforeach
                                    </div>
                                @endif
                                <h4>Tech stack</h4>
                                <div class="pp-tags">@foreach($s['tech'] ?? [] as $t)<span>{{ $t }}</span>@endforeach</div>
                            </aside>
                        </div>

                        @if(!empty($s['features']))
                            <h4>Key features</h4>
                            <div class="pc-features">
                                @foreach($s['features'] as $fi => $f)
                                    <div class="pc-feature">
                                        <span class="pc-feature-num">{{ str_pad($fi + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div><strong>{{ $f['title'] }}</strong>@if($f['desc'])<p>{{ $f['desc'] }}</p>@endif</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($s['mobile_gallery']))
                            <h4>On mobile</h4>
                            <div class="pc-phones">
                                @foreach($s['mobile_gallery'] as $m)
                                    <figure class="pc-phone">
                                        <div class="pc-phone-frame"><img src="{{ asset(ltrim($m['src'], '/')) }}" alt="{{ $m['caption'] }}" loading="lazy"></div>
                                        <figcaption>{{ $m['caption'] }}</figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($s['contribution']))
                            <h4>What I contributed</h4>
                            <ul class="pc-list">@foreach($s['contribution'] as $c)<li>{{ $c }}</li>@endforeach</ul>
                        @endif

                        <div class="pc-ask">
                            <span>Have a question about {{ $name }}?</span>
                            <button type="button" class="pp-btn pp-btn-primary" data-pw-ask="Tell me about {{ $name }}">Ask the AI assistant</button>
                        </div>
                    </div>
                </template>
            @endforeach
        </div>
    </div>

    <div class="pc-modal" id="pc-modal" aria-hidden="true">
        <div class="pc-backdrop" data-pc-close></div>
        <div class="pc-dialog" role="dialog" aria-modal="true" aria-label="Project case study">
            <button type="button" class="pc-close ui-close" data-pc-close aria-label="Close case study"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            <div class="pc-content" id="pc-content"></div>
        </div>
    </div>
</section>
