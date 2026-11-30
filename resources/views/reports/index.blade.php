@extends('layout')

@section('title', 'Laporan Kondisi Ruangan')
@section('heading', 'Laporan kondisi ruangan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endpush

@section('content')
<div class="report-page">
    <div class="report-heading">
        <div>
            <p class="report-eyebrow">GEDUNG F &amp; G · FILKOM</p>
            <h1>Laporan kondisi ruangan</h1>
            <p class="report-muted">
                Laporkan kerusakan atau kendala fasilitas ruang perkuliahan dan pantau status penanganannya.
            </p>
        </div>

        <a class="button" href="{{ route('reports.create') }}">
            + Buat laporan
        </a>
    </div>

    <div class="report-section-title">
        <h2>Daftar laporan saya</h2>
        <span class="report-muted">{{ $reports->count() }} laporan tercatat</span>
    </div>

    @forelse($reports as $report)
    <article class="report-card">
        @if($report->photo_path)
        <img
            class="report-thumb"
            src="{{ asset('storage/'.$report->photo_path) }}"
            alt="Foto bukti {{ $report->title }}">
        @endif

        <div class="report-body">
            <div class="report-top">
                <span class="report-badge {{ $report->status }}">
                    {{ $report->status === 'selesai' ? '✓ ' : '' }}{{ $report->statusLabel() }}
                </span>

                <span class="report-room">
                    Ruang {{ $report->room }}
                </span>

                <span class="report-category">
                    {{ $report->categoryLabel() }}
                </span>

                <span class="report-muted report-time">
                    · {{ $report->created_at->format('d M Y, H:i') }} WIB
                </span>
            </div>

            <h3>
                <a href="{{ route('reports.show', $report->id) }}">
                    {{ $report->title }}
                </a>
            </h3>

            <p class="report-desc">{{ $report->description }}</p>
        </div>

        <div class="report-actions">
            <a class="button report-secondary" href="{{ route('reports.show', $report->id) }}">
                Detail
            </a>
            <a class="button report-secondary" href="{{ route('reports.edit', $report->id) }}">
                Ubah
            </a>
            <form
                method="POST"
                action="{{ route('reports.destroy', $report->id) }}"
                onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button report-danger">Hapus</button>
            </form>
        </div>
    </article>
    @empty
    <section class="panel report-empty">
        <h3>Belum ada laporan kondisi ruangan</h3>
        <p class="report-muted">
            Jika Anda menemukan fasilitas ruang kelas yang rusak atau bermasalah, tambahkan laporan baru.
        </p>
        <a class="button" href="{{ route('reports.create') }}">
            + Buat laporan pertama
        </a>
    </section>
    @endforelse
</div>
@endsection
