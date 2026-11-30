@extends('layout')

@section('title', 'Detail Laporan Ruangan')
@section('heading', $report->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endpush

@section('content')
<div class="report-page">
    <div class="report-heading">
        <div>
            <p class="report-eyebrow">DETAIL LAPORAN RUANGAN</p>
            <h1>{{ $report->title }}</h1>
        </div>
    </div>

    <section class="panel report-detail-card">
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
                · Dilaporkan {{ $report->created_at->format('d M Y, H:i') }} WIB
            </span>
        </div>

        <div class="report-detail-body">
            {!! nl2br(e($report->description)) !!}
        </div>

        @if($report->photo_path)
        <img
            class="report-detail-photo"
            src="{{ asset('storage/'.$report->photo_path) }}"
            alt="Foto bukti laporan">
        @endif

        <div class="report-form-actions">
            <a class="button report-secondary" href="{{ route('reports.edit', $report->id) }}">
                Ubah laporan
            </a>
            <form
                method="POST"
                action="{{ route('reports.destroy', $report->id) }}"
                onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button report-danger">Hapus</button>
            </form>
            <a class="button report-secondary" href="{{ route('reports.index') }}">
                Kembali ke daftar
            </a>
        </div>
    </section>
</div>
@endsection
