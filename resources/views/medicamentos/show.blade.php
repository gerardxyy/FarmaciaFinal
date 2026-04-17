@extends('layouts.app')

@section('content')
<div class="card card-custom p-4">
    <h1 class="h3 text-info mb-4">Detalle del medicamento</h1>

    <ul class="list-group">
        <li class="list-group-item"><strong>ID:</strong> {{ $medicamento->id }}</li>
        <li class="list-group-item"><strong>Nombre:</strong> {{ $medicamento->nombre }}</li>
        <li class="list-group-item"><strong>Fabricante:</strong> {{ $medicamento->fabricante }}</li>
        <li class="list-group-item"><strong>Gramaje:</strong> {{ $medicamento->gramaje }}</li>
        <li class="list-group-item"><strong>Tipo de administración:</strong> {{ $medicamento->tipo_administracion }}</li>
        <li class="list-group-item"><strong>Proveedor:</strong> {{ $medicamento->proveedor }}</li>
        <li class="list-group-item"><strong>Lote:</strong> {{ $medicamento->lote }}</li>
        <li class="list-group-item"><strong>Fecha de expiración:</strong> {{ $medicamento->fecha_expiracion }}</li>
    </ul>

    <div class="mt-3">
        <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@endsection