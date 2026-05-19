<!DOCTYPE html>
<html lang="es">
<head>
    @include('layouts.head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f3f5ff 0%, #e7ecff 100%);
            font-family: 'Instrument Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        /* ══ NAV ══════════════════════════════════════ */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: linear-gradient(135deg, #1E1B4B 0%, #312E81 35%, #4338CA 68%, #4F46E5 100%);
            padding: 0;
            box-shadow: 0 8px 32px rgba(15, 23, 42, 0.28);
            overflow: hidden;
        }

        /* Cuadrícula de puntos */
        nav::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.07) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
            z-index: 0;
        }

        /* Luces de ambiente */
        .nav-glow {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }
        .nav-glow-a {
            width: 320px; height: 320px;
            top: -140px; right: 80px;
            background: radial-gradient(circle, rgba(139,92,246,0.5) 0%, transparent 70%);
            animation: nav-pulse-a 8s ease-in-out infinite;
        }
        .nav-glow-b {
            width: 240px; height: 240px;
            top: -100px; left: 35%;
            background: radial-gradient(circle, rgba(99,102,241,0.4) 0%, transparent 70%);
            animation: nav-pulse-b 10s ease-in-out infinite;
        }
        .nav-glow-c {
            width: 180px; height: 180px;
            top: -80px; left: 10%;
            background: radial-gradient(circle, rgba(167,139,250,0.3) 0%, transparent 70%);
            animation: nav-pulse-c 6s ease-in-out infinite;
        }

        @keyframes nav-pulse-a {
            0%, 100% { transform: scale(1) translate(0,0); opacity: .9; }
            50%       { transform: scale(1.15) translate(-15px, 8px); opacity: .6; }
        }
        @keyframes nav-pulse-b {
            0%, 100% { transform: scale(1) translate(0,0); opacity: .8; }
            50%       { transform: scale(1.2) translate(12px, -10px); opacity: .5; }
        }
        @keyframes nav-pulse-c {
            0%, 100% { transform: scale(1); opacity: .7; }
            50%       { transform: scale(1.3); opacity: .4; }
        }

        /* Canvas de partículas */
        #nav-particles {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }

        /* Contenido del nav por encima de todo */
        nav .nav-container {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 28px;
        }

        /* Brand */
        nav .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            color: #a5b4fc;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        nav .brand:hover { opacity: 0.85; }
        nav .brand span {
            color: #fff;
            font-weight: 800;
        }

        /* Cápsula de links */
        nav .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 6px 8px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Links individuales */
        nav a,
        nav button[type="submit"] {
            color: rgba(199,210,254,0.85);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 10px;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Instrument Sans', sans-serif;
            white-space: nowrap;
        }
        nav a:hover,
        nav button[type="submit"]:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        nav a i, nav button i {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        /* Botón cerrar sesión */
        nav .btn-logout {
            color: #fca5a5 !important;
            background: rgba(220,38,38,0.15) !important;
            border: 1px solid rgba(220,38,38,0.3) !important;
            border-radius: 10px;
            padding: 7px 13px;
            font-weight: 700;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Instrument Sans', sans-serif;
            box-shadow: 0 2px 10px rgba(220,38,38,0.15);
        }
        nav .btn-logout:hover {
            background: rgba(220,38,38,0.28) !important;
            color: #fecaca !important;
            border-color: rgba(220,38,38,0.5) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(220,38,38,0.25);
        }

        /* ══ RESTO DE ESTILOS ════════════════════════ */
        .content-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.10);
            padding: 30px;
            margin: 40px auto;
            max-width: 1200px;
            width: 92%;
        }
        h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 18px;
            color: #0f172a;
        }
        .subtitle {
            color: #475569;
            margin-bottom: 24px;
            font-size: 1rem;
        }
        .btn-primary {
            background-color: #2563eb;
            color: white !important;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.28);
            transition: background-color 0.2s, transform 0.1s, box-shadow 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
        }
        .btn-primary:active { transform: translateY(0); }
        .grid { display: grid; gap: 18px; }
        .grid-cols-3 { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .card {
            background: linear-gradient(145deg, #ffffff, #f8fbff);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
            transition: transform 0.15s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            border-color: #cbd5e1;
        }
        .card .label { font-size: 0.9rem; color: #475569; margin-bottom: 6px; }
        .card .value { font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .card-actions { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .secondary-link {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .secondary-link:hover { color: #1d4ed8; }
        .section-title { font-weight: 800; font-size: 1.25rem; color: #0f172a; margin-bottom: 12px; }
        .section-description { color: #475569; margin-bottom: 20px; }
    </style>
</head>

<body>

    <nav>
        {{-- Glows de ambiente --}}
        <div class="nav-glow nav-glow-a"></div>
        <div class="nav-glow nav-glow-b"></div>
        <div class="nav-glow nav-glow-c"></div>

        {{-- Canvas de partículas --}}
        <canvas id="nav-particles"></canvas>

        <div class="nav-container">
            <a class="brand" href="{{ url('/') }}">
                <i class="bi bi-shop-window"></i>
                <span>POS</span>Vista
            </a>

            <div class="nav-links">
                <a href="{{ url('/') }}"><i class="fa-solid fa-house"></i>Inicio</a>
                <a href="{{ route('orders.index') }}"><i class="fa-solid fa-receipt"></i>Órdenes</a>
                <a href="{{ route('invoices.index') }}"><i class="fa-solid fa-file-invoice-dollar"></i>Facturas</a>
                <a href="{{ route('products.index') }}"><i class="fa-solid fa-box"></i>Productos</a>
                <a href="{{ route('productscategorys.index') }}"><i class="fa-solid fa-sitemap"></i>Categorías</a>
                <a href="{{ route('clients.index') }}"><i class="fa-solid fa-users"></i>Clientes</a>
                <a href="{{ route('users.index') }}"><i class="fa-solid fa-user"></i>Usuarios</a>
                <a href="{{ route('rols.index') }}"><i class="fa-solid fa-id-card"></i>Roles</a>

                <form method="POST" action="{{ route('account.logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="content-box">
        @yield('content')
    </div>

    <script>
    (function(){
        const canvas = document.getElementById('nav-particles');
        const ctx = canvas.getContext('2d');

        function resize(){
            canvas.width  = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        const dots = Array.from({length: 35}, () => ({
            x:  Math.random() * canvas.width,
            y:  Math.random() * canvas.height,
            r:  Math.random() * 1.4 + 0.3,
            vx: (Math.random() - .5) * .22,
            vy: (Math.random() - .5) * .22,
            a:  Math.random() * .5 + .1,
            da: (Math.random() - .5) * .003
        }));

        function draw(){
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            dots.forEach(d => {
                d.x += d.vx; d.y += d.vy;
                d.a += d.da;
                if (d.a > .6 || d.a < .05) d.da *= -1;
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
                    if (dist < 90) {
                        ctx.beginPath();
                        ctx.moveTo(dots[i].x, dots[i].y);
                        ctx.lineTo(dots[j].x, dots[j].y);
                        ctx.strokeStyle = `rgba(199,210,254,${.055 * (1 - dist/90)})`;
                        ctx.lineWidth = .5;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(draw);
        }
        draw();
    })();
    </script>

</body>
</html>
