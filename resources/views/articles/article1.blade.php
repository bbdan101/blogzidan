@extends('layouts.app')

@section('title', 'Kegiatan Ramadan — My Blog')

@section('content')
<article>
    <div class="article-header">
        <!-- Optional header image for the article -->
        <div class="article-gallery">
            <img src="{{ asset('images/article1/Satu.jpeg') }}" alt="Ngabuburit 1">
            <img src="{{ asset('images/article1/tiga.jpeg') }}" alt="Ngabuburit 2">
            <img src="{{ asset('images/article1/lima.jpeg') }}" alt="Ngabuburit 3">
            <img src="{{ asset('images/article1/empat.jpeg') }}" alt="Ngabuburit 4">
            <img src="{{ asset('images/article1/dua.jpeg') }}" alt="Ngabuburit 5">
        </div>

        <span class="article-tag">Ramadan</span>
        <h1>Kegiatan Ramadan: Ngabuburit dan Bukber</h1>
        <p class="article-meta">March 2025</p>
    </div>

    <div class="article-body">
        <p>
            Ramadan kali ini terasa hangat dan penuh kebersamaan. Pada suatu sore, kami berkumpul untuk buka bersama di sebuah café bernama <strong>Lieto</strong>. Suasana yang nyaman, aroma kopi, dan tawa teman-teman membuat momen menunggu berbuka terasa menyenangkan. Setiap percakapan dan senyuman seakan menambah semangat bulan suci ini.
        </p>

        <p>
            Seminggu kemudian, saya memutuskan untuk melanjutkan kegiatan ngabuburit secara pribadi dengan berjalan ke sebuah telaga di Payakumbuh. Udara sore yang sejuk menyambut langkah kaki saya, sementara pemandangan alam sekitar menenangkan mata dan pikiran. Di tepi telaga, terlihat peternakan bebek dan angsa yang menambah kesan alami, seolah membawa saya sejenak jauh dari hiruk-pikuk kota. Angin lembut yang berhembus dan suara hewan-hewan sekitar membuat sore itu terasa damai dan istimewa.
        </p>

        <p>
            Pengalaman ini membuat saya menyadari bahwa Ramadan bukan hanya soal menahan lapar dan dahaga, tetapi juga tentang menikmati momen, menghargai kebersamaan, dan menemukan ketenangan dalam kesederhanaan. Baik kebersamaan saat buka bersama maupun kesendirian saat ngabuburit di telaga, setiap momen memberi warna dan makna tersendiri dalam perjalanan spiritual di bulan suci ini.
        </p>

        {{-- Back to Home Button --}}
        <div class="back-button" style="margin-top:2rem;">
            <a href="{{ url('/') }}" class="btn">← Back to Home</a>
        </div>
    </div>
</article>


@endsection