@extends('layouts.app')

@section('title', 'About — My Blog')

@section('content')
<article>
    <div class="article-header">
        <!-- Profile Picture at the top -->
        <div class="about-profile-pic">
            <img src="{{ asset('images/image.png') }}" alt="Zidan's Profile" class="full-profile-pic">
        </div>

        <span class="article-tag">About</span>
        <h1>About This Blog</h1>
        <p class="article-meta">March 2025</p>
    </div>

    <div class="article-body">
        <p>
            Hi! I'm a <strong>Semester 6</strong> Informatics student who built this blog as part of
            a Laravel assignment. The goal was simple: a working blog with a proper layout system,
            a sliding sidebar, and articles written as code files — no database needed.
        </p>

        <h2>Project stack</h2>
        <ul>
            <li><strong>Framework:</strong> Laravel (PHP)</li>
            <li><strong>Templating:</strong> Blade (built into Laravel)</li>
            <li><strong>Styling:</strong> Plain CSS — no Tailwind, no Bootstrap</li>
            <li><strong>JavaScript:</strong> Plain JS for the sidebar toggle</li>
            <li><strong>Fonts:</strong> Lora (display) + DM Sans (body) via Google Fonts</li>
            <li><strong>Database:</strong> None 🙂</li>
        </ul>

        <h2>How articles are added</h2>
        <p>
            Every article on this blog is just a <code>.blade.php</code> file.
            There's no admin panel, no CMS, no uploading. To publish something new:
        </p>
        <ol>
            <li>Create <code>resources/views/articles/my-new-post.blade.php</code></li>
            <li>Add <code>@@extends('layouts.app')</code> at the top</li>
            <li>Write the content inside <code>@@section('content') ... @@endsection</code></li>
            <li>Add <code>Route::view('/my-new-post', 'articles.my-new-post');</code> to <code>routes/web.php</code></li>
        </ol>
        <p>Done. Push to Git, and it's live.</p>

        <h2>The layout system</h2>
        <p>
            The master layout lives at <code>resources/views/layouts/app.blade.php</code>.
            It contains the header, sidebar, footer, and a <code>@@yield('content')</code> slot.
            Every article just fills that slot — the surrounding chrome is written once and shared across all pages.
        </p>

        <blockquote>
            DRY — Don't Repeat Yourself. Blade layouts are Laravel's answer to that.
        </blockquote>

            <h2>Contact</h2>
        <p>
            If you’d like to connect, collaborate, or just say hi, feel free to reach out:
        </p>

        <ul class="contact-list">
            <li>📧 Email: <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ahmadzidanaulia45@gmail.com" target="_blank">ahmadzidanaulia45@gmail.com</a></li>
            <li>📱 Instagram: <a href="https://www.instagram.com/bbdan101/" target="_blank">@bbdan101</a></li>
            <li>📌 Pinterest: <a href="https://id.pinterest.com/wasgoodbruv/" target="_blank">@wasgoodbruv</a></li>
            <li>💻 GitHub: <a href="https://github.com/bbdan101" target="_blank">@bbdan101</a></li>
        </ul>

        <p>
            I'm always open to learning new things, working on projects, and connecting with people in tech 🚀
        </p>
    </div>
</article>
@endsection