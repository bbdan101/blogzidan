@extends('layouts.app')

@section('title', 'Laravel Tips — My Blog')

@section('content')
<article>
    <div class="article-header">
        <span class="article-tag">Laravel</span>
        <h1>Laravel Tips I Wish I Knew Earlier</h1>
        <p class="article-meta">March 2025 · 5 min read</p>
    </div>

    <div class="article-body">
        <p>
            After using Laravel for a semester, here are some things that genuinely made my life easier.
            Whether you're just starting out or in the middle of an assignment, these should help.
        </p>

        <h2>1. Use <code>Route::view()</code> for static pages</h2>
        <p>
            If a page doesn't need any logic — no variables, no database — you don't need a controller at all.
            Just point the route straight to the view:
        </p>

        <pre><code>@verbatim
// Instead of making a controller just for this...
Route::view('/about', 'articles.about');
Route::view('/', 'articles.hello-world');
@endverbatim</code></pre>

        <div class="tip-box">
            <strong>💡 Tip:</strong> This is exactly how this entire blog works. No controllers, no models,
            just routes pointing straight to Blade files.
        </div>

        <h2>2. The <code>@@yield</code> and <code>@@section</code> pair</h2>
        <p>
            This is the heart of Blade layouts. In your master layout, you put a placeholder:
        </p>

        <pre><code>@verbatim
{{-- layouts/app.blade.php --}}
@yield('content')
@endverbatim</code></pre>

        <p>Then in any page that extends it, you fill that placeholder:</p>

        <pre><code>@verbatim
{{-- articles/hello-world.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>My content goes here</h1>
@endsection
@endverbatim</code></pre>

        <h2>3. Pass the page title dynamically</h2>
        <p>
            You can give <code>@@yield</code> a default value, so if an article forgets to set it,
            the site still has a sensible title:
        </p>

        <pre><code>@verbatim
{{-- In layout --}}
<title>@yield('title', 'My Blog')</title>

{{-- In article --}}
@section('title', 'Laravel Tips — My Blog')
@endverbatim</code></pre>

        <h2>4. <code>{{ asset('css/app.css') }}</code> vs hardcoded paths</h2>
        <p>
            Always use <code>{{ asset('css/app.css') }}</code> instead of just <code>/css/app.css</code>.
            The <code>asset()</code> helper generates the correct URL no matter where your app is hosted —
            especially important when you deploy.
        </p>

        <h2>5. <code>{{ url('/') }}</code> for safe links</h2>
        <p>
            Same idea for internal links — use <code>{{ url('/about') }}</code> rather than
            hardcoding <code>/about</code>. This keeps things portable.
        </p>

        <blockquote>
            Laravel does a lot of the boring work for you — let it.
        </blockquote>
    </div>
</article>
@endsection