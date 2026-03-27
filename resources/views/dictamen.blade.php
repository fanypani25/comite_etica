<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dictamen - {{ $submission->dictamen_full ?? 'CEI-R' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            background: #fff;
        }
        .page {
            width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            padding: 2.5cm 3cm;
        }
        header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        header img {
            height: 80px;
            margin-bottom: 8px;
        }
        header h1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        header h2 {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 3px;
        }
        .doc-title {
            text-align: center;
            margin: 20px 0 30px;
        }
        .doc-title h3 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: underline;
        }
        .doc-title .ref {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 6px;
        }
        .body-text {
            text-align: justify;
            margin: 20px 0;
            font-size: 12pt;
            line-height: 1.9;
        }
        .body-text p {
            margin-bottom: 18px;
            text-indent: 1.5cm;
        }
        .observations {
            margin: 25px 0;
            font-size: 12pt;
            text-align: justify;
        }
        .observations strong {
            display: block;
            margin-bottom: 6px;
            text-indent: 0;
        }
        .signature {
            margin-top: 70px;
            text-align: center;
        }
        .signature .line {
            border-top: 1px solid #000;
            width: 55%;
            margin: 0 auto 8px;
        }
        .signature p {
            font-size: 11pt;
        }
        @media print {
            .no-print { display: none; }
            body { background: #fff; }
            .page { padding: 2cm 2.5cm; }
        }
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #8b454e;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .print-btn:hover { background: #6e3740; }
    </style>
</head>
<body>

<button class="print-btn no-print" onclick="window.print()">🖨️ Imprimir / Guardar PDF</button>

<div class="page">
    <header>
        <img src="{{ asset('images/logo.png') }}" alt="UNCA">
        <h1>Universidad Nacional de Caaguazú</h1>
        <h2>Comité de Ética en Investigación del Rectorado (CEI-R)</h2>
    </header>

    <div class="doc-title">
        <h3>Dictamen</h3>
        <div class="ref">{{ $submission->dictamen_full ?? 'CEI-R-' . now()->year }}</div>
        <div class="ref" style="font-weight:normal; font-size:11pt; margin-top:4px;">
            Caaguazú, {{ now()->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
        </div>
    </div>

    <div class="body-text">
        <p>
            Tras la exhaustiva evaluación de los aspectos éticos del protocolo de investigación titulado
            <strong>"{{ $submission->titulo }}"</strong>,
            sometido a evaluación por <strong>{{ $submission->user->name }}</strong>@if($submission->user->documento_identidad) (C.I. {{ $submission->user->documento_identidad }})@endif@if($submission->dependencia), de la <strong>{{ $submission->dependencia }}</strong>@endif@if($submission->postgrado), Programa: <strong>{{ $submission->postgrado }}</strong>@endif,
            el Comité de Ética en Investigación del Rectorado (CEI-R) de la Universidad Nacional de Caaguazú
            dictamina que el protocolo <strong>{{ $verdictSentence }}</strong>.
        </p>

        @if($submission->committee)
        <p>
            El presente dictamen fue emitido previo análisis de las evaluaciones realizadas por los integrantes del
            <strong>{{ $submission->committee->nombre }}</strong>.
        </p>
        @endif
    </div>

    @if($submission->dictamen_verdict)
    <div class="observations">
        <strong>Observaciones:</strong>
        <p style="text-indent:1.5cm;">{{ $submission->dictamen_verdict }}</p>
    </div>
    @endif

    <div class="signature">
        <div class="line"></div>
        <p><strong>Presidente del CEI-R</strong></p>
        <p>Universidad Nacional de Caaguazú</p>
    </div>
</div>

</body>
</html>
