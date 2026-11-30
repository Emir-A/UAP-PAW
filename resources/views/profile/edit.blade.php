@extends('layout')

@section('title', 'Ubah Profil')
@section('heading', 'Ubah profil')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-page">
    <div class="profile-heading">
        <div>
            <p class="profile-eyebrow">Pengaturan Akun</p>
            <h1>Ubah profil</h1>
            <p class="profile-muted">
                Perbarui informasi pribadi atau ganti kata sandi akun Anda.
            </p>
        </div>
    </div>

    <section class="profile-card profile-form-panel">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="profile-form-grid">
                <div class="form-field">
                    <label for="name">Nama lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        autocomplete="name"
                        maxlength="100"
                        required
                        @error('name')
                        aria-invalid="true"
                        aria-describedby="name-error"
                        @enderror>

                    @error('name')
                    <p id="name-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="nim">
                        NIM <span class="profile-label-note">(permanen)</span>
                    </label>
                    <input
                        type="text"
                        id="nim"
                        value="{{ $user->nim ?: '-' }}"
                        disabled>
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        autocomplete="email"
                        maxlength="254"
                        required
                        @error('email')
                        aria-invalid="true"
                        aria-describedby="email-error"
                        @enderror>

                    @error('email')
                    <p id="email-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="program_studi">Program studi</label>
                    <input
                        type="text"
                        id="program_studi"
                        name="program_studi"
                        value="{{ old('program_studi', $user->program_studi) }}"
                        maxlength="100"
                        @error('program_studi')
                        aria-invalid="true"
                        aria-describedby="program-error"
                        @enderror>

                    @error('program_studi')
                    <p id="program-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr class="profile-divider">

            <div class="profile-section-header">
                <h2>Ubah kata sandi</h2>
                <span class="profile-badge">Opsional</span>
            </div>
            <p class="profile-muted profile-section-desc">
                Kosongkan bagian ini jika tidak ingin mengganti kata sandi.
            </p>

            <div class="profile-password-grid">
                <div class="form-field">
                    <label for="current_password">Kata sandi saat ini</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        maxlength="128"
                        placeholder="••••••••"
                        @error('current_password')
                        aria-invalid="true"
                        aria-describedby="current-password-error"
                        @enderror>

                    @error('current_password')
                    <p id="current-password-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Kata sandi baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="128"
                        placeholder="Min. 8 karakter"
                        @error('password')
                        aria-invalid="true"
                        aria-describedby="password-error"
                        @enderror>

                    @error('password')
                    <p id="password-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Konfirmasi sandi baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="128"
                        placeholder="Ulangi sandi baru">
                </div>
            </div>

            <div class="profile-actions">
                <button type="submit" class="button">
                    Simpan perubahan
                </button>
                <a class="button profile-secondary" href="{{ route('profile.show') }}">
                    Batal
                </a>
            </div>
        </form>
    </section>
</div>
@endsection
