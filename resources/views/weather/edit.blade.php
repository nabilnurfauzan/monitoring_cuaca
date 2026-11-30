@extends('layouts.app')

@section('title', 'Edit Data Cuaca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Data Cuaca</h4>
    <a href="{{ route('weather.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('weather.update', $weather) }}" method="POST">
            @csrf
            @method('PUT')
            @include('weather._form', ['weather' => $weather])
            <button type="submit" class="btn btn-primary mt-3">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
