@php $t = $portfolio['texts'] ?? []; @endphp
<section class="section sx" id="experience">
    <div class="container sx-grid">
        <div class="pp-section-head reveal">
            <div class="pp-head-row">
                <h2 class="pp-title">{{ $t['experience_title'] ?? 'Where I work' }}</h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAddExperienceModal()" title="Add professional work experience">+ Add experience</button>
                @endauth
            </div>
            <p class="pp-lead">{{ $t['experience_lead'] ?? '' }}</p>
        </div>

        <div class="sx-body">
            @foreach($portfolio['experience'] as $exp)
                <article class="sx-panel pe-company reveal">
                    <header class="pe-head">
                        <div class="pe-logo" aria-hidden="true">{{ \Illuminate\Support\Str::of($exp['company'])->substr(0, 2)->upper() }}</div>
                        <div class="pe-head-text">
                            <h3>{{ $exp['company'] }}</h3>
                            <span>{{ $exp['location'] }}@if(!empty($exp['website'])) <a href="{{ $exp['website'] }}" target="_blank" rel="noopener noreferrer">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($exp['website'], '/')) }}</a>@endif</span>
                        </div>
                        <span class="pe-period">{{ $exp['timeline_label'] }}</span>
                        @auth
                            @if(!empty($exp['id']))
                                <button type="button" class="admin-btn-mini" onclick="openEditExperienceModal({{ $exp['id'] }}, @js($exp['company']), @js($exp['location'] ?? ''), @js($exp['roles'][0]['designation'] ?? ''), @js($exp['timeline_label']), @js($exp['roles'][0]['type'] ?? 'Full-time'), @js($exp['roles'][0]['summary'] ?? ''), @js(implode("\n", $exp['highlights'] ?? [])), {{ ($exp['roles'][0]['current'] ?? false) ? 1 : 0 }})">✎ Edit</button>
                            @endif
                        @endauth
                    </header>

                    <div class="pe-track">
                        <div class="pe-rail" aria-hidden="true"></div>
                        @foreach($exp['roles'] as $role)
                            <div class="pe-role">
                                <div class="pe-role-top">
                                    <strong>{{ $role['designation'] }}</strong>
                                    @if($role['current'])<span class="pe-now"><i></i>Current</span>@endif
                                    @if(!empty($role['type']))<span class="pe-type">{{ $role['type'] }}</span>@endif
                                </div>
                                @if(!empty($role['summary']))<p>{{ $role['summary'] }}</p>@endif
                            </div>
                        @endforeach

                        @if(!empty($exp['highlights']))
                            @include('partials.points', ['points' => $exp['highlights']])
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
