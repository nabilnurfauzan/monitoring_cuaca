@extends('layouts.app')

@section('title', 'Detail Data Cuaca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-eye"></i> Detail Data Cuaca</h4>
    <a href="{{ route('weather.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Lokasi</dt>
            <dd class="col-sm-9">{{ $weather->location }}</dd>

            <dt class="col-sm-3">Kondisi</dt>
            <dd class="col-sm-9"><span class="badge {{ $weather->conditionBadgeClass() }}">{{ $weather->condition }}</span></dd>

            <dt class="col-sm-3">Suhu</dt>
            <dd class="col-sm-9">{{ number_format($weather->temperature, 1) }} °C</dd>

            <dt class="col-sm-3">Kelembapan</dt>
            <dd class="col-sm-9">{{ $weather->humidity }} %</dd>

            <dt class="col-sm-3">Kecepatan Angin</dt>
            <dd class="col-sm-9">{{ number_format($weather->wind_speed, 1) }} km/jam</dd>

            <dt class="col-sm-3">Waktu Pencatatan</dt>
            <dd class="col-sm-9">{{ $weather->recorded_at->translatedFormat('d M Y H:i') }}</dd>
        </dl>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('weather.edit', $weather) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
</div>
@endsection
