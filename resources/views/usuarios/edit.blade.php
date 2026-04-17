@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h2>@isset($usuario) Editar usuario @else Registrar usuario @endisset</h2>
        <p>@isset($usuario) Modifica los datos de <strong style="color:var(--teal-400)">{{ $usuario->name }}</strong> @else Crea una nueva cuenta en el sistema @endisset</p>
    </div>
    <a href="{{ route('usuarios.index') }}" class="btn-mc btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Volver
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">

    {{-- Main form --}}
    <div class="mc-card">
        <div class="mc-card-header">
            <h3 class="mc-card-title" style="font-size:15px">Datos del usuario</h3>
        </div>
        <div class="mc-card-body">

            @if ($errors->any())
            <div class="alert-mc alert-error" style="margin-bottom:24px">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;flex-shrink:0">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <div style="font-weight:600;margin-bottom:4px">Corrige los errores:</div>
                    <ul style="margin:0;padding-left:16px;font-size:13px">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form action="{{ isset($usuario) ? route('usuarios.update', $usuario->id) : route('usuarios.store') }}"
                  method="POST" autocomplete="off">
                @csrf
                @isset($usuario) @method('PUT') @endisset

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 20px">

                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label-mc" for="name">Nombre completo <span class="required">*</span></label>
                        <input type="text" id="name" name="name" class="form-control-mc"
                               value="{{ old('name', $usuario->name ?? '') }}"
                               placeholder="Nombre y apellido" required>
                    </div>

                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label-mc" for="email">Correo electrónico <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control-mc"
                               value="{{ old('email', $usuario->email ?? '') }}"
                               placeholder="correo@medicare.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-mc" for="edad">Edad <span class="required">*</span></label>
                        <input type="number" id="edad" name="edad" class="form-control-mc"
                               value="{{ old('edad', $usuario->edad ?? '') }}"
                               min="18" max="99" placeholder="25" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label-mc" for="turno">Turno <span class="required">*</span></label>
                        <select id="turno" name="turno" class="form-control-mc" required>
                            <option value="">Seleccionar turno...</option>
                            @foreach(['Matutino','Vespertino','Nocturno'] as $t)
                            <option value="{{ $t }}" {{ old('turno', $usuario->turno ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label-mc" for="puesto">Puesto <span class="required">*</span></label>
                        <input type="text" id="puesto" name="puesto" class="form-control-mc"
                               value="{{ old('puesto', $usuario->puesto ?? '') }}"
                               placeholder="Ej: Farmacéutico, Cajero, Almacenista" required>
                    </div>

                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label-mc" for="role">Rol en el sistema <span class="required">*</span></label>
                        <select id="role" name="role" class="form-control-mc" required onchange="updateRolePreview(this.value)">
                            <option value="">Seleccionar rol...</option>
                            <option value="mostrador" {{ old('role', $usuario->role ?? '') === 'mostrador' ? 'selected' : '' }}>
                                Mostrador — Acceso básico (solo consulta y registro)
                            </option>
                            <option value="gerente" {{ old('role', $usuario->role ?? '') === 'gerente' ? 'selected' : '' }}>
                                Gerente — Acceso completo (administrador del sistema)
                            </option>
                        </select>
                    </div>

                    @unless(isset($usuario))
                    <div class="form-group" style="grid-column:1/-1">
                        <label class="form-label-mc" for="password">Contraseña <span class="required">*</span></label>
                        <input type="password" id="password" name="password" class="form-control-mc"
                               placeholder="Mínimo 6 caracteres" minlength="6" required>
                        <p class="form-helper">La contraseña debe tener al menos 6 caracteres</p>
                    </div>
                    @endunless

                </div>

                <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid var(--border-subtle);margin-top:8px">
                    <button type="submit" class="btn-mc btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        @isset($usuario) Actualizar usuario @else Registrar usuario @endisset
                    </button>
                    <a href="{{ route('usuarios.index') }}" class="btn-mc btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Role info panel --}}
    <div id="role-panel" class="mc-card" style="position:sticky;top:24px">
        <div class="mc-card-header" style="padding:16px 20px">
            <h3 class="mc-card-title" style="font-size:14px">Permisos del rol</h3>
        </div>
        <div style="padding:16px 20px" id="role-content">
            <div style="text-align:center;padding:24px 0;color:var(--text-muted);font-size:13px">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:36px;height:36px;margin:0 auto 10px;opacity:0.3">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Selecciona un rol para ver sus permisos
            </div>
        </div>
    </div>
</div>

<script>
const roles = {
    mostrador: {
        color: 'var(--blue-400)',
        bg: 'rgba(96,165,250,0.08)',
        border: 'rgba(96,165,250,0.15)',
        label: 'Mostrador',
        badge: 'badge-blue',
        perms: [
            { ok: true,  text: 'Ver medicamentos' },
            { ok: true,  text: 'Crear medicamentos' },
            { ok: true,  text: 'Editar medicamentos' },
            { ok: false, text: 'Eliminar medicamentos' },
            { ok: true,  text: 'Consultar API de medicamentos' },
            { ok: false, text: 'Gestión de usuarios' },
            { ok: false, text: 'Gestión de proveedores' },
            { ok: false, text: 'Gestión de lotes' },
        ]
    },
    gerente: {
        color: 'var(--teal-400)',
        bg: 'rgba(20,184,166,0.08)',
        border: 'rgba(20,184,166,0.15)',
        label: 'Gerente',
        badge: 'badge-teal',
        perms: [
            { ok: true, text: 'Ver, crear, editar medicamentos' },
            { ok: true, text: 'Eliminar medicamentos' },
            { ok: true, text: 'Consultar API de medicamentos' },
            { ok: true, text: 'Gestión completa de usuarios' },
            { ok: true, text: 'Gestión de proveedores' },
            { ok: true, text: 'Gestión de lotes' },
            { ok: true, text: 'Enviar correos a usuarios' },
        ]
    }
};

function updateRolePreview(val) {
    const c = document.getElementById('role-content');
    const r = roles[val];
    if (!r) { c.innerHTML = '<div style="text-align:center;padding:24px 0;color:var(--text-muted);font-size:13px">Selecciona un rol</div>'; return; }
    c.innerHTML = `
        <div style="background:${r.bg};border:1px solid ${r.border};border-radius:var(--radius-md);padding:14px;margin-bottom:14px;display:flex;align-items:center;gap:10px">
            <div style="width:10px;height:10px;border-radius:50%;background:${r.color};flex-shrink:0"></div>
            <span style="font-weight:600;color:${r.color};font-size:14px">${r.label}</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px">
            ${r.perms.map(p => `
                <div style="display:flex;align-items:center;gap:10px;font-size:13px">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px;flex-shrink:0;color:${p.ok ? 'var(--emerald)' : 'var(--red-400)'}">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="${p.ok ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12'}"/>
                    </svg>
                    <span style="color:${p.ok ? 'var(--text-secondary)' : 'var(--text-muted)'}; ${p.ok ? '' : 'text-decoration:line-through'}">${p.text}</span>
                </div>`).join('')}
        </div>`;
}

// init if editing
const sel = document.getElementById('role');
if (sel && sel.value) updateRolePreview(sel.value);
</script>
@endsection
