@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:60vh">
    <div class="text-center">
        <div class="mb-4" style="font-size:72px;color:#dc3545">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h1 class="h2 text-danger mb-2">Acceso denegado</h1>
        <p class="text-muted mb-4">No tienes permisos para acceder a esta sección.</p>
        <a href="{{ route('medicamentos.index') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left me-1"></i> Volver al sistema
        </a>
    </div>
</div>
@endsection
