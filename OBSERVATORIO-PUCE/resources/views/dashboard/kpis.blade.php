@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">📊 Dashboard de KPIs con Filtros</h2>

        <div class="row mb-4">
            <div class="col-md-3">
                <label>Sector</label>
                <select id="filtroSector" class="form-select">
                    <option value="">Todos</option>
                    @foreach($sectores as $id => $nombre)
                        <option value="{{ $id }}">{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Fecha Inicio</label>
                <input type="date" id="fechaInicio" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Fecha Fin</label>
                <input type="date" id="fechaFin" class="form-control">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button id="btnFiltrar" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Pymes por mes</h5>
                    <canvas id="clientesChart"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Ratio de Formularios</h5>
                    <canvas id="balanceChart"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Noticias por sector</h5>
                    <canvas id="noticiasChart"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Eventos por sector</h5>
                    <canvas id="eventosChart"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Competidores por sector</h5>
                    <canvas id="competidoresChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        let clientesChart, balanceChart, noticiasChart, eventosChart, competidoresChart;

        function renderCharts(data) {
            const sectoresLabels = data.sectores;

            if (clientesChart) clientesChart.destroy();
            clientesChart = new Chart(document.getElementById('clientesChart'), {
                type: 'line',
                data: { labels: Object.keys(data.clientesPorMes), datasets: [{ label: 'Clientes', data: Object.values(data.clientesPorMes), borderColor: 'blue', backgroundColor: 'rgba(0,0,255,0.2)', fill: true, tension: 0.3 }] }
            });

            if (balanceChart) balanceChart.destroy();
            balanceChart = new Chart(document.getElementById('balanceChart'), {
                type: 'bar',
                data: { labels: Object.keys(data.balanceRatio), datasets: [{ label: 'Ratio Formularios (%)', data: Object.values(data.balanceRatio), backgroundColor: ['green', 'red'] }] },
                options: { scales: { y: { beginAtZero: true, max: 100 } } }
            });

            if (noticiasChart) noticiasChart.destroy();
            noticiasChart = new Chart(document.getElementById('noticiasChart'), {
                type: 'bar',
                data: { labels: sectoresLabels, datasets: [{ label: 'Noticias', data: data.noticiasPorSector, backgroundColor: 'orange' }] },
                options: { indexAxis: 'y', responsive: true }
            });

            if (eventosChart) eventosChart.destroy();
            eventosChart = new Chart(document.getElementById('eventosChart'), {
                type: 'bar',
                data: { labels: sectoresLabels, datasets: [{ label: 'Eventos', data: data.eventosPorSector, backgroundColor: 'purple' }] },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            if (competidoresChart) competidoresChart.destroy();
            competidoresChart = new Chart(document.getElementById('competidoresChart'), {
                type: 'pie',
                data: { labels: sectoresLabels, datasets: [{ label: 'Competidores', data: data.competidoresPorSector, backgroundColor: sectoresLabels.map(() => `hsl(${Math.random() * 360},70%,50%)`) }] }
            });
        }

        // Cargar inicialmente
        axios.get('{{ route("dashboard.kpis.data") }}').then(res => renderCharts(res.data));

        // Filtrar
        document.getElementById('btnFiltrar').addEventListener('click', () => {
            const sector_id = document.getElementById('filtroSector').value;
            const fecha_inicio = document.getElementById('fechaInicio').value;
            const fecha_fin = document.getElementById('fechaFin').value;
            axios.get('{{ route("dashboard.kpis.data") }}', {
                params: { sector_id, fecha_inicio, fecha_fin }
            }).then(res => renderCharts(res.data));
        });
    </script>
@endsection