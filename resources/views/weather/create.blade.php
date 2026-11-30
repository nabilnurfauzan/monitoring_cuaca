@extends('layouts.app')

@section('title', 'Tambah Data Cuaca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Data Cuaca</h4>
    <a href="{{ route('weather.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('weather.store') }}" method="POST">
            @csrf
            @include('weather._form', ['weather' => null])
            <button type="submit" class="btn btn-primary mt-3">
                <i class="bi bi-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection
