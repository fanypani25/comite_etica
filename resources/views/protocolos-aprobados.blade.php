<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Protocolos Aprobados - {{ config('app.name', 'Comité de Ética - UNCA') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <style>
        :root {
            --primary: #62130e;
            --primary-light: #a51d14;
            --primary-soft: rgba(98, 19, 14, 0.08);
            --secondary: #f8f9fa;
            --text: #1a1a2e;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius: 20px;
            --shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Figtree', sans-serif; background: var(--secondary); color: var(--text); line-height: 1.7; }
        
        /* ── Nav ── */
        nav {
            position: sticky; top: 0; width: 100%;
            background: rgba(255,255,255,0.94); backdrop-filter: blur(16px);
            padding: 0.85rem 5%; display: flex; justify-content: space-between; align-items: center;
            z-index: 1000; box-shadow: 0 1px 20px rgba(0,0,0,0.06); border-bottom: 1px solid var(--border);
        }
        .nav-brand { display: flex; align-items: center; gap: 0.8rem; text-decoration: none; color: var(--primary); font-weight: 800; font-size: 1.15rem; }
        .nav-brand img { height: 38px; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-weight: 500; font-size: 0.95rem; display: flex; align-items: center; gap: 0.4rem; transition: color 0.2s;}
        .nav-links a:hover { color: var(--primary); }
        .nav-links i { width: 18px; height: 18px; }
        
        main { padding: 80px 5%; min-height: 80vh; }
        .header { max-width: 1200px; margin: 0 auto 3rem; text-align: center; }
        .title { font-size: 2.8rem; font-weight: 800; color: var(--text); margin-bottom: 1rem; }
        .title span { color: var(--primary); }
        .subtitle { color: var(--text-muted); font-size: 1.1rem; max-width: 700px; margin: 0 auto; }
        
        .list-container { display: flex; flex-direction: column; gap: 1rem; max-width: 1000px; margin: 0 auto; }
        .list-item { background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid var(--border); box-shadow: 0 4px 10px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; text-decoration: none; color: inherit; }
        .list-item:hover { transform: translateY(-2px); border-color: rgba(98,19,14,0.15); box-shadow: 0 10px 25px rgba(98, 19, 14, 0.08); }
        .item-info { flex-grow: 1; }
        .item-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem; }
        .item-title { font-size: 1.1rem; font-weight: 700; color: var(--text); line-height: 1.3; }
        .item-meta { display: flex; align-items: center; gap: 1rem; color: var(--text-muted); font-size: 0.85rem; margin-top: 0.5rem; }
        .item-meta-item { display: flex; align-items: center; gap: 0.4rem; }
        .item-action { flex-shrink: 0; }
        .btn-view { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; background: var(--primary-soft); color: var(--primary); border-radius: 8px; font-weight: 600; font-size: 0.9rem; transition: background 0.2s; }
        .list-item:hover .btn-view { background: var(--primary); color: white; }
        
        .empty-state { text-align: center; padding: 4rem; background: white; border-radius: var(--radius); border: 1px solid var(--border); max-width: 800px; margin: 0 auto; }
        .empty-state i { width: 50px; height: 50px; color: var(--text-muted); margin-bottom: 1rem; opacity: 0.5;}
        
        /* Footer minimalista */
        footer { background: white; padding: 2rem 5%; text-align: center; border-top: 1px solid var(--border); color: var(--text-muted); font-size: 0.9rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}" class="nav-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UNCA">
            <span>CEI · UNCA</span>
        </a>
        <div class="nav-links">
            <a href="{{ url('/') }}"><i data-lucide="arrow-left"></i> Volver al Inicio</a>
        </div>
    </nav>
    
    <main>

        
        <div class="header">
            <h1 class="title">Protocolos <span>Aprobados</span></h1>
            <p class="subtitle">Archivo público de los proyectos de investigación que han sido evaluados y han recibido un dictamen favorable por parte del Comité de Ética.</p>
        </div>
        
        @if(isset($approvedSubmissions) && $approvedSubmissions->count() > 0)
            <div class="list-container">
                @foreach($approvedSubmissions as $submission)
                    <div class="list-item">
                        <div class="item-info">
                            <div class="item-header">
                                <span class="date-badge">
                                    {{ $submission->dictamen_issued_at ? $submission->dictamen_issued_at->format('d/m/Y') : $submission->updated_at->format('d/m/Y') }}
                                </span>
                            </div>
                            <h3 class="item-title">{{ $submission->titulo_publico ?: $submission->titulo }}</h3>
                            <div class="item-meta">
                                <div class="item-meta-item">
                                    <i data-lucide="user" style="width: 14px; height: 14px;"></i>
                                    <span>{{ $submission->user->name }}</span>
                                </div>
                                @if($submission->dependencia)
                                <div class="item-meta-item">
                                    <i data-lucide="building" style="width: 14px; height: 14px;"></i>
                                    <span>{{ $submission->dependencia }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="item-action" style="display: flex; gap: 0.5rem; align-items: center;">
                            @php
                                $archivoProtocolo = $submission->archivo_trabajo ?: $submission->protocolo_digital;
                            @endphp
                            @if($archivoProtocolo)
                                <a href="{{ route('protocolo.descargar', $submission) }}" target="_blank" class="btn-view" style="color: var(--text-muted); background: var(--secondary);">
                                    <i data-lucide="file-text" style="width: 16px; height: 16px;"></i>
                                    <span>Protocolo</span>
                                </a>
                            @endif
                            @if($submission->dictamen_pdf_path)
                                <a href="{{ route('protocolo.descargar', ['submission' => $submission, 'type' => 'dictamen']) }}" target="_blank" class="btn-view">
                                    <i data-lucide="award" style="width: 16px; height: 16px;"></i>
                                    <span>Dictamen</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i data-lucide="folder-search"></i>
                <h3 style="font-size: 1.2rem; color: var(--text); margin-bottom: 0.5rem;">Aún no hay protocolos aprobados</h3>
                <p>La lista de investigaciones con dictamen favorable aparecerá aquí una vez que sean emitidos por el comité.</p>
            </div>
        @endif
    </main>
    
    <footer>
        &copy; {{ date('Y') }} Universidad Nacional de Caaguazú. Todos los derechos reservados.
    </footer>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
