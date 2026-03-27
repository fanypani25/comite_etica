<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Comité de Ética - UNCA') }}</title>
        <meta name="description" content="Comité de Ética en Investigación (CEI) de la Universidad Nacional de Caaguazú. Garantizando integridad científica y protección en la investigación.">
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

        <!-- ScrollReveal -->
        <script src="https://unpkg.com/scrollreveal"></script>

        <style>
            :root {
                --primary: #62130e;
                --primary-light: #a51d14;
                --primary-soft: rgba(98, 19, 14, 0.08);
                --secondary: #f8f9fa;
                --text: #1a1a2e;
                --text-muted: #64748b;
                --white: #ffffff;
                --border: #e2e8f0;
                --radius: 20px;
                --shadow: 0 10px 40px rgba(0,0,0,0.08);
                --shadow-hover: 0 20px 50px rgba(98, 19, 14, 0.12);
            }
            * { margin: 0; padding: 0; box-sizing: border-box; }
            html { scroll-behavior: smooth; }
            body { font-family: 'Figtree', sans-serif; background: var(--secondary); color: var(--text); line-height: 1.7; overflow-x: hidden; }

            /* ── Loading ── */
            #loading-overlay {
                position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: white; display: flex; flex-direction: column; justify-content: center; align-items: center;
                z-index: 9999; transition: opacity 0.6s ease, visibility 0.6s;
            }
            #loading-overlay.hidden { opacity: 0; visibility: hidden; }
            .loader-logo { width: 100px; animation: pulse-logo 1.5s infinite ease-in-out; }
            .loader-bar { width: 150px; height: 3px; background: #eee; border-radius: 10px; margin-top: 1.5rem; overflow: hidden; }
            .loader-bar-inner { height: 100%; background: linear-gradient(90deg, var(--primary), var(--primary-light)); border-radius: 10px; animation: loading-bar 1.5s infinite ease-in-out; }
            @keyframes pulse-logo { 0%,100%{transform:scale(1);opacity:.8} 50%{transform:scale(1.05);opacity:1} }
            @keyframes loading-bar { 0%{width:0;margin-left:0} 50%{width:100%;margin-left:0} 100%{width:0;margin-left:100%} }

            /* ── Nav ── */
            nav {
                position: fixed; top: 0; width: 100%;
                background: rgba(255,255,255,0.94); backdrop-filter: blur(16px);
                padding: 0.85rem 5%; display: flex; justify-content: space-between; align-items: center;
                z-index: 1000; box-shadow: 0 1px 20px rgba(0,0,0,0.06); border-bottom: 1px solid var(--border);
            }
            .nav-brand { display: flex; align-items: center; gap: 0.8rem; text-decoration: none; color: var(--primary); font-weight: 800; font-size: 1.15rem; }
            .nav-brand img { height: 38px; }
            .nav-links { display: flex; gap: 0.2rem; }
            .nav-links a {
                display: flex; align-items: center; gap: 0.4rem;
                text-decoration: none; color: var(--text-muted); font-weight: 500; font-size: 0.9rem;
                padding: 0.5rem 0.9rem; border-radius: 8px; transition: all 0.2s;
            }
            .nav-links a:hover { color: var(--primary); background: var(--primary-soft); }
            .nav-links a i[data-lucide] { width: 15px; height: 15px; }
            .nav-auth { display: flex; gap: 1rem; align-items: center; }

            /* ── Hero ── */
            .hero {
                min-height: 100vh; display: flex; align-items: center;
                padding: 120px 5% 80px; position: relative; overflow: hidden;
                background: linear-gradient(145deg, #fff 0%, #faf0ef 50%, #f8f9fa 100%);
            }
            .hero-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; max-width: 1200px; margin: 0 auto; width: 100%; }
            .hero-badge {
                display: inline-flex; align-items: center; gap: 0.5rem;
                background: var(--primary-soft); color: var(--primary); border: 1px solid rgba(98,19,14,0.2);
                padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600;
                margin-bottom: 1.5rem; letter-spacing: 0.5px;
            }
            .hero-badge i[data-lucide] { width: 14px; height: 14px; }
            .hero-title { font-size: 3.8rem; font-weight: 800; color: var(--primary); line-height: 1.05; margin-bottom: 1.2rem; }
            .hero-title span { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
            .hero-subtitle { font-size: 1.15rem; color: var(--text-muted); margin-bottom: 2rem; max-width: 480px; }
            .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
            .hero-stats { display: flex; gap: 2.5rem; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border); }
            .hero-stat-num { font-size: 2rem; font-weight: 800; color: var(--primary); }
            .hero-stat-label { font-size: 0.85rem; color: var(--text-muted); }
            .hero-visual { display: flex; justify-content: center; align-items: center; }
            .hero-graphic {
                width: 100%; max-width: 480px; aspect-ratio: 1;
                background: linear-gradient(135deg, var(--primary) 0%, #8b1a15 50%, #4a0d0a 100%);
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; 
                display: flex; align-items: center; justify-content: center;
                position: relative; animation: morph 8s ease-in-out infinite;
                box-shadow: 0 30px 80px rgba(98,19,14,0.25);
            }
            @keyframes morph {
                0%,100%{border-radius:40% 60% 70% 30%/40% 50% 60% 50%}
                25%{border-radius:60% 40% 30% 70%/60% 30% 70% 40%}
                50%{border-radius:30% 60% 70% 40%/50% 60% 30% 60%}
                75%{border-radius:60% 40% 50% 30%/30% 60% 40% 70%}
            }
            .hero-icon-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; padding: 2.5rem; }
            .hero-icon-item {
                background: rgba(255,255,255,0.15); backdrop-filter: blur(10px);
                border-radius: 16px; padding: 1.2rem; text-align: center; color: white;
                transition: transform 0.3s; border: 1px solid rgba(255,255,255,0.2);
            }
            .hero-icon-item:hover { transform: scale(1.05); }
            .hero-icon-item i[data-lucide] { width: 28px; height: 28px; margin-bottom: 0.5rem; }
            .hero-icon-item span { display: block; font-size: 0.75rem; font-weight: 600; opacity: 0.9; }

            /* Floating bubbles */
            .bubble { position: absolute; border-radius: 50%; background: var(--primary-soft); animation: float 10s infinite ease-in-out; pointer-events: none; }
            .bubble-1 { width: 200px; height: 200px; top: 10%; right: -50px; animation-delay: 0s; }
            .bubble-2 { width: 120px; height: 120px; bottom: 15%; left: 5%; animation-delay: 3s; }
            .bubble-3 { width: 80px; height: 80px; top: 40%; left: 2%; animation-delay: 6s; }
            @keyframes float { 0%,100%{transform:translateY(0) rotate(0)} 50%{transform:translateY(-25px) rotate(5deg)} }

            /* ── Features Strip ── */
            .features-strip {
                background: var(--primary); color: white;
                display: flex; justify-content: center; gap: 0; overflow: hidden;
            }
            .feature-item {
                flex: 1; min-width: 200px; padding: 2rem 1.5rem; text-align: center;
                border-right: 1px solid rgba(255,255,255,0.1); transition: background 0.3s;
            }
            .feature-item:last-child { border-right: none; }
            .feature-item:hover { background: rgba(255,255,255,0.08); }
            .feature-item i[data-lucide] { width: 30px; height: 30px; margin-bottom: 0.8rem; display: block; margin-left: auto; margin-right: auto; }
            .feature-item h4 { font-size: 0.95rem; font-weight: 700; margin-bottom: 0.3rem; }
            .feature-item p { font-size: 0.8rem; opacity: 0.75; }

            /* ── Sections ── */
            section { padding: 90px 8%; }
            .section-tag {
                display: inline-flex; align-items: center; gap: 0.4rem;
                color: var(--primary-light); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;
                font-size: 0.75rem; margin-bottom: 0.8rem;
                background: var(--primary-soft); padding: 0.3rem 0.8rem; border-radius: 50px;
            }
            .section-tag i[data-lucide] { width: 13px; height: 13px; }
            .section-title { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; color: var(--text); }
            .section-title span { color: var(--primary); }
            .section-lead { font-size: 1.1rem; color: var(--text-muted); max-width: 650px; margin-bottom: 3rem; }
            .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }

            /* Cards */
            .card {
                background: var(--white); padding: 2rem; border-radius: var(--radius);
                box-shadow: var(--shadow); transition: all 0.3s;
                border: 1px solid var(--border);
            }
            .card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); border-color: rgba(98,19,14,0.15); }
            .card-icon {
                width: 52px; height: 52px; border-radius: 14px;
                background: var(--primary-soft); display: flex; align-items: center; justify-content: center;
                margin-bottom: 1.2rem; color: var(--primary);
            }
            .card-icon i[data-lucide] { width: 26px; height: 26px; }

            /* Member cards */
            .member-card { background: var(--white); border-radius: 16px; padding: 1.5rem; box-shadow: var(--shadow); border: 1px solid var(--border); transition: all 0.3s; position: relative; overflow: hidden; }
            .member-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--primary); }
            .member-card.president::before { background: linear-gradient(180deg, #62130e, #a51d14); width: 5px; }
            .member-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); }
            .member-avatar {
                width: 48px; height: 48px; border-radius: 50%; background: var(--primary-soft);
                display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; color: var(--primary);
            }
            .member-avatar i[data-lucide] { width: 24px; height: 24px; }
            .member-role { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-light); margin-bottom: 0.4rem; }
            .member-name { font-size: 1.05rem; font-weight: 700; margin-bottom: 0.3rem; color: var(--text); }
            .member-area { font-size: 0.85rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.4rem; }
            .member-area i[data-lucide] { width: 13px; height: 13px; flex-shrink: 0; }
            .member-pending { opacity: 0.5; border-style: dashed; }
            .member-pending::before { background: #ccc; }

            /* Download cards */
            .download-card { background: var(--white); border-radius: var(--radius); padding: 2.5rem 2rem; text-align: center; box-shadow: var(--shadow); border: 1px solid var(--border); transition: all 0.3s; }
            .download-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-hover); }
            .download-icon { width: 80px; height: 80px; border-radius: 20px; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; }
            .download-icon.blue { background: #e8f4fd; color: #2563eb; }
            .download-icon.red  { background: #fde8e8; color: var(--primary); }
            .download-icon i[data-lucide] { width: 40px; height: 40px; }

            /* Requisitos list */
            .req-list { list-style: none; padding: 0; }
            .req-list li { display: flex; align-items: flex-start; gap: 1rem; padding: 1.2rem 0; border-bottom: 1px solid var(--border); }
            .req-list li:last-child { border-bottom: none; }
            .req-num { width: 36px; height: 36px; border-radius: 50%; background: var(--primary-soft); color: var(--primary); font-weight: 800; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
            .req-text { font-size: 1rem; color: var(--text-muted); }

            /* Normativa */
            .norm-item { display: flex; gap: 1.5rem; padding: 1.5rem 0; border-bottom: 1px solid var(--border); align-items: flex-start; }
            .norm-item:last-child { border-bottom: none; }
            .norm-icon { width: 44px; height: 44px; border-radius: 12px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
            .norm-icon i[data-lucide] { width: 22px; height: 22px; }
            .norm-title { font-weight: 700; margin-bottom: 0.3rem; }
            .norm-desc { font-size: 0.9rem; color: var(--text-muted); }

            /* Contact */
            .contact-section { background: linear-gradient(135deg, var(--primary) 0%, #3a0b08 100%); color: white; }
            .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; }
            .contact-card { background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); border-radius: 16px; padding: 1.8rem; text-align: center; border: 1px solid rgba(255,255,255,0.12); transition: all 0.3s; }
            .contact-card:hover { background: rgba(255,255,255,0.14); transform: translateY(-4px); }
            .contact-card i[data-lucide] { width: 32px; height: 32px; margin-bottom: 1rem; display: block; margin-left: auto; margin-right: auto; opacity: 0.9; }
            .contact-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; opacity: 0.65; margin-bottom: 0.4rem; }
            .contact-value { font-size: 1.05rem; font-weight: 600; }

            /* Buttons */
            .btn { display: inline-flex; align-items: center; gap: 0.6rem; padding: 13px 26px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer; font-size: 0.95rem; }
            .btn i[data-lucide] { width: 18px; height: 18px; }
            .btn-primary { background: var(--primary); color: white; box-shadow: 0 5px 20px rgba(98,19,14,0.2); }
            .btn-primary:hover { background: var(--primary-light); transform: translateY(-2px); box-shadow: 0 10px 25px rgba(98,19,14,0.3); }
            .btn-outline { background: transparent; color: var(--primary); border: 2px solid var(--primary); }
            .btn-outline:hover { background: var(--primary); color: white; transform: translateY(-2px); }
            .btn-white { background: white; color: var(--primary); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
            .btn-white:hover { background: #f8f8f8; transform: translateY(-2px); }

            /* Footer */
            footer { background: #0f0f0f; color: white; padding: 60px 8% 30px; }
            .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 4rem; margin-bottom: 3rem; }
            .footer-brand { display: flex; align-items: center; gap: 0.8rem; margin-bottom: 1rem; color: white; text-decoration: none; font-weight: 700; }
            .footer-brand img { height: 35px; opacity: 0.9; }
            .footer-desc { color: #777; font-size: 0.9rem; line-height: 1.7; }
            .footer-title { font-weight: 700; margin-bottom: 1.2rem; color: #eee; }
            .footer-links { list-style: none; }
            .footer-links li { margin-bottom: 0.7rem; }
            .footer-links a { color: #666; text-decoration: none; font-size: 0.9rem; transition: color 0.3s; display: flex; align-items: center; gap: 0.4rem; }
            .footer-links a:hover { color: white; }
            .footer-links a i[data-lucide] { width: 13px; height: 13px; }
            .footer-bottom { border-top: 1px solid #222; padding-top: 1.5rem; text-align: center; color: #444; font-size: 0.82rem; }

            /* Responsive */
            @media (max-width: 992px) {
                .hero-inner, .grid-2 { grid-template-columns: 1fr; gap: 2.5rem; }
                .hero-visual { order: -1; }
                .hero-graphic { max-width: 280px; aspect-ratio: 1; }
                .hero-title { font-size: 2.8rem; }
                .nav-links { display: none; }
                .features-strip { flex-wrap: wrap; }
                .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
                section { padding: 60px 6%; }
            }
        </style>
    </head>
    <body>

        <!-- Loading Overlay -->
        <div id="loading-overlay">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UNCA" class="loader-logo">
            <div class="loader-bar"><div class="loader-bar-inner"></div></div>
            <p style="margin-top: 1rem; color: var(--primary); font-weight: 600; font-size: 0.85rem; letter-spacing: 2px;">CARGANDO...</p>
        </div>

        <!-- Navigation -->
        <nav>
            <a href="#inicio" class="nav-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo UNCA">
                <span>CEI · UNCA</span>
            </a>
            <div class="nav-links">
                <a href="#quienes-somos"><i data-lucide="users"></i> Quiénes Somos</a>
                <a href="#miembros"><i data-lucide="shield-check"></i> Miembros</a>
                <a href="{{ url('/protocolos-aprobados') }}"><i data-lucide="check-circle"></i> Protocolos Aprobados</a>
                <a href="#documentos"><i data-lucide="download"></i> Documentos</a>
                <a href="#normativa"><i data-lucide="scale"></i> Normativa</a>
                <a href="#contacto"><i data-lucide="mail"></i> Contacto</a>
            </div>
            <div class="nav-auth">
                @auth
                    <a href="{{ url('/admin') }}" class="btn btn-primary"><i data-lucide="layout-dashboard"></i> Mi Panel</a>
                @else
                    <a href="{{ route('filament.admin.auth.login') }}" class="btn btn-outline"><i data-lucide="log-in"></i> Ingresar</a>
                    <a href="{{ route('filament.admin.auth.register') }}" class="btn btn-primary"><i data-lucide="user-plus"></i> Registrarse</a>
                @endauth
            </div>
        </nav>

        <!-- Hero -->
        <section id="inicio" class="hero">
            <div class="bubble bubble-1"></div>
            <div class="bubble bubble-2"></div>
            <div class="bubble bubble-3"></div>
            <div class="hero-inner">
                <div>
                    <div class="hero-badge">
                        <i data-lucide="award"></i>
                        Rectorado · Universidad Nacional de Caaguazú
                    </div>
                    <h1 class="hero-title">
                        Comité de<br><span>Ética en</span><br>Investigación
                    </h1>
                    <p class="hero-subtitle">Evaluamos los aspectos éticos, científicos y regulatorios de estudios de investigación multidisciplinarios para proteger a las personas, animales y el entorno natural.</p>
                    <div class="hero-actions">
                        <a href="{{ route('filament.admin.auth.register') }}" class="btn btn-primary"><i data-lucide="user-plus"></i> Registrarse ahora</a>
                        <a href="#quienes-somos" class="btn btn-outline"><i data-lucide="info"></i> Quiénes Somos</a>
                    </div>
                    <div class="hero-stats">
                        <div>
                            <div class="hero-stat-num">10+</div>
                            <div class="hero-stat-label">Miembros Activos</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">CEI</div>
                            <div class="hero-stat-label">Organismo Autónomo</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">2024</div>
                            <div class="hero-stat-label">Reglamento V3</div>
                        </div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-graphic">
                        <div class="hero-icon-grid">
                            <div class="hero-icon-item">
                                <i data-lucide="flask-conical"></i>
                                <span>Ciencia</span>
                            </div>
                            <div class="hero-icon-item">
                                <i data-lucide="heart-handshake"></i>
                                <span>Ética</span>
                            </div>
                            <div class="hero-icon-item">
                                <i data-lucide="leaf"></i>
                                <span>Medio Ambiente</span>
                            </div>
                            <div class="hero-icon-item">
                                <i data-lucide="scale"></i>
                                <span>Regulación</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Strip -->
        <div class="features-strip">
            <div class="feature-item">
                <i data-lucide="shield-check"></i>
                <h4>Evaluación Ética</h4>
                <p>Revisión interdisciplinaria rigurosa</p>
            </div>
            <div class="feature-item">
                <i data-lucide="users"></i>
                <h4>Equipo Experto</h4>
                <p>Especialistas de múltiples áreas</p>
            </div>
            <div class="feature-item">
                <i data-lucide="clock"></i>
                <h4>Proceso Ágil</h4>
                <p>Respuesta dentro de los plazos reglamentarios</p>
            </div>
            <div class="feature-item">
                <i data-lucide="file-text"></i>
                <h4>Marco Normativo</h4>
                <p>Alineado al Reglamento de Ética V3</p>
            </div>
        </div>

        <!-- Quiénes Somos -->
        <section id="quienes-somos">
            <div class="grid-2">
                <div>
                    <div class="section-tag"><i data-lucide="info"></i> Sobre el Comité</div>
                    <h2 class="section-title">Quiénes <span>Somos</span></h2>
                    <p class="section-lead">El CEI del Rectorado de la Universidad Nacional de Caaguazú es un organismo interdisciplinario y autónomo que evalúa los aspectos éticos, científicos y regulatorios de estudios de investigación multidisciplinarios.</p>
                    <p style="color: var(--text-muted); font-size: 1.05rem;">Su misión es garantizar la protección a las personas, animales, recursos naturales y el manejo responsable de materiales biológicos de los estudios de investigación.</p>
                </div>
                <div style="display: flex; flex-direction: column; gap: 1.2rem;">
                    <div class="card">
                        <div class="card-icon"><i data-lucide="target"></i></div>
                        <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Nuestra Misión</h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">Garantizar la protección de todos los sujetos y elementos involucrados en la investigación científica, bajo principios éticos y legales.</p>
                    </div>
                    <div class="card">
                        <div class="card-icon"><i data-lucide="eye"></i></div>
                        <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Nuestra Visión</h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">Ser referente nacional en vigilancia ética de la producción científica, asegurando que cada avance respete la integridad de la vida.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Miembros -->
        <section id="miembros" style="background: white;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <div class="section-tag"><i data-lucide="users"></i> Equipo Interdisciplinario</div>
                <h2 class="section-title">Miembros del <span>Comité (CEI)</span></h2>
                <p class="section-lead">Un equipo diverso de expertos que garantiza una evaluación integral de cada protocolo de investigación.</p>

                <!-- Row 1: Presidente + Coordinador (centrados) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.4rem; margin-bottom: 1.4rem;">

                    <div class="member-card president" style="text-align: center;">
                        <div class="member-avatar" style="background: #fde8e8; color: var(--primary); margin: 0 auto 1rem;"><i data-lucide="crown"></i></div>
                        <div class="member-role">Presidente</div>
                        <div class="member-name">Dra. Cristel Kennedy</div>
                        <div class="member-area" style="justify-content: center;"><i data-lucide="microscope"></i> Ciencias Médicas · Ciencias de la Salud</div>
                    </div>

                    <div class="member-card" style="text-align: center;">
                        <div class="member-avatar" style="background: #e8f4fd; color: #2563eb; margin: 0 auto 1rem;"><i data-lucide="git-branch"></i></div>
                        <div class="member-role">Coordinador</div>
                        <div class="member-name">Dr. Jorge Escobar</div>
                        <div class="member-area" style="justify-content: center;"><i data-lucide="stethoscope"></i> Ciencias Médicas · Medicina Clínica</div>
                    </div>
                </div>

                <!-- Row 2+: Remaining members -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 1.4rem;">

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="flask-conical"></i></div>
                        <div class="member-role">Miembro Investigador Externo</div>
                        <div class="member-name">Dra. Natalie Weiler</div>
                        <div class="member-area"><i data-lucide="dna"></i> Ciencias Biológicas · Bioquímica y Biología Molecular</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="sprout"></i></div>
                        <div class="member-role">Miembro Investigador Externo</div>
                        <div class="member-name">Ing. Andrea Arrua</div>
                        <div class="member-area"><i data-lucide="leaf"></i> Ciencias Agrícolas · Biotecnología Agropecuaria</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="trees"></i></div>
                        <div class="member-role">Miembro Investigador UNCA</div>
                        <div class="member-name">Ing. Carlos Javier Villalba</div>
                        <div class="member-area"><i data-lucide="tractor"></i> Ciencias Agrícolas · Agricultura, Silvicultura y Pesca</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="heart-pulse"></i></div>
                        <div class="member-role">Miembro Investigador UNCA</div>
                        <div class="member-name">Dra. Jazmín Servín</div>
                        <div class="member-area"><i data-lucide="microscope"></i> Ciencias Médicas · Ciencias de la Salud</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="brain"></i></div>
                        <div class="member-role">Miembro de Comunidad</div>
                        <div class="member-name">Psi. Raquel Ortiz</div>
                        <div class="member-area"><i data-lucide="users"></i> Ciencias Sociales · Psicología</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="user"></i></div>
                        <div class="member-role">Miembro de Comunidad</div>
                        <div class="member-name">Lic. Diana Agüero</div>
                        <div class="member-area"><i data-lucide="heart"></i> Ciencias Médicas · Ciencias de la Salud</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="gavel"></i></div>
                        <div class="member-role">Abogado</div>
                        <div class="member-name">Antonio Cardozo</div>
                        <div class="member-area"><i data-lucide="scale"></i> Ciencias Sociales · Leyes</div>
                    </div>

                    <div class="member-card">
                        <div class="member-avatar"><i data-lucide="gavel"></i></div>
                        <div class="member-role">Abogado</div>
                        <div class="member-name">Blas Galeano</div>
                        <div class="member-area"><i data-lucide="scale"></i> Ciencias Sociales · Leyes</div>
                    </div>

                    <div class="member-card member-pending">
                        <div class="member-avatar" style="background: #f5f5f5; color: #bbb;"><i data-lucide="user-plus"></i></div>
                        <div class="member-role">Secretario</div>
                        <div class="member-name" style="color: #bbb;">Pendiente de designación</div>
                        <div class="member-area" style="color: #ccc;"><i data-lucide="clock"></i> Por definir</div>
                    </div>

                </div>
            </div>
        </section>



        <!-- Descargas -->

        <section id="documentos">
            <div class="section-tag"><i data-lucide="folder-open"></i> Gestión de Protocolos</div>
            <h2 class="section-title">Formularios y <span>Documentos</span></h2>
            <p class="section-lead">Descargue los documentos oficiales necesarios para iniciar su proceso de evaluación ante el CEI.</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                <div class="download-card">
                    <div class="download-icon red"><i data-lucide="file-text"></i></div>
                    <h3 style="margin-bottom: 0.8rem; font-size: 1.2rem;">Formulario de Solicitud</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.8rem; font-size: 0.95rem;">Formulario base (Anexo II) para iniciar su solicitud ante el Comité de Ética en Investigación.</p>
                    <a href="{{ asset('archivos/formulario_solicitud.docx') }}" class="btn btn-primary"><i data-lucide="download"></i> Descargar .DOCX</a>
                </div>
                <div class="download-card">
                    <div class="download-icon" style="background: #e9f7ef; color: #1e8449;"><i data-lucide="external-link"></i></div>
                    <h3 style="margin-bottom: 0.8rem; font-size: 1.2rem;">CVpy</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.8rem; font-size: 0.95rem;">Plataforma estandarizada de currículum vitae requerida para investigadores de CONACYT.</p>
                    <a href="https://cv.conacyt.gov.py" target="_blank" class="btn btn-outline" style="border-color: #1e8449; color: #1e8449;"><i data-lucide="external-link"></i> Acceder a CVpy</a>
                </div>

                <div class="download-card">
                    <div class="download-icon blue"><i data-lucide="book-open"></i></div>
                    <h3 style="margin-bottom: 0.8rem; font-size: 1.2rem;">Formato de Protocolo</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.8rem; font-size: 0.95rem;">Guía oficial para la estructura del protocolo de investigación según las normativas del CEI-UNCA.</p>
                    <a href="{{ asset('archivos/formato_protocolo.docx') }}" class="btn btn-outline"><i data-lucide="download"></i> Descargar Guía</a>
                </div>
            </div>
        </section>

        <!-- Requisitos -->
        <section id="requisitos" style="background: white;">
            <div class="grid-2">
                <div>
                    <div class="section-tag"><i data-lucide="list-checks"></i> ¿Cómo enviar?</div>
                    <h2 class="section-title">Requisitos de <span>Envío</span></h2>
                    <p class="section-lead">Para someter su protocolo al CEI, asegúrese de adjuntar los siguientes documentos.</p>
                    <ul class="req-list">
                        <li>
                            <div class="req-num">01</div>
                            <div class="req-text">Carta de solicitud firmada por el investigador principal.</div>
                        </li>
                        <li>
                            <div class="req-num">02</div>
                            <div class="req-text">Protocolo de investigación completo según el formato oficial.</div>
                        </li>
                        <li>
                            <div class="req-num">03</div>
                            <div class="req-text">Consentimiento informado de los participantes (si aplica).</div>
                        </li>
                        <li>
                            <div class="req-num">04</div>
                            <div class="req-text">CV resumido de todos los investigadores del equipo.</div>
                        </li>
                        <li>
                            <div class="req-num">05</div>
                            <div class="req-text">Comprobante de pago de aranceles (si corresponde).</div>
                        </li>
                    </ul>
                </div>
                <div style="display: flex; flex-direction: column; gap: 1.2rem;">
                    <div class="card">
                        <div class="card-icon"><i data-lucide="clock"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Plazo de Respuesta</h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">El CEI cuenta con un plazo reglamentario para emitir su dictamen evaluativo una vez recibidos todos los documentos.</p>
                    </div>
                    <div class="card">
                        <div class="card-icon"><i data-lucide="send"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Envío de Documentos</h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem;">Puede enviar su solicitud de forma presencial en el Rectorado o a través del sistema en línea disponible en esta plataforma.</p>
                        @guest
                            <a href="{{ route('filament.admin.auth.login') }}" class="btn btn-primary" style="margin-top:1rem;"><i data-lucide="log-in"></i> Acceder al Sistema</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <!-- Normativa -->
        <section id="normativa">
            <div class="grid-2">
                <div>
                    <div class="section-tag"><i data-lucide="book"></i> Base Legal</div>
                    <h2 class="section-title">Marco <span>Normativo</span></h2>
                    <p class="section-lead">El CEI-UNCA opera bajo un conjunto de marcos éticos y regulatorios nacionales e internacionales que garantizan la integridad de la investigación.</p>
                </div>
                <div>
                    <div class="norm-item">
                        <div class="norm-icon"><i data-lucide="scroll-text"></i></div>
                        <div>
                            <div class="norm-title">Reglamento de Ética de Investigación (Versión 3)</div>
                            <div class="norm-desc">Marco principal que regula el funcionamiento del CEI, los roles de sus miembros y el proceso de evaluación de protocolos.</div>
                        </div>
                    </div>
                    <div class="norm-item">
                        <div class="norm-icon"><i data-lucide="globe"></i></div>
                        <div>
                            <div class="norm-title">Declaración de Helsinki</div>
                            <div class="norm-desc">Principios éticos para la investigación médica que involucra seres humanos, adoptados por la Asociación Médica Mundial.</div>
                        </div>
                    </div>
                    <div class="norm-item">
                        <div class="norm-icon"><i data-lucide="landmark"></i></div>
                        <div>
                            <div class="norm-title">Normativa Nacional (MIC/MSPBS)</div>
                            <div class="norm-desc">Regulaciones del Ministerio de Salud Pública y el Ministerio de Industria y Comercio de Paraguay aplicables a la investigación con sujetos.</div>
                        </div>
                    </div>
                    <div class="norm-item">
                        <div class="norm-icon"><i data-lucide="shield"></i></div>
                        <div>
                            <div class="norm-title">Reglamento General de la UNCA</div>
                            <div class="norm-desc">Marco institucional de la Universidad que respalda la autonomía y funciones del Comité de Ética en Investigación.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contacto -->
        <section id="contacto" class="contact-section">
            <div style="text-align: center; margin-bottom: 3rem;">
                <div class="section-tag" style="background: rgba(255,255,255,0.15); color: white; justify-content: center; display: inline-flex;"><i data-lucide="phone"></i> Comunícate con nosotros</div>
                <h2 class="section-title" style="color: white; margin-top: 1rem;">Contacto</h2>
                <p style="color: rgba(255,255,255,0.7); font-size: 1.1rem; max-width: 500px; margin: 0 auto;">¿Tienes dudas sobre el proceso de evaluación? Nuestro equipo está disponible para orientarte.</p>
            </div>
            <div class="contact-grid" style="max-width: 900px; margin: 0 auto;">
                <div class="contact-card">
                    <i data-lucide="mail"></i>
                    <div class="contact-label">Correo CEI</div>
                    <div class="contact-value">etica@unca.edu.py</div>
                </div>
                <div class="contact-card">
                    <i data-lucide="phone"></i>
                    <div class="contact-label">Central Telefónica</div>
                    <div class="contact-value">(0521) 204666</div>
                </div>
                <div class="contact-card">
                    <i data-lucide="map-pin"></i>
                    <div class="contact-label">Ubicación Rectorado</div>
                    <div class="contact-value">Jaime San Just esq. Tuyutí,<br>Coronel Oviedo, Paraguay</div>
                </div>
                <div class="contact-card">
                    <i data-lucide="at-sign"></i>
                    <div class="contact-label">Correo General UNCA</div>
                    <div class="contact-value">info@unca.edu.py</div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="footer-grid">
                <div>
                    <a href="#inicio" class="footer-brand">
                        <img src="{{ asset('images/logo.png') }}" alt="CEI UNCA">
                        <span>CEI · UNCA</span>
                    </a>
                    <p class="footer-desc">Comité de Ética en Investigación del Rectorado de la Universidad Nacional de Caaguazú. Evaluando con rigor e integridad la investigación científica institucional.</p>
                </div>
                <div>
                    <div class="footer-title">Navegación</div>
                    <ul class="footer-links">
                        <li><a href="#quienes-somos"><i data-lucide="info"></i> Quiénes Somos</a></li>
                        <li><a href="#miembros"><i data-lucide="users"></i> Miembros</a></li>
                        <li><a href="#documentos"><i data-lucide="download"></i> Documentos</a></li>
                        <li><a href="#normativa"><i data-lucide="book"></i> Normativa</a></li>
                        <li><a href="#contacto"><i data-lucide="mail"></i> Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-title">Sistema</div>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ url('/admin') }}"><i data-lucide="layout-dashboard"></i> Mi Panel</a></li>
                        @else
                            <li><a href="{{ route('filament.admin.auth.login') }}"><i data-lucide="log-in"></i> Iniciar Sesión</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} Universidad Nacional de Caaguazú. Todos los derechos reservados.
            </div>
        </footer>

        <script>
            // Initialize Lucide icons
            lucide.createIcons();

            // Loading overlay
            window.addEventListener('load', () => {
                const overlay = document.getElementById('loading-overlay');
                setTimeout(() => overlay.classList.add('hidden'), 1200);
            });

            // ScrollReveal animations
            const sr = ScrollReveal({ distance: '30px', duration: 800, easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)' });
            sr.reveal('.section-tag', { origin: 'bottom', delay: 100 });
            sr.reveal('.section-title', { origin: 'bottom', delay: 200 });
            sr.reveal('.section-lead', { origin: 'bottom', delay: 300 });
            sr.reveal('.card', { origin: 'bottom', delay: 200, interval: 150 });
            sr.reveal('.member-card', { origin: 'bottom', delay: 100, interval: 80 });
            sr.reveal('.download-card', { origin: 'bottom', delay: 200, interval: 150 });
            sr.reveal('.contact-card', { origin: 'bottom', delay: 100, interval: 120 });
            sr.reveal('.feature-item', { origin: 'bottom', delay: 100, interval: 100 });
            sr.reveal('.norm-item', { origin: 'left', delay: 100, interval: 100 });
            sr.reveal('.req-list li', { origin: 'left', delay: 100, interval: 80 });
            sr.reveal('.hero-inner > *', { origin: 'bottom', delay: 200, interval: 200 });
        </script>
    </body>
</html>
