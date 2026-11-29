@extends('layout')

@section('title', 'Jadwal kelas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endpush

@section('content')
@php($days = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'])
<header class="hero">
    <div>
        <p class="kicker">Fakultas Ilmu Komputer · Gedung F &amp; G</p>
        <h1>{{ $replacement ? 'Ganti pilihan kelas' : 'Jadwal perkuliahan' }}</h1>
        <p>Cari jadwal resmi berdasarkan mata kuliah, ruang, atau dosen.</p>
    </div>
    <a class="button secondary" href="{{ route('rooms') }}">Cek ketersediaan ruang</a>
</header>

@if($replacement)
    <div class="notice">
        Pilih kelas pengganti. Hanya pilihan pribadi yang berubah.
        <a href="{{ route('timetable.index') }}">Batal mengganti</a>
    </div>
@endif

<section class="panel">
    <form class="filters" method="get" action="{{ route('classes') }}">
        @if($replacement)
            <input type="hidden" name="replace" value="{{ $replacement->id }}">
        @endif
        <label class="search">Cari kelas
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Mata kuliah, ruang, kelas, dosen…" maxlength="100">
        </label>
        <label>Hari
            <select name="day">
                <option value="">Semua hari</option>
                @foreach($days as $num => $label)
                    <option value="{{ $num }}" @selected(request('day') == $num)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Gedung
            <select name="building">
                <option value="">Semua gedung</option>
                @foreach(['F', 'G'] as $b)
                    <option @selected(request('building') == $b)>{{ $b }}</option>
                @endforeach
            </select>
        </label>
        <label>Program studi
            <select name="program">
                <option value="">Semua prodi</option>
                @foreach($programs as $program)
                    <option @selected(request('program') == $program)>{{ $program }}</option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <button type="submit" class="button">Terapkan</button>
            @if(request()->anyFilled(['q', 'day', 'building', 'program']))
                <a class="link" href="{{ route('classes', $replacement ? ['replace' => $replacement->id] : []) }}">Reset filter</a>
            @endif
        </div>
    </form>
</section>

<div class="section-title">
    <h2>Daftar kelas</h2>
    <span class="muted">{{ number_format($classes->total(), 0, ',', '.') }} sesi ditemukan</span>
</div>

@guest
    <p class="catalog-guest"><a href="{{ route('login') }}">Masuk</a> untuk menyimpan kelas ke jadwal pribadi.</p>
@endguest

<div @class(['catalog-list', 'with-actions' => auth()->check()])>
    <div class="column-head" aria-hidden="true">
        <span>Hari &amp; waktu (WIB)</span>
        <span>Mata kuliah</span>
        <span>Ruang / kelas</span>
        @auth
            <span>Jadwal pribadi</span>
        @endauth
    </div>
    @forelse($classes as $class)
        <article class="catalog-row card">
            <div class="slot">
                <strong>{{ $days[$class->weekday] }}</strong>
                <span>{{ $class->start_time }}–{{ $class->end_time }} WIB</span>
            </div>
            <div class="subject">
                <h3>{{ $class->title }}</h3>
                <p>{{ $class->program }}</p>
                <small>{{ $class->lecturer }}</small>
            </div>
            <div class="location">
                <strong>{{ $class->room }}</strong>
                <small>Kelas {{ $class->class_group }}</small>
            </div>
            @auth
                @if(in_array($class->id, $selected) && (!$replacement || $replacement->course_session_id !== $class->id))
                    <span class="saved">Sudah ditambahkan</span>
                @else
                    <form method="post" action="{{ $replacement ? route('timetable.update', $replacement->id) : route('timetable.store') }}">
                        @csrf
                        @if($replacement)
                            @method('PUT')
                        @endif
                        <input type="hidden" name="course_session_id" value="{{ $class->id }}">
                        <button class="button secondary wide" type="submit">
                            {{ $replacement ? 'Pilih pengganti' : 'Tambah ke jadwal' }}
                        </button>
                    </form>
                @endif
            @endauth
        </article>
    @empty
        <div class="empty">
            <h3>Tidak ada kelas yang cocok</h3>
            <p>Coba kata kunci lain atau reset filter.</p>
        </div>
    @endforelse
</div>

<nav class="pagination" aria-label="Halaman daftar kelas">
    @if($classes->previousPageUrl())
        <a class="button secondary" href="{{ $classes->previousPageUrl() }}">← Sebelumnya</a>
    @endif
    <span>Halaman {{ $classes->currentPage() }} dari {{ $classes->lastPage() }}</span>
    @if($classes->hasMorePages())
        <a class="button secondary" href="{{ $classes->nextPageUrl() }}">Berikutnya →</a>
    @endif
</nav>

<p class="footnote">Sumber: data jadwal proyek DPSI. Jadwal berulang setiap minggu. Libur, ujian, dan perubahan semester belum tercakup.</p>
@endsection
