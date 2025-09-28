@extends('layouts.admin')

@section('title', 'Analíticas de Enlaces de Invitación')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Analíticas de Enlaces de Invitación</h1>
            <p class="text-muted">Análisis detallado del rendimiento de los enlaces de invitación</p>
        </div>
        <div>
            <a href="{{ route('admin.invitation-links.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Enlaces
            </a>
        </div>
    </div>

    <!-- Gráfico de Rendimiento Diario -->
    <div class="row mb-4">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rendimiento Diario (Últimos 30 días)</h6>
                </div>
                <div class="card-body">
                    <canvas id="dailyPerformanceChart" width="100" height="30"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas por Tipo de Enlace -->
    <div class="row mb-4">
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Estadísticas por Tipo de Enlace</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Enlaces</th>
                                    <th>Clicks</th>
                                    <th>Conversiones</th>
                                    <th>Tasa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($linkTypeStats as $stat)
                                    <tr>
                                        <td>
                                            <span class="badge badge-{{ $stat->link_type == 'registration' ? 'primary' : ($stat->link_type == 'landing' ? 'success' : 'info') }}">
                                                {{ ucfirst($stat->link_type) }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($stat->count) }}</td>
                                        <td>{{ number_format($stat->clicks) }}</td>
                                        <td>{{ number_format($stat->conversions) }}</td>
                                        <td>
                                            @if($stat->clicks > 0)
                                                {{ number_format(($stat->conversions / $stat->clicks) * 100, 2) }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribución por Dispositivo</h6>
                </div>
                <div class="card-body">
                    <canvas id="deviceChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Sellers -->
    <div class="row mb-4">
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Sellers por Conversiones</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Seller</th>
                                    <th>Clicks</th>
                                    <th>Conversiones</th>
                                    <th>Tasa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topSellers as $index => $seller)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <div class="icon-circle bg-primary">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="small font-weight-bold">{{ $seller->seller->user->name ?? 'N/A' }}</div>
                                                    <div class="small text-gray-500">ID: {{ $seller->seller_id }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($seller->total_clicks) }}</td>
                                        <td class="font-weight-bold text-success">{{ number_format($seller->total_conversions) }}</td>
                                        <td>
                                            @if($seller->total_clicks > 0)
                                                {{ number_format(($seller->total_conversions / $seller->total_clicks) * 100, 2) }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Enlaces Más Efectivos</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Enlace</th>
                                    <th>Seller</th>
                                    <th>Tasa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topLinks as $index => $link)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="font-weight-bold">{{ $link->name }}</div>
                                            <div class="small text-gray-500">{{ $link->conversions }}/{{ $link->unique_clicks }} conversiones</div>
                                        </td>
                                        <td>
                                            <div class="small">{{ $link->seller->user->name ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold text-success">{{ number_format($link->conversion_rate, 2) }}%</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de rendimiento diario
    const dailyCtx = document.getElementById('dailyPerformanceChart').getContext('2d');
    const dailyChart = new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($dailyStats as $stat)
                    '{{ \Carbon\Carbon::parse($stat->date)->format('M d') }}',
                @endforeach
            ],
            datasets: [{
                label: 'Clicks',
                data: [
                    @foreach($dailyStats as $stat)
                        {{ $stat->clicks }},
                    @endforeach
                ],
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.1
            }, {
                label: 'Conversiones',
                data: [
                    @foreach($dailyStats as $stat)
                        {{ $stat->conversions }},
                    @endforeach
                ],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Clicks y Conversiones por Día'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Gráfico de dispositivos
    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    const deviceChart = new Chart(deviceCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($deviceStats as $stat)
                    '{{ ucfirst($stat->device_type) }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($deviceStats as $stat)
                        {{ $stat->clicks }},
                    @endforeach
                ],
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Clicks por Tipo de Dispositivo'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.icon-circle {
    height: 2rem;
    width: 2rem;
    border-radius: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endpush 