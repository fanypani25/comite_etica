<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Solicitudes - Comité de Ética UNCA</title>
    <style>
        @page {
            margin: 2cm;
            size: A4 landscape;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #8b454e;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo {
            height: 70px;
        }
        .header-text {
            text-align: right;
        }
        .header-text h1 {
            margin: 0;
            color: #8b454e;
            font-size: 22px;
            text-transform: uppercase;
        }
        .header-text p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }
        .filters {
            font-size: 12px;
            background: #f9f9f9;
            padding: 10px;
            border: 1px solid #eee;
            margin-bottom: 20px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th {
            background-color: #8b454e;
            color: white;
            text-align: left;
            padding: 10px 5px;
            border: 1px solid #7a3a42;
        }
        td {
            padding: 8px 5px;
            border: 1px solid #eee;
        }
        tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .status-badge {
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
        .btn-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #8b454e;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <a href="javascript:window.print()" class="btn-print no-print">Imprimir / Guardar PDF</a>

    <div class="header">
        <img src="{{ asset('images/logo.png') }}" alt="UNCA Logo" class="logo">
        <div class="header-text">
            <h1>Reporte de Solicitudes</h1>
            <p>Comité de Ética en la Investigación - UNCA</p>
            <p>Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    @if($desde || $hasta)
    <div class="filters">
        <strong>Filtros aplicados:</strong> 
        @if($desde) Desde: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} @endif
        @if($hasta) Hasta: {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }} @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                @foreach($campos as $campo)
                    <th>
                        @switch($campo)
                            @case('id') ID @break
                            @case('titulo') Título @break
                            @case('investigador') Investigador @break
                            @case('dependencia') Facultad/Inst. @break
                            @case('postgrado') Carrera/Prog. @break
                            @case('submitted_at') Ingreso @break
                            @case('status') Estado @break
                        @endswitch
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $sub)
            <tr>
                @foreach($campos as $campo)
                    <td>
                        @switch($campo)
                            @case('id') {{ $sub->id }} @break
                            @case('titulo') {{ $sub->titulo }} @break
                            @case('investigador') {{ $sub->user?->name }} @break
                            @case('dependencia') {{ $sub->dependencia }} @break
                            @case('postgrado') {{ $sub->postgrado }} @break
                            @case('submitted_at') {{ $sub->submitted_at?->format('d/m/Y') }} @break
                            @case('status')
                                <span class="status-badge" style="color: {{ $sub->currentStatus?->color ?? '#666' }}">
                                    {{ $sub->currentStatus?->nombre }}
                                </span>
                            @break
                        @endswitch
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>

    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Universidad Nacional de Caaguazú - Comité de Ética
    </div>

    <script>
        // Auto print on load if parameter is present
        window.onload = function() {
            // setTimeout(function() { window.print(); }, 500);
        };
    </script>
</body>
</html>
