<div class="pj-links">
    @if(!empty($p['live_url']) && !empty($p['featured']))
        <a href="{{ $p['live_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary pj-live" data-track-project="{{ $p['slug'] }}" data-track-type="demo"><i aria-hidden="true"></i>Visit live site</a>
    @endif
    <button type="button" class="pj-link" data-pp-open="{{ $p['slug'] }}">Case study</button>
    @if(!empty($p['live_url']) && empty($p['featured']))
        <a href="{{ $p['live_url'] }}" target="_blank" rel="noopener noreferrer" class="pj-link" data-track-project="{{ $p['slug'] }}" data-track-type="demo">Live site</a>
    @endif
    @if(!empty($p['repo_url']))
        <a href="{{ $p['repo_url'] }}" target="_blank" rel="noopener noreferrer" class="pj-link" data-track-project="{{ $p['slug'] }}" data-track-type="github">Source code</a>
    @endif
    @auth
        @if(!empty($p['db_id']))
            <a class="admin-edit-trigger" href="{{ route('admin.projects.edit', $p['db_id']) }}" title="Edit text, screenshots and features">✎ Edit project</a>
        @endif
    @endauth
</div>
