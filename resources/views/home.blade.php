@extends('layouts.app')

@section('content')

    {{-- Section Intro --}}
    <section id="intro" class="s-intro target-section">
        <div class="row intro-content wide">
            <div class="column">
                <div class="text-pretitle with-line">
                    Hello, I'm  
                </div>
                <h1 class="text-huge-title">
                    Galih Pratama<br>
                    Full Stack Web Engineer<br>
                    Laravel & Vue.js Developer
                </h1>

            </div>

            <ul class="intro-social">
                <li><a href="https://www.facebook.com/galih.pratama.71271">Facebook</a></li>      
                <li><a href="https://www.instagram.com/galihpratt?igsh=MnVxZGh2YmFoaHp1">Instagram</a></li>
                <li><a href="https://github.com/galihprattt/portfolio_galih_pratama">GitHub</a></li>
            </ul>
        </div>

        <a href="#about" class="intro-scrolldown smoothscroll">
            <svg width="24" height="24" viewBox="0 0 24 24">
                <path d="M11 21.883l-6.235-7.527-.765.644 7.521 9 7.479-9-.764-.645-6.236 7.529v-21.884h-1v21.883z"/>
            </svg>
        </a>
    </section>

    {{-- Include partials --}}
    @include('partials.about')
    @include('partials.portofolio')
    @include('partials.contact')

@endsection
