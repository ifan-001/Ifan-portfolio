@php
    $t = $portfolio['texts'] ?? [];
    $schools = collect($portfolio['education'])->sortByDesc(fn ($e) => (int) ($e['is_primary'] ?? false))->values();
    $editArgs = fn ($e) => implode(', ', [
        (int) ($e['id'] ?? 0),
        \Illuminate\Support\Js::from($e['institution'] ?? ''),
        \Illuminate\Support\Js::from($e['degree'] ?? ''),
        \Illuminate\Support\Js::from($e['expected_graduation'] ?? $e['passing_year'] ?? ''),
        \Illuminate\Support\Js::from($e['status'] ?? ''),
        \Illuminate\Support\Js::from(trim(\Illuminate\Support\Str::before((string) ($e['cgpa'] ?? ''), '/'))),
        \Illuminate\Support\Js::from(trim(\Illuminate\Support\Str::after((string) ($e['cgpa'] ?? '/4.00'), '/')) ?: '4.00'),
        \Illuminate\Support\Js::from(implode(', ', $e['coursework'] ?? [])),
    ]);
@endphp
<section class="section section-alt sx" id="education">
    <div class="container sx-grid">
        <div class="pp-section-head reveal">
            <div class="pp-head-row">
                <h2 class="pp-title">{{ $t['education_title'] ?? 'Education' }}</h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAddEducationModal()" title="Add education qualification">+ Add education</button>
                @endauth
            </div>
            <p class="pp-lead">{{ $t['education_lead'] ?? '' }}</p>
        </div>

        <div class="sx-body">
            <div class="sx-panel sx-rows reveal">
                @foreach($schools as $edu)
                    @php $primary = (bool) ($edu['is_primary'] ?? false); $grade = $edu['cgpa'] ?? $edu['gpa'] ?? null; @endphp
                    <article class="sx-row">
                        <div class="sx-when">{{ $primary ? ($edu['expected_graduation'] ?? '') : ($edu['passing_year'] ?? $edu['period'] ?? '') }}</div>
                        <div class="sx-what">
                            <h3>{{ $edu['degree'] }}</h3>
                            <p>{{ $edu['institution'] }}</p>
                            <ul class="sx-meta">
                                @if($grade)<li><b>{{ $primary ? 'CGPA' : 'GPA' }}</b> {{ $grade }}</li>@endif
                                <li>{{ $primary ? ($edu['status'] ?? '') : ($edu['group'] ?? $edu['field'] ?? 'Science') }}</li>
                            </ul>
                            @if(!empty($edu['coursework']))
                                <p class="sx-course"><b>Key coursework</b> {{ implode(', ', $edu['coursework']) }}</p>
                            @endif
                        </div>
                        @auth
                            @if(!empty($edu['id']))
                                <button type="button" class="admin-btn-mini" onclick="openEditEducationModal({{ $editArgs($edu) }})">✎ Edit</button>
                            @endif
                        @endauth
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
