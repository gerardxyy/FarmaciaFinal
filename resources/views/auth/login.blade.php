<!DOCTYPE html>
<html lang="es" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — MediCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:#0a0f1e; --surface:rgba(15,22,41,0.92); --border:rgba(255,255,255,0.08);
            --border-focus:rgba(20,184,166,0.5); --teal:#14b8a6; --teal-light:#2dd4bf;
            --text:#f1f5f9; --text-sub:#94a3b8; --muted:#475569; --error:#f87171;
            --input-bg:rgba(255,255,255,0.04); --card-shadow:0 32px 80px rgba(0,0,0,0.5);
        }
        html.light {
            --bg:#f0f9ff; --surface:rgba(255,255,255,0.97); --border:rgba(0,0,0,0.1);
            --border-focus:rgba(13,148,136,0.5); --teal:#0d9488; --teal-light:#14b8a6;
            --text:#0f172a; --text-sub:#475569; --muted:#94a3b8; --error:#dc2626;
            --input-bg:rgba(0,0,0,0.03); --card-shadow:0 20px 60px rgba(0,0,0,0.1);
        }
        body {
            font-family:'Inter',sans-serif; background:var(--bg); color:var(--text);
            min-height:100vh; display:flex; align-items:center; justify-content:center;
            padding:24px; position:relative; overflow:hidden;
            transition:background 0.4s,color 0.4s;
        }
        body::before {
            content:''; position:fixed; inset:0; pointer-events:none; z-index:0;
            background:
                radial-gradient(ellipse 700px 500px at 15% 15%,rgba(20,184,166,0.08) 0%,transparent 60%),
                radial-gradient(ellipse 500px 400px at 85% 80%,rgba(96,165,250,0.06) 0%,transparent 60%);
        }
        html.light body::before { background:radial-gradient(ellipse 700px 500px at 20% 20%,rgba(13,148,136,0.05) 0%,transparent 60%); }
        .particle { position:fixed; border-radius:50%; pointer-events:none; z-index:0; animation:floatUp linear infinite; }
        @keyframes floatUp { 0%{transform:translateY(100vh) rotate(0deg);opacity:0} 10%{opacity:0.4} 90%{opacity:0.1} 100%{transform:translateY(-120px) rotate(720deg);opacity:0} }
        .theme-toggle {
            position:fixed; top:18px; right:18px; z-index:10; width:44px; height:44px;
            border-radius:50%; background:var(--surface); border:1px solid var(--border);
            display:flex; align-items:center; justify-content:center; cursor:pointer;
            transition:all 0.3s; backdrop-filter:blur(12px);
        }
        .theme-toggle:hover { border-color:var(--teal); transform:scale(1.1); }
        .theme-toggle svg { width:20px; height:20px; color:var(--text-sub); transition:color 0.3s; }
        .theme-toggle:hover svg { color:var(--teal); }
        .icon-moon,.icon-sun { transition:all 0.3s; }
        html.light .icon-moon { display:none; }
        html:not(.light) .icon-sun { display:none; }
        .card-wrap {
            position:relative; z-index:1; width:100%; max-width:440px;
            animation:cardIn 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        @keyframes cardIn { from{opacity:0;transform:translateY(28px) scale(0.96)} to{opacity:1;transform:none} }
        .glow-bar {
            height:2px; background:linear-gradient(90deg,transparent,var(--teal),var(--teal-light),transparent);
            border-radius:2px 2px 0 0; animation:pulseBar 3s ease-in-out infinite;
        }
        @keyframes pulseBar { 0%,100%{opacity:0.5} 50%{opacity:1} }
        .login-card {
            background:var(--surface); backdrop-filter:blur(28px); -webkit-backdrop-filter:blur(28px);
            border:1px solid var(--border); border-top:none; border-radius:0 0 22px 22px;
            padding:40px 40px 36px; box-shadow:var(--card-shadow);
            transition:background 0.4s,border-color 0.4s;
        }
        .logo-wrap { display:flex; align-items:center; gap:14px; margin-bottom:28px; }
        .logo-icon {
            width:50px; height:50px; border-radius:14px;
            background:linear-gradient(135deg,#0d9488,#10b981);
            display:flex; align-items:center; justify-content:center;
            box-shadow:0 0 28px rgba(20,184,166,0.4); flex-shrink:0;
            animation:pulseGlow 3s ease-in-out infinite;
        }
        @keyframes pulseGlow { 0%,100%{box-shadow:0 0 20px rgba(20,184,166,0.3)} 50%{box-shadow:0 0 36px rgba(20,184,166,0.6)} }
        .logo-icon svg { width:26px; height:26px; color:#fff; }
        .logo-text h1 { font-size:20px; font-weight:700; line-height:1.1; margin:0; color:var(--text); }
        .logo-text p  { font-size:12px; color:var(--muted); margin:3px 0 0; text-transform:uppercase; letter-spacing:0.07em; }
        .tabs {
            display:flex; gap:4px; background:var(--input-bg); border:1px solid var(--border);
            border-radius:12px; padding:4px; margin-bottom:24px;
        }
        .tab-btn {
            flex:1; padding:9px; border-radius:9px; background:transparent; border:none;
            font-size:14px; font-weight:500; cursor:pointer; color:var(--muted);
            transition:all 0.25s; font-family:'Inter',sans-serif;
        }
        .tab-btn.active { background:linear-gradient(135deg,var(--teal),#0d9488); color:#fff; box-shadow:0 2px 12px rgba(20,184,166,0.35); }
        .tab-btn:not(.active):hover { color:var(--text); }
        .panel { display:none; }
        .panel.active { display:block; animation:fadeIn 0.25s ease; }
        @keyframes fadeIn { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:none} }
        .alert-error {
            display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:10px;
            margin-bottom:18px; background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2);
            color:var(--error); font-size:13px; animation:slideIn 0.2s ease;
        }
        .alert-success {
            display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:10px;
            margin-bottom:18px; background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2);
            color:#6ee7b7; font-size:13px;
        }
        @keyframes slideIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:none} }
        .alert-error svg,.alert-success svg { width:16px; height:16px; flex-shrink:0; }
        .form-group { margin-bottom:16px; }
        label { display:block; margin-bottom:6px; font-size:13px; font-weight:500; color:var(--text-sub); }
        input {
            width:100%; padding:11px 14px; background:var(--input-bg); border:1px solid var(--border);
            border-radius:10px; color:var(--text); font-size:15px; font-family:'Inter',sans-serif;
            outline:none; transition:all 0.2s;
        }
        input:focus { border-color:var(--border-focus); background:rgba(20,184,166,0.03); box-shadow:0 0 0 3px rgba(20,184,166,0.1); }
        input::placeholder { color:var(--muted); font-size:14px; }
        .pw-wrap { position:relative; }
        .pw-wrap input { padding-right:44px; }
        .toggle-pass {
            position:absolute; right:12px; top:50%; transform:translateY(-50%);
            background:none; border:none; cursor:pointer; color:var(--muted); padding:4px; transition:color 0.2s;
        }
        .toggle-pass:hover { color:var(--text); }
        .toggle-pass svg { width:17px; height:17px; display:block; }
        .btn-submit {
            width:100%; padding:12px; background:linear-gradient(135deg,#0d9488,var(--teal));
            color:#fff; font-size:15px; font-weight:600; border:none; border-radius:10px;
            cursor:pointer; margin-top:20px; letter-spacing:0.02em; transition:all 0.2s;
            box-shadow:0 0 24px rgba(20,184,166,0.25); font-family:'Inter',sans-serif;
            display:flex; align-items:center; justify-content:center; gap:8px; position:relative; overflow:hidden;
        }
        .btn-submit:hover { transform:translateY(-1px); box-shadow:0 0 36px rgba(20,184,166,0.45); }
        .btn-submit:active { transform:scale(0.98); }
        .btn-submit .spinner {
            display:none; width:18px; height:18px; border:2px solid rgba(255,255,255,0.3);
            border-top-color:#fff; border-radius:50%; animation:spin 0.7s linear infinite;
        }
        @keyframes spin { to{transform:rotate(360deg)} }
        .btn-submit.loading .btn-text { display:none; }
        .btn-submit.loading .spinner  { display:inline-block; }
        .footer-text { text-align:center; margin-top:16px; font-size:12px; color:var(--muted); }
        .footer-text span { color:var(--teal-light); }
    </style>
</head>
<body>

    <div class="particle" style="left:8%;width:3px;height:3px;background:#14b8a6;animation-duration:13s;animation-delay:0s"></div>
    <div class="particle" style="left:22%;width:2px;height:2px;background:#60a5fa;animation-duration:19s;animation-delay:2s"></div>
    <div class="particle" style="left:48%;width:4px;height:4px;background:#10b981;animation-duration:16s;animation-delay:5s"></div>
    <div class="particle" style="left:68%;width:2px;height:2px;background:#14b8a6;animation-duration:21s;animation-delay:1s"></div>
    <div class="particle" style="left:83%;width:3px;height:3px;background:#60a5fa;animation-duration:15s;animation-delay:7s"></div>
    <div class="particle" style="left:35%;width:2px;height:2px;background:#10b981;animation-duration:18s;animation-delay:10s"></div>

    <button class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
        <svg class="icon-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
        <svg class="icon-sun" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
    </button>

    <div class="card-wrap">
        <div class="glow-bar"></div>
        <div class="login-card">
            <div class="logo-wrap">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <h1>MediCare</h1>
                    <p>Sistema Farmacéutico</p>
                </div>
            </div>

            <div class="tabs">
                <button class="tab-btn active" id="tab-login" onclick="switchTab('login')">Iniciar sesión</button>
                <button class="tab-btn" id="tab-register" onclick="switchTab('register')">Registrarse</button>
            </div>

            {{-- ── LOGIN ── --}}
            <div class="panel active" id="panel-login">
                @if(session('status'))
                <div class="alert-success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('status') }}
                </div>
                @endif
                @if ($errors->any() && old('_form') !== 'register')
                <div class="alert-error">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
                @endif
                <form action="{{ route('login.submit') }}" method="POST" onsubmit="setLoading('btn-login')">
                    @csrf
                    <input type="hidden" name="_form" value="login">
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="usuario@medicare.com" autocomplete="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="pw-wrap">
                            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                            <button type="button" class="toggle-pass" onclick="togglePw('password')">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit" id="btn-login">
                        <span class="spinner"></span>
                        <span class="btn-text">Iniciar sesión</span>
                    </button>
                </form>
            </div>

            {{-- ── REGISTRO ── --}}
            <div class="panel" id="panel-register">
                @if ($errors->any() && old('_form') === 'register')
                <div class="alert-error">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
                @endif
                <form action="{{ route('register.submit') }}" method="POST" onsubmit="setLoading('btn-register')">
                    @csrf
                    <input type="hidden" name="_form" value="register">
                    <div class="form-group">
                        <label for="reg-name">Nombre completo</label>
                        <input type="text" id="reg-name" name="name" value="{{ old('name') }}" placeholder="Juan García" autocomplete="name" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-email">Correo electrónico</label>
                        <input type="email" id="reg-email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" autocomplete="email" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-password">Contraseña</label>
                        <div class="pw-wrap">
                            <input type="password" id="reg-password" name="password" placeholder="Mínimo 8 caracteres" autocomplete="new-password" required>
                            <button type="button" class="toggle-pass" onclick="togglePw('reg-password')">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reg-pw2">Confirmar contraseña</label>
                        <div class="pw-wrap">
                            <input type="password" id="reg-pw2" name="password_confirmation" placeholder="Repite tu contraseña" autocomplete="new-password" required>
                            <button type="button" class="toggle-pass" onclick="togglePw('reg-pw2')">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit" id="btn-register">
                        <span class="spinner"></span>
                        <span class="btn-text">Crear cuenta</span>
                    </button>
                </form>
                <p class="footer-text" style="margin-top:12px;font-size:12px">
                    Tu cuenta tendrá rol de <span>Mostrador</span>. Pide al gerente cambiar el rol.
                </p>
            </div>

            <p class="footer-text">Sistema de gestión — <span>MediCare v2.0</span></p>
        </div>
    </div>

<script>
const html = document.getElementById('html-root');
const saved = localStorage.getItem('mc-theme') || 'dark';
if (saved === 'light') html.classList.add('light');
function toggleTheme() {
    html.classList.toggle('light');
    localStorage.setItem('mc-theme', html.classList.contains('light') ? 'light' : 'dark');
}
// Si hubo error en registro, mostrar tab de registro
const formVal = '{{ old("_form") }}';
if (formVal === 'register') switchTab('register');
function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
}
function togglePw(id) {
    const i = document.getElementById(id);
    i.type = i.type === 'password' ? 'text' : 'password';
}
function setLoading(btnId) {
    document.getElementById(btnId).classList.add('loading');
}
</script>
</body>
</html>
