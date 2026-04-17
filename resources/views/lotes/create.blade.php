@extends('layouts.app')

@section('content')
<div class="card card-custom p-4" style="max-width:500px;margin:auto">

    <h1 class="h3 text-success mb-4">
        <i class="bi bi-box-seam me-2"></i>Registrar lote
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lotes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Código de lote</label>
            <input type="text" name="codigo" class="form-control" value="{{ old('codigo') }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('lotes.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
