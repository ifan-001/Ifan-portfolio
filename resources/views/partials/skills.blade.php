@php
    // Display level (%) for each skill. An admin-set proficiency (anything other than the untouched default of 85)
    // always wins; otherwise this curated level is shown. Edit levels from Admin → Skills.
    $levels = [
        'php' => 90, 'laravel' => 88, 'javascript' => 75, 'blade templates' => 88, 'html5 & css3' => 85,
        'rest api development' => 85, 'web application workflows' => 82,
        'flutter' => 72, 'dart' => 70, 'react native' => 55, 'expo' => 50, 'expo router' => 45,
        'mysql' => 86, 'sqlite' => 78, 'mongodb' => 60,
        'python' => 65, 'c / c++' => 65, 'java' => 55, 'sql' => 84,
        'agora video calling rtc' => 75, 'sms gateway (sms_net_bd)' => 80, 'cloudinary api' => 60, 'qr code generation (endroid)' => 78,
        'git & github' => 86, 'vs code' => 90, 'xampp & apache' => 80, 'postman' => 80,
        'authentication & authorization' => 85, 'database-driven workflows' => 88, 'form validation & sanitization' => 84,
        'application testing & debugging' => 82, 'ui implementation' => 78,
    ];

    // Logo slug (simpleicons.org) + optional colour for logos that are too dark on the dark theme.
    $logos = [
        'php' => ['php'], 'laravel' => ['laravel'], 'blade templates' => ['laravel'], 'javascript' => ['javascript'],
        'html5 & css3' => ['html5'], 'flutter' => ['flutter'], 'dart' => ['dart'], 'react native' => ['react'],
        'expo' => ['expo', '9CA3AF'], 'expo router' => ['expo', '9CA3AF'], 'mysql' => ['mysql'], 'sqlite' => ['sqlite'],
        'mongodb' => ['mongodb'], 'python' => ['python'], 'c / c++' => ['cplusplus'], 'java' => ['openjdk', 'F89820'],
        'git & github' => ['github', '9CA3AF'], 'postman' => ['postman'], 'xampp & apache' => ['xampp'],
        'cloudinary api' => ['cloudinary'], 'agora video calling rtc' => ['agora'],
    ];
    // Short labels for the "Tech I Work With" strip.
    $short = ['html5 & css3' => 'HTML & CSS', 'git & github' => 'Git & GitHub', 'xampp & apache' => 'XAMPP', 'c / c++' => 'C / C++', 'agora video calling rtc' => 'Agora RTC', 'cloudinary api' => 'Cloudinary', 'blade templates' => 'Blade'];

    $accents = ['#38BDF8', '#A78BFA', '#34D399', '#FBBF24', '#F472B6', '#22D3EE', '#FB923C', '#818CF8'];

    $levelOf = function ($s) use ($levels) {
        $key = strtolower($s['name']);
        $p = (int) ($s['proficiency'] ?? 85);
        if ($p !== 85) return max(5, min(100, $p));
        return $levels[$key] ?? 85;
    };
    $iconOf = function ($name, $accent) use ($logos) {
        $key = strtolower($name);
        $mono = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', mb_substr($name, 0, 2)));
        $mono = e($mono ?: '•');
        if (isset($logos[$key])) {
            $url = 'https://cdn.simpleicons.org/' . $logos[$key][0] . (isset($logos[$key][1]) ? '/' . $logos[$key][1] : '');
            return '<img src="' . $url . '" alt="" loading="lazy" width="22" height="22" onerror="this.replaceWith(Object.assign(document.createElement(\'b\'),{textContent:\'' . $mono . '\'}))">';
        }
        return '<b>' . $mono . '</b>';
    };

    // Technologies for the marquee: every skill that has a logo, de-duplicated by logo.
    $strip = [];
    foreach ($portfolio['skill_categories'] as $cat) {
        foreach ($cat['skills'] as $s) {
            $k = strtolower($s['name']);
            if (isset($logos[$k]) && !isset($strip[$logos[$k][0]])) {
                $strip[$logos[$k][0]] = ['name' => $short[$k] ?? $s['name'], 'icon' => $iconOf($s['name'], null)];
            }
        }
    }
@endphp
<section class="section ps-skills" id="skills">
    <div class="container">
        <div class="pp-section-head ps-head-center reveal">
            <span class="ps-kicker">What I Know</span>
            <div class="pp-head-row ps-head-row">
                <h2 class="ps-heading"><span class="ps-grad">My Expertise</span></h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAddSkillModal()" title="Add a new technical competency">+ Add New Skill</button>
                @endauth
            </div>
            <span class="ps-underline" aria-hidden="true"></span>
            <p class="ps-sub">Technologies and practices I use to design, build and ship real products.</p>
        </div>

        <div class="ps-grid">
            @foreach($portfolio['skill_categories'] as $ci => $cat)
                @php $accent = $accents[$ci % count($accents)]; @endphp
                <div class="ps-card reveal" style="--accent: {{ $accent }}; --reveal-delay: {{ ($ci % 2) * 80 }}ms">
                    <h3 class="ps-cat"><span class="ps-dot" aria-hidden="true"></span>{{ $cat['title'] }}</h3>
                    <ul class="ps-rows">
                        @foreach($cat['skills'] as $s)
                            @php $lvl = $levelOf($s); @endphp
                            <li class="ps-row" @if(!empty($s['context']) && $s['context'] !== $cat['title']) title="{{ $s['context'] }}" @endif>
                                <span class="ps-ico">{!! $iconOf($s['name'], $accent) !!}</span>
                                <span class="ps-name">{{ $s['name'] }}</span>
                                @auth
                                    @if(!empty($s['id']))
                                        <button type="button" class="admin-btn-mini" onclick="openEditSkillModal({{ $s['id'] }}, @js($s['name']), @js($cat['title']), {{ $s['proficiency'] ?? 85 }})" title="Edit or delete skill">✎</button>
                                    @endif
                                @endauth
                                <span class="ps-pct">{{ $lvl }}%</span>
                                <span class="ps-bar" role="progressbar" aria-valuenow="{{ $lvl }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $s['name'] }}"><span class="ps-fill" style="--lvl: {{ $lvl }}%"></span></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        @if(count($strip))
            <div class="ps-tech reveal">
                <p class="ps-tech-title">Tech I Work With</p>
                <div class="ps-marquee">
                    <div class="ps-track">
                        @foreach([0, 1] as $copy)
                            <ul class="ps-set" @if($copy) aria-hidden="true" @endif>
                                @foreach($strip as $t)
                                    <li class="ps-tile"><span class="ps-tile-ico">{!! $t['icon'] !!}</span><span class="ps-tile-name">{{ $t['name'] }}</span></li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
