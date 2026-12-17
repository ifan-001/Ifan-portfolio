@if(!empty($portfolio['blog_posts']) && count($portfolio['blog_posts']) > 0)
<section class="section section-alt sx" id="blog">
    <div class="container sx-grid">
        <div class="pp-section-head reveal">
            <div class="pp-head-row">
                <h2 class="pp-title">Engineering notes</h2>
                @auth
                    <button type="button" class="admin-edit-trigger" onclick="openAddBlogModal()" title="Write a new post">+ New article</button>
                @endauth
            </div>
            <a href="{{ route('blog.index') }}" class="pp-btn">All articles</a>
        </div>

        <div class="sx-body">
            <div class="sx-panel sx-rows reveal">
                @foreach($portfolio['blog_posts'] as $post)
                    <article class="sx-row">
                        <div class="sx-when">{{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}<small>{{ $post->read_time }} min read</small></div>
                        <div class="sx-what">
                            <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                            <p>{{ $post->excerpt }}</p>
                            @if(!empty($post->tags))
                                <ul class="sx-meta">@foreach(array_slice($post->tags, 0, 3) as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                            @endif
                        </div>
                        @auth
                            <button type="button" class="admin-btn-mini" onclick="openEditBlogModal({{ $post->id }}, @js($post->title), @js($post->slug), @js(implode(', ', $post->tags ?? [])), @js($post->status), @js($post->excerpt ?? ''), @js($post->content))">✎</button>
                        @endauth
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
