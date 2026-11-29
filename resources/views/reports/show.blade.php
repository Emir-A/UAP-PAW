@extends('layout')
@section('title', 'Detail Laporan')
@section('heading', $report->title)
@section('content')
<section class="panel report-detail">
    <p class="text-muted">
        {{ $report->room }} · {{ $report->categoryLabel() }}
        · {{ $report->created_at->format('d M Y, H:i') }}
    </p>
    <p>Status: <strong>{{ $report->statusLabel() }}</strong></p>
    <p>{!! nl2br(e($report->description)) !!}</p>
    @if($report->photo_path)
    <img src="{{ asset('storage/'.$report->photo_path) }}" alt="Foto bukti laporan">
    @endif
    <div class="form-actions">
        <a class="button quiet" href="{{ route('reports.edit', $report->id) }}">Ubah</a>
        <form
            method="POST"
            action="{{ route('reports.destroy', $report->id) }}"
            onsubmit="return confirm('Hapus laporan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="button quiet danger">Hapus</button>
        </form>
        <a class="button quiet" href="{{ route('reports.index') }}">Kembali</a>
    </div>
</section>
@endsection
