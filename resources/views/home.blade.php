@extends('layouts.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.dh * { box-sizing: border-box; }

/* ── Wrapper ─────────────────────────────────── */
.dh {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(135deg, #1E1B4B 0%, #312E81 35%, #4338CA 68%, #4F46E5 100%);
    min-height: 100vh;
    position: relative;
    overflow: hidden;
}

/* ══ HERO BANNER ════════════════════════════════ */
.dh-hero {
    position: relative;
    padding: 2.75rem 2.5rem 5.5rem;
}

/* Grilla de puntos */
.dh-hero-dots {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px);
    background-size: 26px 26px;
    pointer-events: none;
    z-index: 0;
}

/* Luces difusas de ambiente */
.dh-hero-glow {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}
.dh-hero-glow-a {
    width: 500px; height: 500px;
    top: -150px; right: -80px;
    background: radial-gradient(circle, rgba(139,92,246,0.45) 0%, transparent 70%);
    animation: glow-pulse-a 8s ease-in-out infinite;
}
.dh-hero-glow-b {
    width: 350px; height: 350px;
    bottom: 10%; left: 30%;
    background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, transparent 70%);
    animation: glow-pulse-b 10s ease-in-out infinite;
}
.dh-hero-glow-c {
    width: 220px; height: 220px;
    top: 40%; right: 20%;
    background: radial-gradient(circle, rgba(167,139,250,0.25) 0%, transparent 70%);
    animation: glow-pulse-c 6s ease-in-out infinite;
}
.dh-hero-glow-d {
    width: 300px; height: 300px;
    bottom: 5%; left: 5%;
    background: radial-gradient(circle, rgba(79,70,229,0.3) 0%, transparent 70%);
    animation: glow-pulse-a 12s ease-in-out infinite reverse;
}

@keyframes glow-pulse-a {
    0%, 100% { transform: scale(1) translate(0, 0); opacity: .9; }
    50%       { transform: scale(1.15) translate(-20px, 15px); opacity: .6; }
}
@keyframes glow-pulse-b {
    0%, 100% { transform: scale(1) translate(0, 0); opacity: .8; }
    50%       { transform: scale(1.2) translate(15px, -20px); opacity: .5; }
}
@keyframes glow-pulse-c {
    0%, 100% { transform: scale(1); opacity: .7; }
    50%       { transform: scale(1.3); opacity: .4; }
}

/* Canvas de partículas */
#dh-particles {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 2;
}

/* Ilustración SVG decorativa */
.dh-hero-art {
    position: absolute;
    right: 2.75rem;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.13;
    width: 250px;
    pointer-events: none;
    z-index: 3;
}

/* Contenido del hero */
.dh-hero-content {
    position: relative;
    z-index: 4;
    max-width: 600px;
}

.dh-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(199,210,254,0.8);
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    padding: 0.25rem 0.7rem;
    border-radius: 20px;
    margin: 0 0 0.75rem;
}

.dh-title {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.55rem;
    line-height: 1.15;
    letter-spacing: -0.02em;
}

.dh-subtitle {
    font-size: 0.9rem;
    color: rgba(199,210,254,0.75);
    margin: 0 0 1.75rem;
    line-height: 1.65;
}

/* Botones sobre hero */
.dh-actions { display: flex; gap: 0.625rem; flex-wrap: wrap; }

.dh-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1.2rem;
    border-radius: 9px;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
    cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    border: none;
}
.dh-btn-primary {
    background: #fff;
    color: #4338CA;
    box-shadow: 0 2px 10px rgba(0,0,0,0.18);
}
.dh-btn-primary:hover {
    background: #EEF2FF;
    color: #3730A3;
    transform: translateY(-1px);
    box-shadow: 0 4px 18px rgba(0,0,0,0.22);
}
.dh-btn-secondary {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.25);
}
.dh-btn-secondary:hover {
    background: rgba(255,255,255,0.2);
    color: #fff;
}

/* ══ BODY ════════════════════════════════════════ */
.dh-body {
    padding: 0 2.5rem 3rem;
    margin-top: -3.5rem;
    position: relative;
    z-index: 10;
}

/* ── Stat Grid ───────────────────────────────── */
.dh-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.875rem;
    margin-bottom: 1.25rem;
}

/* ── Card base ───────────────────────────────── */
.dh-card {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 14px;
    padding: 1.25rem 1.375rem;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
}
.dh-card:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.13);
    box-shadow: 0 12px 32px rgba(0,0,0,0.28), 0 0 0 1px rgba(255,255,255,0.2);
}

/* ── Stat card ───────────────────────────────── */
.dh-stat { border-top: 2px solid var(--accent, rgba(255,255,255,0.4)); }

.dh-stat-label {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: rgba(199,210,254,0.65);
    margin-bottom: 0.5rem;
}

.dh-stat-value {
    font-size: 2.25rem;
    font-weight: 700;
    color: #fff;
    line-height: 1;
    margin-bottom: 1rem;
}

.dh-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.dh-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.2rem 0.55rem;
    border-radius: 20px;
    background: var(--pill-bg, rgba(255,255,255,0.12));
    color: var(--pill-color, rgba(199,210,254,0.9));
    border: 1px solid rgba(255,255,255,0.1);
    letter-spacing: 0.02em;
}

.dh-link {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.78rem;
    font-weight: 600;
    color: rgba(199,210,254,0.5);
    text-decoration: none;
    transition: color 0.15s;
    white-space: nowrap;
}
.dh-link:hover { color: #fff; }

/* ── Bottom ──────────────────────────────────── */
.dh-bottom {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 0.875rem;
}

.dh-section-eyebrow {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(199,210,254,0.5);
    margin: 0 0 0.3rem;
}
.dh-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.25rem;
}
.dh-section-desc {
    font-size: 0.825rem;
    color: rgba(199,210,254,0.6);
    margin: 0 0 1.25rem;
}

.dh-quick-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 0.5rem;
}
.dh-quick-btn {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.6rem 0.875rem;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 9px;
    font-size: 0.8rem;
    font-weight: 600;
    color: rgba(199,210,254,0.9);
    text-decoration: none;
    transition: all 0.15s;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.dh-quick-btn:hover {
    background: rgba(255,255,255,0.16);
    border-color: rgba(255,255,255,0.25);
    color: #fff;
}
.dh-quick-btn i {
    color: rgba(167,139,250,0.9);
    font-size: 0.875rem;
    width: 14px;
    text-align: center;
}

.dh-placeholder-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 140px;
    text-align: center;
    gap: 0.625rem;
}
.dh-placeholder-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    color: rgba(199,210,254,0.35);
}
.dh-placeholder-text {
    font-size: 0.8125rem;
    color: rgba(199,210,254,0.4);
    font-style: italic;
}

/* ── Responsive ──────────────────────────────── */
@media (max-width: 1100px) {
    .dh-stats { grid-template-columns: repeat(2, 1fr); }
    .dh-hero-art { display: none; }
}
@media (max-width: 700px) {
    .dh-hero { padding: 2rem 1.25rem 5rem; }
    .dh-body { padding: 0 1.25rem 2rem; }
    .dh-stats { grid-template-columns: 1fr 1fr; }
    .dh-bottom { grid-template-columns: 1fr; }
}
@media (max-width: 480px) {
    .dh-stats { grid-template-columns: 1fr; }
    .dh-title { font-size: 1.5rem; }
}
</style>

{{-- ══ WRAPPER ══ --}}
<div class="dh">

    {{-- Luces de ambiente (cubren todo el wrapper) --}}
    <div class="dh-hero-glow dh-hero-glow-a"></div>
    <div class="dh-hero-glow dh-hero-glow-b"></div>
    <div class="dh-hero-glow dh-hero-glow-c"></div>
    <div class="dh-hero-glow dh-hero-glow-d"></div>

    {{-- Canvas de partículas animadas --}}
    <canvas id="dh-particles"></canvas>

    {{-- ══ HERO ══ --}}
    <div class="dh-hero">
        <div class="dh-hero-dots"></div>

        {{-- Ilustración SVG decorativa --}}
        <svg class="dh-hero-art" viewBox="0 0 240 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="16" width="164" height="122" rx="12" fill="white"/>
            <rect x="36" y="34" width="88" height="8" rx="4" fill="white" fill-opacity=".5"/>
            <rect x="36" y="50" width="60" height="6" rx="3" fill="white" fill-opacity=".3"/>
            <rect x="36" y="76" width="132" height="1.5" rx="1" fill="white" fill-opacity=".15"/>
            <rect x="36" y="88" width="64" height="6" rx="3" fill="white" fill-opacity=".3"/>
            <rect x="112" y="88" width="56" height="6" rx="3" fill="white" fill-opacity=".3"/>
            <rect x="36" y="102" width="64" height="6" rx="3" fill="white" fill-opacity=".25"/>
            <rect x="112" y="102" width="56" height="6" rx="3" fill="white" fill-opacity=".25"/>
            <rect x="36" y="116" width="64" height="6" rx="3" fill="white" fill-opacity=".25"/>
            <rect x="112" y="116" width="56" height="6" rx="3" fill="white" fill-opacity=".5"/>
            <circle cx="194" cy="155" r="34" fill="white" fill-opacity=".12"/>
            <path d="M183 155 L190 162 L205 146" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="48" y="148" width="108" height="38" rx="9" fill="white" fill-opacity=".07" stroke="white" stroke-opacity=".18" stroke-width="1"/>
            <rect x="60" y="158" width="36" height="4" rx="2" fill="white" fill-opacity=".35"/>
            <rect x="60" y="169" width="24" height="4" rx="2" fill="white" fill-opacity=".2"/>
            <rect x="122" y="156" width="18" height="18" rx="5" fill="white" fill-opacity=".18"/>
        </svg>

        <div class="dh-hero-content">
            <p class="dh-eyebrow">
                <i class="fa-solid fa-store" style="font-size:.55rem;"></i>
                Private Project
            </p>
            <h1 class="dh-title">Sistema De Facturación</h1>
            <p class="dh-subtitle">
                Administra las ventas, inventario y usuarios desde un tablero central listo para trabajar.
            </p>
            <div class="dh-actions">
                <a class="dh-btn dh-btn-primary" href="{{ route('orders.create') }}">
                    <i class="fa-solid fa-plus"></i> Nueva orden
                </a>
                <a class="dh-btn dh-btn-secondary" href="{{ route('products.create') }}">
                    <i class="fa-solid fa-circle-plus"></i> Agregar producto
                </a>
            </div>
        </div>
    </div>{{-- /hero --}}


    {{-- ══ BODY ══ --}}
    <div class="dh-body">

        {{-- Stats --}}
        <div class="dh-stats">

            <div class="dh-card dh-stat" style="--accent:#06B6D4; --pill-bg:rgba(6,182,212,0.18); --pill-color:#67E8F9;">
                <div class="dh-stat-label">Productos</div>
                <div class="dh-stat-value">{{ $stats['products'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-box"></i> Inventario</span>
                    <a class="dh-link" href="{{ route('products.index') }}">Ver lista <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#8B5CF6; --pill-bg:rgba(139,92,246,0.18); --pill-color:#C4B5FD;">
                <div class="dh-stat-label">Categorías</div>
                <div class="dh-stat-value">{{ $stats['categories'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-sitemap"></i> Organizadas</span>
                    <a class="dh-link" href="{{ route('productscategorys.index') }}">Gestionar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#F59E0B; --pill-bg:rgba(245,158,11,0.18); --pill-color:#FCD34D;">
                <div class="dh-stat-label">Órdenes</div>
                <div class="dh-stat-value">{{ $stats['orders'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-receipt"></i> Ventas</span>
                    <a class="dh-link" href="{{ route('orders.index') }}">Ver órdenes <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#3B82F6; --pill-bg:rgba(59,130,246,0.18); --pill-color:#93C5FD;">
                <div class="dh-stat-label">Facturas</div>
                <div class="dh-stat-value">{{ $stats['invoices'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-file-invoice-dollar"></i> Cobros</span>
                    <a class="dh-link" href="{{ route('invoices.index') }}">Ver facturas <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#10B981; --pill-bg:rgba(16,185,129,0.18); --pill-color:#6EE7B7;">
                <div class="dh-stat-label">Clientes</div>
                <div class="dh-stat-value">{{ $stats['clients'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-users"></i> Activos</span>
                    <a class="dh-link" href="{{ route('clients.index') }}">Gestionar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#EC4899; --pill-bg:rgba(236,72,153,0.18); --pill-color:#F9A8D4;">
                <div class="dh-stat-label">Usuarios</div>
                <div class="dh-stat-value">{{ $stats['users'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-user-shield"></i> Staff</span>
                    <a class="dh-link" href="{{ route('users.index') }}">Ver usuarios <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="dh-card dh-stat" style="--accent:#94A3B8; --pill-bg:rgba(148,163,184,0.18); --pill-color:#CBD5E1;">
                <div class="dh-stat-label">Roles</div>
                <div class="dh-stat-value">{{ $stats['roles'] ?? 0 }}</div>
                <div class="dh-card-footer">
                    <span class="dh-pill"><i class="fa-solid fa-id-card"></i> Permisos</span>
                    <a class="dh-link" href="{{ route('rols.index') }}">Configurar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

        </div>

        {{-- Bottom --}}
        <div class="dh-bottom">

            <div class="dh-card">
                <p class="dh-section-eyebrow">Panel principal</p>
                <div class="dh-section-title">Accesos rápidos</div>
                <div class="dh-section-desc">Accede a las funciones más comunes sin salir del panel principal.</div>
                <div class="dh-quick-grid">
                    <a class="dh-quick-btn" href="{{ route('orders.create') }}"><i class="fa-solid fa-plus"></i> Crear orden</a>
                    <a class="dh-quick-btn" href="{{ route('products.create') }}"><i class="fa-solid fa-circle-plus"></i> Crear producto</a>
                    <a class="dh-quick-btn" href="{{ route('clients.create') }}"><i class="fa-solid fa-user-plus"></i> Nuevo cliente</a>
                    <a class="dh-quick-btn" href="{{ route('productscategorys.create') }}"><i class="fa-solid fa-layer-group"></i> Nueva categoría</a>
                    <a class="dh-quick-btn" href="{{ route('invoices.index') }}"><i class="fa-solid fa-file-invoice-dollar"></i> Revisar facturas</a>
                </div>
            </div>

            <div class="dh-card">
                <p class="dh-section-eyebrow">Notas</p>
                <div class="dh-section-title">profe piedad</div>
                <div class="dh-placeholder-body">
                    <div class="dh-placeholder-icon"><i class="fa-solid fa-clipboard"></i></div>
                    <p class="dh-placeholder-text">todavia nose que colocar aqui :b</p>
                </div>
            </div>

        </div>

    </div>{{-- /body --}}

</div>{{-- /dh --}}

<script>
(function(){
    const canvas = document.getElementById('dh-particles');
    const ctx = canvas.getContext('2d');

    function resize(){
        canvas.width  = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    const dots = Array.from({length: 55}, () => ({
        x:  Math.random() * canvas.width,
        y:  Math.random() * canvas.height,
        r:  Math.random() * 1.6 + 0.4,
        vx: (Math.random() - .5) * .28,
        vy: (Math.random() - .5) * .28,
        a:  Math.random() * .55 + .1,
        da: (Math.random() - .5) * .004
    }));

    function draw(){
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        dots.forEach(d => {
            d.x += d.vx; d.y += d.vy;
            d.a += d.da;
            if (d.a > .65 || d.a < .05) d.da *= -1;
            if (d.x < 0) d.x = canvas.width;
            if (d.x > canvas.width)  d.x = 0;
            if (d.y < 0) d.y = canvas.height;
            if (d.y > canvas.height) d.y = 0;

            ctx.beginPath();
            ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(199,210,254,${d.a})`;
            ctx.fill();
        });

        for (let i = 0; i < dots.length; i++) {
            for (let j = i + 1; j < dots.length; j++) {
                const dx   = dots[i].x - dots[j].x;
                const dy   = dots[i].y - dots[j].y;
                const dist = Math.sqrt(dx*dx + dy*dy);
                if (dist < 100) {
                    ctx.beginPath();
                    ctx.moveTo(dots[i].x, dots[i].y);
                    ctx.lineTo(dots[j].x, dots[j].y);
                    ctx.strokeStyle = `rgba(199,210,254,${.06 * (1 - dist/100)})`;
                    ctx.lineWidth   = .5;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(draw);
    }
    draw();
})();
</script>
@endsection
