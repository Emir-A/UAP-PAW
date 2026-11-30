@extends('layout')

@section('title', 'Profil')
@section('heading', 'Profil akun')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
@php
    $words = preg_split('/\s+/', trim((string) $user->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = collect($words)
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('') ?: 'U';
@endphp

<div class="profile-page">
    <div class="profile-heading">
        <div>
            <p class="profile-eyebrow">Akun Pengguna · FILKOM UB</p>
            <h1>Profil akun</h1>
            <p class="profile-muted">
                Informasi pribadi dan pengaturan akun yang terdaftar pada sistem.
            </p>
        </div>

        <a class="button" href="{{ route('profile.edit') }}">
            Ubah profil
        </a>
    </div>

    <section class="profile-card" aria-labelledby="profile-user-name">
        <div class="profile-identity">
            <div class="profile-avatar" aria-hidden="true">
                {{ $initials }}
            </div>

            <div class="profile-identity-body">
                <div class="profile-name-row">
                    <h2 id="profile-user-name">{{ $user->name }}</h2>

                    @if($user->nim)
                    <span class="profile-badge">NIM {{ $user->nim }}</span>
                    @endif
                </div>

                <p class="profile-muted">
                    {{ $user->program_studi ?: 'Pengguna terdaftar' }} · Akun aktif
                </p>
            </div>
        </div>

        <dl class="profile-grid">
            <div class="profile-item">
                <dt>Nama lengkap</dt>
                <dd>{{ $user->name }}</dd>
            </div>

            <div class="profile-item">
                <dt>NIM</dt>
                <dd class="profile-tabular">{{ $user->nim ?: '-' }}</dd>
            </div>

            <div class="profile-item">
                <dt>Alamat email</dt>
                <dd>{{ $user->email }}</dd>
            </div>

            <div class="profile-item">
                <dt>Program studi</dt>
                <dd>{{ $user->program_studi ?: '-' }}</dd>
            </div>
        </dl>
    </section>
</div>
@endsection
