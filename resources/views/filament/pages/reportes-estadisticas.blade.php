<x-filament-panels::page>
    @push('styles')
    <style>
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .chart-header h3 {
            font-size: 14px;
            font-weight: 700;
            color: #374151;
            margin: 0;
        }
        .chart-controls {
            display: flex;
            gap: 6px;
        }
        .chart-select, .chart-btn {
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 12px;
            cursor: pointer;
            background: white;
        }
        .chart-btn:hover {
            background: #f3f4f6;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 20px;
        }
        .palette-bar {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .palette-bar label {
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
        }
        .palette-select {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 13px;
            background: white;
            cursor: pointer;
        }
    </style>
    @endpush

    <div id="chartsApp">
        {{-- Controls Bar --}}
        <div class="palette-bar">
            <label>Paleta de Colores:</label>
            <select id="paletteSelect" class="palette-select" onchange="window.chartsApp.changePalette(this.value)">
                <option value="institucional">🏛️ Institucional</option>
                <option value="vibrante">🎨 Vibrante</option>
                <option value="pastel">🌸 Pastel</option>
                <option value="oscuro">🌑 Oscuro</option>
                <option value="tierra">🍂 Tierra</option>
            </select>
        </div>

        {{-- Charts Grid --}}
        <div class="charts-grid">
            {{-- Chart 1: By Status --}}
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Protocolos por Estado</h3>
                    <div class="chart-controls">
                        <select class="chart-select" onchange="window.chartsApp.changeType('status', this.value)">
                            <option value="doughnut">🍩 Dona</option>
                            <option value="pie">🥧 Pie</option>
                            <option value="bar">📊 Barras</option>
                            <option value="polarArea">🎯 Polar</option>
                        </select>
                        <button class="chart-btn" onclick="window.chartsApp.download('status')" title="Descargar PNG">📥</button>
                    </div>
                </div>
                <canvas id="chartStatus" height="280"></canvas>
            </div>

            {{-- Chart 2: By Month --}}
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Ingreso Mensual (Último Año)</h3>
                    <div class="chart-controls">
                        <select class="chart-select" onchange="window.chartsApp.changeType('monthly', this.value)">
                            <option value="line">📈 Línea</option>
                            <option value="bar">📊 Barras</option>
                            <option value="radar">🕸️ Radar</option>
                        </select>
                        <button class="chart-btn" onclick="window.chartsApp.download('monthly')" title="Descargar PNG">📥</button>
                    </div>
                </div>
                <canvas id="chartMonthly" height="280"></canvas>
            </div>

            {{-- Chart 3: By Dependencia --}}
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Protocolos por Facultad / Institución</h3>
                    <div class="chart-controls">
                        <select class="chart-select" onchange="window.chartsApp.changeType('dependencia', this.value)">
                            <option value="bar">📊 Barras</option>
                            <option value="doughnut">🍩 Dona</option>
                            <option value="pie">🥧 Pie</option>
                            <option value="polarArea">🎯 Polar</option>
                            <option value="line">📈 Línea</option>
                        </select>
                        <button class="chart-btn" onclick="window.chartsApp.download('dependencia')" title="Descargar PNG">📥</button>
                    </div>
                </div>
                <canvas id="chartDependencia" height="280"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('livewire:navigated', () => {
        // Ensure Chart.js is loaded
        const checkChart = setInterval(function() {
            if (typeof Chart === 'undefined') return;
            clearInterval(checkChart);
            initChartsApp();
        }, 50);
    });

    // Fallback for direct page loads
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.chartsApp === 'undefined') {
            initChartsApp();
        }
    });

    function initChartsApp() {
        const PALETTES = {
            institucional: ['#8b454e','#a65d66','#808080','#c1757e','#6b3a3f','#b0b0b0','#d49a9f','#4a2428','#999999','#5c2e33'],
            vibrante:      ['#228be6','#40c057','#fab005','#fa5252','#7950f2','#15aabf','#82c91e','#e64980','#fd7e14','#4c6ef5'],
            pastel:        ['#a5d8ff','#b2f2bb','#ffec99','#ffc9c9','#d0bfff','#99e9f2','#d8f5a2','#fcc2d7','#ffd8a8','#bac8ff'],
            oscuro:        ['#1b2838','#2c3e50','#34495e','#1a1a2e','#16213e','#0f3460','#533483','#2b2d42','#3d405b','#4a4e69'],
            tierra:        ['#bc6c25','#dda15e','#606c38','#283618','#fefae0','#8b4513','#a0522d','#6b8e23','#556b2f','#d2691e'],
        };

        const CANVAS_MAP = {
            status: 'chartStatus',
            monthly: 'chartMonthly',
            dependencia: 'chartDependencia'
        };

        let charts = {};
        let rawData = {};
        let currentPalette = 'institucional';
        let currentTypes = { status: 'doughnut', monthly: 'line', dependencia: 'bar' };

        function getColors(count) {
            const colors = PALETTES[currentPalette];
            const result = [];
            for (let i = 0; i < count; i++) {
                result.push(colors[i % colors.length]);
            }
            return result;
        }

        function buildChart(key) {
            if (charts[key]) charts[key].destroy();

            const canvasId = CANVAS_MAP[key];
            const ctx = document.getElementById(canvasId);
            if (!ctx || !rawData[key]) return;

            const data = rawData[key];
            const type = currentTypes[key];
            const colors = getColors(data.labels.length);

            let datasets;
            if (type === 'line') {
                datasets = [{
                    label: 'Cantidad',
                    data: data.data,
                    borderColor: colors[0],
                    backgroundColor: colors[0] + '22',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: colors[0],
                    pointBorderWidth: 2,
                    pointRadius: 5,
                }];
            } else if (type === 'radar') {
                datasets = [{
                    label: 'Cantidad',
                    data: data.data,
                    borderColor: colors[0],
                    backgroundColor: colors[0] + '33',
                    pointBackgroundColor: colors[0],
                }];
            } else {
                datasets = [{
                    label: 'Cantidad',
                    data: data.data,
                    backgroundColor: colors,
                    borderColor: type === 'bar' ? colors.map(c => c + 'cc') : '#fff',
                    borderWidth: type === 'bar' ? 0 : 2,
                    borderRadius: type === 'bar' ? 6 : 0,
                }];
            }

            charts[key] = new Chart(ctx, {
                type: type,
                data: { labels: data.labels, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    animation: { duration: 600 },
                    plugins: {
                        legend: {
                            display: ['doughnut','pie','polarArea'].includes(type),
                            position: 'bottom',
                            labels: { font: { size: 11 }, padding: 12, usePointStyle: true }
                        }
                    },
                    scales: ['bar','line'].includes(type) ? {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f3f4f6' } },
                        x: { grid: { display: false } }
                    } : (type === 'radar' ? {
                        r: { beginAtZero: true, ticks: { precision: 0 } }
                    } : {})
                }
            });
        }

        function buildAllCharts() {
            Object.keys(CANVAS_MAP).forEach(key => buildChart(key));
        }

        // Fetch data and build charts
        fetch('{{ route("admin.reportes.chartData", [], false) }}')
            .then(res => res.json())
            .then(data => {
                rawData = data;
                buildAllCharts();
            });

        // Public API
        window.chartsApp = {
            changeType: function(key, type) {
                currentTypes[key] = type;
                buildChart(key);
            },
            changePalette: function(palette) {
                currentPalette = palette;
                buildAllCharts();
            },
            download: function(key) {
                const chart = charts[key];
                if (!chart) return;
                const link = document.createElement('a');
                link.download = 'grafico_' + key + '_' + new Date().toISOString().slice(0,10) + '.png';
                link.href = chart.toBase64Image('image/png', 1);
                link.click();
            }
        };
    }
    </script>
    @endpush
</x-filament-panels::page>
