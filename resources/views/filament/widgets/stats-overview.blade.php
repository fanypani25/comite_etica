
<div class="fi-wi-stats-overview" style="font-family: 'Outfit', 'Inter', system-ui, sans-serif; width: 100%;">

    @php
        $stats = $this->getStats();
        $user = auth()->user();
        $rol = $user->role ?? 'usuario';
        $rolLabel = ucwords(str_replace('_', ' ', $rol));
    @endphp

    {{-- Hero Welcome Banner - Full Width --}}
    <div style="
        background: linear-gradient(135deg, #4a0d0a 0%, #62130e 40%, #8b454e 100%);
        border-radius: 20px;
        padding: 2.5rem 3rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(98, 19, 14, 0.25);
        width: 100%;
    ">
        {{-- Abstract background patterns for premium feel --}}
        <div style="position:absolute; top:-100px; right:-50px; width:300px; height:300px; border-radius:50%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);"></div>
        <div style="position:absolute; bottom:-80px; left:10%; width:200px; height:200px; border-radius:50%; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);"></div>

        <div style="position:relative; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:2rem;">
            {{-- Left Section --}}
            <div style="display:flex; align-items:center; gap:1.5rem;">
                <div style="
                    width: 70px; height: 70px;
                    border-radius: 20px;
                    background: rgba(255,255,255,0.15);
                    backdrop-filter: blur(10px);
                    display: flex; align-items: center; justify-content: center;
                    font-size: 2rem; font-weight: 800; color: #fff;
                    border: 1px solid rgba(255,255,255,0.3);
                    flex-shrink: 0;
                    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                ">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 style="margin:0 0 0.5rem !important; font-size:1rem !important; font-weight:600 !important; text-transform:uppercase !important; letter-spacing:3px !important; color:rgba(255,255,255,0.7) !important; background:none !important; -webkit-text-fill-color: rgba(255,255,255,0.7) !important;">Panel de Control</h3>
                    <h2 style="margin:0 !important; font-size:2.2rem !important; font-weight:800 !important; color:#fff !important; line-height:1.1 !important; background:none !important; -webkit-text-fill-color: #fff !important; background-clip: initial !important; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">{{ $user->name }}</h2>
                    <p style="margin:0.5rem 0 0; font-size:1rem; color:rgba(255,255,255,0.8);">Comité de Ética en Investigación &middot; UNCA</p>
                </div>
            </div>

            {{-- Right Section --}}
            <div style="text-align:right; display: flex; flex-direction: column; align-items: flex-end; gap: 0.8rem;">
                <div style="background: rgba(0,0,0,0.1); padding: 0.5rem 1.2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                    <p style="margin:0; font-size:0.9rem; font-weight: 500; color:rgba(255,255,255,0.9);">
                        {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                    </p>
                </div>
                <div style="display:flex; gap: 0.5rem;">
                    <span style="
                        background: #fff;
                        padding: 0.4rem 1.2rem;
                        border-radius: 50px;
                        font-size: 0.85rem;
                        font-weight: 700;
                        color: #62130e;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                        text-transform: capitalize;
                    ">{{ $rolLabel }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Grid - Premium Cards --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1.5rem; margin-bottom:1.5rem; width: 100%;">

        @php
            $cardStyles = [
                'total' => ['grad' => 'linear-gradient(135deg, #4F46E5, #818CF8)', 'bg' => '#f8faff', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                'pending' => ['grad' => 'linear-gradient(135deg, #D97706, #FBBF24)', 'bg' => '#fffdf5', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                'inReview' => ['grad' => 'linear-gradient(135deg, #2563EB, #60A5FA)', 'bg' => '#f5f9ff', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                'approved' => ['grad' => 'linear-gradient(135deg, #16A34A, #4ADE80)', 'bg' => '#f6fff9', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                'rejected' => ['grad' => 'linear-gradient(135deg, #DC2626, #FB7185)', 'bg' => '#fff5f5', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
            
            $labels = [
                'total' => ['label' => 'Total Protocolos', 'sub' => 'Ingresados al sistema'],
                'pending' => ['label' => 'Pendientes', 'sub' => 'En espera de asignación'],
                'inReview' => ['label' => 'En Revisión', 'sub' => 'Evaluados por comité'],
                'approved' => ['label' => 'Aprobados', 'sub' => 'Con dictamen positivo'],
                'rejected' => ['label' => 'Rechazados', 'sub' => 'Sin aprobación'],
            ];
        @endphp

        @foreach($stats as $key => $value)
        <div style="
            background: {{ $cardStyles[$key]['bg'] }};
            border-radius: 20px;
            padding: 1.8rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        ">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div style="
                    width: 48px; height: 48px; 
                    border-radius: 14px; 
                    background: {{ $cardStyles[$key]['grad'] }};
                    display: flex; align-items: center; justify-content: center;
                    box-shadow: 0 8px 15px rgba(0,0,0,0.1);
                ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $cardStyles[$key]['icon'] }}"/>
                    </svg>
                </div>
                <div style="text-align: right;">
                    <p style="margin:0; font-size:2.5rem; font-weight:800; color:#1e293b; line-height:1;">{{ $value }}</p>
                </div>
            </div>
            <div>
                <p style="margin:0; font-size:1.1rem; font-weight:700; color:#334155;">{{ $labels[$key]['label'] }}</p>
                <p style="margin:0.2rem 0 0; font-size:0.85rem; color:#64748b; font-weight: 500;">{{ $labels[$key]['sub'] }}</p>
            </div>
            {{-- Decorative gradient bar at bottom --}}
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 5px; background: {{ $cardStyles[$key]['grad'] }}; opacity: 0.7;"></div>
        </div>
        @endforeach

    </div>

    {{-- Info Footer --}}
    <div style="display:flex; align-items:center; gap:0.6rem; padding:0.5rem 1rem; background: #fff; border-radius: 12px; border: 1px solid #f1f5f9; box-shadow: 0 2px 8px rgba(0,0,0,0.02); width: fit-content;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span style="font-size:0.85rem; color:#64748b; font-weight: 500;">Las estadísticas se filtran automáticamente según los permisos de tu perfil.</span>
    </div>

</div>
