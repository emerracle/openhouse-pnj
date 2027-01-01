@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden">

    <!-- === LAYER ORNAMEN ANIMASI (1.png - 6.png | UJUNG KE UJUNG) === -->
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden select-none" aria-hidden="true">

        <!-- AREA ATAS (Hero) -->
        <img src="{{ asset('images/1.png') }}" alt="" class="absolute top-[1%] left-[1%] w-16 sm:w-28 opacity-85 anim-drift-right">
        <img src="{{ asset('images/2.png') }}" alt="" class="absolute top-[2%] right-[1%] w-24 sm:w-36 opacity-80 anim-spin-slow">
        <img src="{{ asset('images/3.png') }}" alt="" class="absolute top-[6%] left-[20%] w-10 sm:w-14 opacity-70 anim-pulse-grow hidden sm:block">
        <img src="{{ asset('images/6.png') }}" alt="" class="absolute top-[8%] right-[22%] w-12 sm:w-16 opacity-65 anim-sway-wide hidden md:block">
        <img src="{{ asset('images/4.png') }}" alt="" class="absolute top-[10%] -left-3 w-20 sm:w-28 opacity-75 anim-float-gentle">
        <img src="{{ asset('images/5.png') }}" alt="" class="absolute top-[12%] -right-2 w-16 sm:w-24 opacity-80 anim-drift-left">

        <!-- AREA TENGAH ATAS (Tentang & Rundown) -->
        <img src="{{ asset('images/3.png') }}" alt="" class="absolute top-[17%] left-[2%] w-12 sm:w-20 opacity-80 anim-bounce-playful">
        <img src="{{ asset('images/4.png') }}" alt="" class="absolute top-[20%] right-[3%] w-20 sm:w-32 opacity-75 anim-drift-left">
        <img src="{{ asset('images/1.png') }}" alt="" class="absolute top-[23%] left-[46%] w-10 sm:w-14 opacity-55 anim-float-spin hidden md:block">
        <img src="{{ asset('images/5.png') }}" alt="" class="absolute top-[26%] -left-4 w-24 sm:w-40 opacity-70 anim-sway-wide">
        <img src="{{ asset('images/2.png') }}" alt="" class="absolute top-[30%] right-[1%] w-14 sm:w-24 opacity-80 anim-spin-slow">
        <img src="{{ asset('images/6.png') }}" alt="" class="absolute top-[33%] left-[8%] w-12 sm:w-16 opacity-75 anim-pulse-grow">

        <!-- AREA TENGAH (Jurusan & Jalur Masuk) -->
        <img src="{{ asset('images/4.png') }}" alt="" class="absolute top-[38%] right-[5%] w-12 sm:w-20 opacity-75 anim-drift-right">
        <img src="{{ asset('images/1.png') }}" alt="" class="absolute top-[42%] left-[1%] w-16 sm:w-28 opacity-80 anim-float-spin">
        <img src="{{ asset('images/5.png') }}" alt="" class="absolute top-[45%] right-[16%] w-10 sm:w-14 opacity-60 anim-bounce-playful hidden lg:block">
        <img src="{{ asset('images/3.png') }}" alt="" class="absolute top-[49%] left-[3%] w-20 sm:w-32 opacity-80 anim-drift-right">
        <img src="{{ asset('images/2.png') }}" alt="" class="absolute top-[54%] -right-4 w-28 sm:w-44 opacity-65 anim-spin-slow">
        <img src="{{ asset('images/6.png') }}" alt="" class="absolute top-[58%] left-[14%] w-12 sm:w-16 opacity-65 anim-sway-wide hidden sm:block">

        <!-- AREA TENGAH BAWAH (Lokasi & FAQ) -->
        <img src="{{ asset('images/6.png') }}" alt="" class="absolute top-[63%] left-[2%] w-16 sm:w-24 opacity-80 anim-pulse-grow">
        <img src="{{ asset('images/1.png') }}" alt="" class="absolute top-[67%] right-[2%] w-14 sm:w-20 opacity-80 anim-drift-left">
        <img src="{{ asset('images/4.png') }}" alt="" class="absolute top-[72%] right-[5%] w-20 sm:w-32 opacity-75 anim-float-gentle">
        <img src="{{ asset('images/3.png') }}" alt="" class="absolute top-[75%] left-[12%] w-10 sm:w-14 opacity-65 anim-sway-wide hidden md:block">
        <img src="{{ asset('images/5.png') }}" alt="" class="absolute top-[79%] left-[1%] w-16 sm:w-24 opacity-80 anim-float-spin">
        <img src="{{ asset('images/2.png') }}" alt="" class="absolute top-[82%] right-[1%] w-12 sm:w-20 opacity-75 anim-bounce-playful">

        <!-- AREA BAWAH (Daftar & Footer) -->
        <img src="{{ asset('images/1.png') }}" alt="" class="absolute top-[87%] right-[4%] w-24 sm:w-36 opacity-80 anim-drift-left">
        <img src="{{ asset('images/4.png') }}" alt="" class="absolute top-[90%] left-[2%] w-14 sm:w-20 opacity-80 anim-sway-wide">
        <img src="{{ asset('images/3.png') }}" alt="" class="absolute top-[94%] left-[9%] w-18 sm:w-28 opacity-85 anim-pulse-grow">
        <img src="{{ asset('images/6.png') }}" alt="" class="absolute bottom-[1%] right-[16%] w-12 sm:w-16 opacity-75 anim-drift-right hidden sm:block">

    </div>
    <!-- =================================================== -->

    <!-- KONTEN UTAMA (z-10 supaya selalu di atas ornamen) -->
    <div class="relative z-10">
        @include('sections.hero')
        @include('sections.tentang')
        @include('sections.rundown')
        @include('sections.jurusan')
        @include('sections.jalur-masuk')
        @include('sections.lokasi')
        @include('sections.faq')
        @include('sections.daftar')
    </div>

</div>
@endsection