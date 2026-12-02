@extends('layout')

@section('title', 'Buat Laporan Ruangan')
@section('heading', 'Buat laporan ruangan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endpush

@section('content')
<div class="report-page">
    <div class="report-heading">
        <div>
            <p class="report-eyebrow">GEDUNG F &amp; G · FILKOM</p>
            <h1>Buat laporan ruangan</h1>
            <p class="report-muted">
                Laporkan kerusakan atau masalah pada fasilitas ruang perkuliahan beserta bukti foto bila ada.
            </p>
        </div>
    </div>

    <section class="panel report-form-panel">
        <form
            method="POST"
            action="{{ route('reports.store') }}"
            enctype="multipart/form-data">
            @csrf

            <div class="report-form-grid">
                <div class="form-field">
                    <label for="room">Ruangan</label>
                    <input
                        type="text"
                        id="room"
                        name="room"
                        list="room-options"
                        value="{{ old('room') }}"
                        maxlength="50"
                        placeholder="Contoh: G1.2 / F3.10"
                        required>
                    <datalist id="room-options">
                        @foreach($rooms as $room)
                        <option value="{{ $room }}"></option>
                        @endforeach
                    </datalist>
                    @error('room')
                    <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="category">Jenis masalah</label>
                    <select id="category" name="category" required>
                        <option value="">Pilih jenis masalah</option>
                        @foreach($categories as $value => $label)
                        <option value="{{ $value }}" @selected(old('category') === $value)>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('category')
                    <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-field">
                <label for="title">Judul laporan</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    maxlength="150"
                    placeholder="Contoh: Proyektor tidak menyala / AC bocor"
                    required>
                @error('title')
                <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="description">Deskripsi kondisi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="2000"
                    placeholder="Jelaskan detail kerusakan atau kendala yang ditemukan di ruangan…"
                    required>{{ old('description') }}</textarea>
                @error('description')
                <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="photo">Foto bukti (opsional)</label>
                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                @error('photo')
                <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="report-form-actions">
                <button type="submit" class="button">
                    Kirim laporan
                </button>
                <a class="button report-secondary" href="{{ route('reports.index') }}">
                    Batal
                </a>
            </div>
        </form>
    </section>
</div>
@endsection
