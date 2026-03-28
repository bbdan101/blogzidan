@extends('layouts.app')

@section('title', 'Hello World — My Blog')

@section('content')
<article>
    <div class="article-header">
        <span class="article-tag">Introduction</span>
        <h1>Welcome to My Blog</h1>
        <p class="article-meta">28 March 2026 · 21.26 WIB</p>
    </div>

    <div class="article-body">
        <p>
            Welcome! This is my blog, built with <strong>Laravel</strong> and plain Blade templates.
            No database — just clean PHP files and a layout system that keeps things tidy.
        </p>

        <blockquote>
            "The best way to start is to just start." — every developer, ever.
        </blockquote>

        <h2>Why I built this</h2>
        <p>
            I created this blog as part of a Laravel assignment for my semester 6 course. The goal was to build a functional blog with a proper layout, a sliding sidebar, and structured articles — all without using a database. It was a way to apply what I’ve learned in class and practice building a real project from scratch.
        </p>

        <h2>How it works</h2>
        <p>
            Every page on this blog is a <code>.blade.php</code> file inside the
            <code>resources/views/articles/</code> folder. To add a new post, I just:
        </p>
        <ol>
            <li>Create a new <code>.blade.php</code> file in the articles folder</li>
            <li>Write <code>@@extends('layouts.app')</code> at the top</li>
            <li>Add one line to <code>routes/web.php</code></li>
        </ol>

        <h2>What's coming next</h2>
        <p>
            I plan to write about Laravel tips I pick up during my assignment,
            and maybe some notes about stuff from my lectures. Stay tuned!
        </p>
    </div>
</article>

{{-- Featured / First Article Teaser --}}
<section class="featured-article">
    <h2>First Blog Post</h2>
    <article>
        <div class="article-header">
            <span class="article-tag">Ramadan</span>
            <h3><a href="{{ route('ramadan.article1') }}">Kegiatan Ramadan</a></h3>
            <p class="article-meta">March 2026 21.31 WIB</p>
                    <div class="article-body">
            <a href="{{ route('ramadan.article1') }}" class="read-more">Read More →</a>
        </div>
    </article>
</section>

@endsection