@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h2>Usuarios del sistema</h2>
        <p>Gestiona los accesos y roles del equipo</p>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn-mc btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
        Nuevo usuario
    </a>
</div>

{{-- User cards grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:16px">
@forelse($usuarios as $usuario)
<div class="mc-card" style="overflow:hidden;transition:all 0.2s" onmouseenter="this.style.transform='translateY(-3px)';this.style.borderColor='var(--border-medium)'" onmouseleave="this.style.transform='';this.style.borderColor='var(--border-subtle)'">

    {{-- color bar by role --}}
    <div style="height:3px;background:{{ $usuario->role === 'gerente' ? 'linear-gradient(90deg,var(--teal-500),var(--emerald))' : 'linear-gradient(90deg,var(--blue-400),rgba(96,165,250,0.2))' }}"></div>

    <div style="padding:20px 22px">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
            {{-- Avatar --}}
            <div style="width:48px;height:48px;border-radius:50%;
                background:{{ $usuario->role === 'gerente' ? 'linear-gradient(135deg,var(--teal-600),var(--emerald))' : 'linear-gradient(135deg,#1e3a5f,var(--blue-400))' }};
                display:flex;align-items:center;justify-content:center;
                font-size:16px;font-weight:700;color:#fff;flex-shrink:0;
                box-shadow: 0 0 16px {{ $usuario->role === 'gerente' ? 'rgba(20,184,166,0.25)' : 'rgba(96,165,250,0.2)' }}">
                {{ strtoupper(substr($usuario->name, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:600;color:var(--text-primary);font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $usuario->name }}
                    @if($usuario->id === auth()->id())
                        <span style="font-size:10px;background:rgba(20,184,166,0.15);color:var(--teal-400);padding:1px 7px;border-radius:20px;margin-left:6px;font-weight:600">Tú</span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $usuario->email }}
                </div>
            </div>
            <span class="badge-mc {{ $usuario->role === 'gerente' ? 'badge-teal' : 'badge-blue' }}">
                {{ $usuario->role === 'gerente' ? 'Gerente' : 'Mostrador' }}
            </span>
        </div>

        {{-- Info grid --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:16px">
            <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:10px 12px">
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px">Edad</div>
                <div style="font-size:15px;font-weight:600;color:var(--text-primary)">{{ $usuario->edad ?? '—' }}</div>
            </div>
            <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:10px 12px">
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px">Turno</div>
                <div style="font-size:14px;font-weight:500;color:var(--text-primary)">{{ $usuario->turno ?? '—' }}</div>
            </div>
            <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:10px 12px;grid-column:1/-1">
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px">Puesto</div>
                <div style="font-size:14px;font-weight:500;color:var(--text-primary)">{{ $usuario->puesto ?? '—' }}</div>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:8px">
            <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn-mc btn-warning btn-sm" style="flex:1;justify-content:center">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Editar
            </a>

            <button onclick="abrirModalCorreo({{ $usuario->id }}, '{{ addslashes($usuario->name) }}', '{{ $usuario->email }}')"
                    class="btn-mc btn-info btn-sm" style="flex:1;justify-content:center">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Aviso
            </button>

            @if(auth()->id() !== $usuario->id)
            {{-- Formulario oculto para eliminar --}}
            <form id="form-delete-{{ $usuario->id }}" action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:none">
                @csrf
                @method('DELETE')
            </form>
            <button onclick="confirmarEliminar({{ $usuario->id }}, '{{ addslashes($usuario->name) }}')" class="btn-mc btn-danger btn-sm">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
            @endif
        </div>
    </div>
</div>
@empty
<div class="mc-card" style="grid-column:1/-1">
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <p>No hay usuarios registrados</p>
    </div>
</div>
@endforelse
</div>

{{-- Modal correo --}}
<div class="modal fade mc-modal" id="modalCorreo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:rgba(96,165,250,0.08);border-color:rgba(96,165,250,0.15)">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:36px;height:36px;border-radius:var(--radius-sm);background:rgba(96,165,250,0.12);display:flex;align-items:center;justify-content:center;color:var(--blue-400)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="modal-title" style="color:var(--text-primary)">Enviar aviso por correo</h5>
                        <p style="font-size:12px;color:var(--text-muted);margin:0">El usuario recibirá este mensaje en su email</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-correo" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:12px">
                        <div id="modal-avatar" style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#1e3a5f,var(--blue-400));display:flex;align-items:center;justify-content:center;font-weight:600;color:#fff;font-size:13px;flex-shrink:0"></div>
                        <div>
                            <div id="modal-nombre" style="font-weight:500;color:var(--text-primary);font-size:14px"></div>
                            <div id="modal-email" style="font-size:12px;color:var(--text-muted)"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-mc" for="mensaje-correo">
                            Mensaje del aviso <span class="required">*</span>
                        </label>
                        <textarea id="mensaje-correo" name="mensaje" class="form-control-mc"
                                  rows="4" maxlength="1000"
                                  placeholder="Escribe el mensaje que recibirá el usuario por correo..." required></textarea>
                        <p class="form-helper">Máximo 1,000 caracteres. El correo incluirá tu firma como administrador.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mc btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-mc btn-info">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Enviar correo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmarEliminar(id, nombre) {
    Swal.fire({
        icon: 'warning',
        title: '¿Eliminar usuario?',
        text: nombre + ' será eliminado permanentemente. Esta acción no se puede deshacer.',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        background: '#1e293b',
        color: '#f1f5f9',
        iconColor: '#fbbf24'
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('form-delete-' + id).submit();
        }
    });
}

function abrirModalCorreo(id, nombre, email) {
    const initials = nombre.substring(0,2).toUpperCase();
    document.getElementById('modal-avatar').textContent   = initials;
    document.getElementById('modal-nombre').textContent   = nombre;
    document.getElementById('modal-email').textContent    = email;
    document.getElementById('form-correo').action = `/usuarios/${id}/enviar-correo`;
    document.getElementById('mensaje-correo').value = '';
    const modalEl = document.getElementById('modalCorreo');
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    const modal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
    modal.show();
}
</script>
@endsection
