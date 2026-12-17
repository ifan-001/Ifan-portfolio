@php $t = $portfolio['texts'] ?? []; $b = $portfolio['brand']; @endphp
<section class="section sx" id="about">
    <div class="container sx-grid">
        <div class="pp-section-head reveal">
            <div class="pp-head-row">
                <h2 class="pp-title">{{ $t['about_title'] ?? 'About me' }}</h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAdminModal('aboutBioModal')" title="Edit, add, or delete bio paragraphs">✎ Edit bio</button>
                    <a class="admin-edit-trigger" href="{{ route('admin.site-content', ['tab' => 'about']) }}">✎ Edit cards</a>
                @endauth
            </div>
            <p class="pp-lead">{{ $t['about_lead'] ?? '' }}</p>
        </div>

        <div class="sx-body">
            <div class="sx-panel reveal">
                <div class="sx-prose">
                    @foreach($b['detailed_bio'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <dl class="sx-facts">
                    <div><dt>Based in</dt><dd>{{ $b['location'] }}</dd></div>
                    <div><dt>Role</dt><dd>{{ $b['title'] }}</dd></div>
                    @if(!empty($portfolio['experience'][0]['company']))<div><dt>Company</dt><dd>{{ $portfolio['experience'][0]['company'] }}</dd></div>@endif
                    @if(!empty($portfolio['education'][0]['institution']))<div><dt>Study</dt><dd>{{ \Illuminate\Support\Str::before($portfolio['education'][0]['institution'], ' (') }}</dd></div>@endif
                </dl>
            </div>
            <div class="sx-panel reveal">
                <h3 class="sx-subhead">What I focus on</h3>
                @include('partials.points', ['points' => $portfolio['focus_areas']])
            </div>
        </div>
    </div>
</section>
