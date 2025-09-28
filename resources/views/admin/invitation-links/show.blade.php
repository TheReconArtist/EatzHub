@extends('layouts.admin')

@section('title', 'Detalles del Enlace de Invitación')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">{{ $invitationLink->name }}</h1>
            <p class="text-muted">Detalles y estadísticas del enlace de invitación</p>
        </div>
        <div>
            <a href="{{ route('admin.invitation-links.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Enlaces
            </a>
        </div>
    </div>

    <!-- Información del Enlace -->
    <div class="row mb-4">
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Información del Enlace</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-gray-800">Detalles Básicos</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nombre:</strong></td>
                                    <td>{{ $invitationLink->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Descripción:</strong></td>
                                    <td>{{ $invitationLink->description ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $invitationLink->link_type == 'registration' ? 'primary' : ($invitationLink->link_type == 'landing' ? 'success' : 'info') }}">
                                            {{ ucfirst($invitationLink->link_type) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Código Único:</strong></td>
                                    <td><code>{{ $invitationLink->unique_code }}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Estado:</strong></td>
                                    <td>
                                        @if($invitationLink->is_active)
                                            @if($invitationLink->expires_at && $invitationLink->expires_at->isPast())
                                                <span class="badge badge-warning">Expirado</span>
                                            @else
                                                <span class="badge badge-success">Activo</span>
                                            @endif
                                        @else
                                            <span class="badge badge-danger">Inactivo</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-gray-800">Configuración</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Creado:</strong></td>
                                    <td>{{ $invitationLink->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Expira:</strong></td>
                                    <td>{{ $invitationLink->expires_at ? $invitationLink->expires_at->format('d/m/Y H:i') : 'Nunca' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Máx. Usos:</strong></td>
                                    <td>{{ $invitationLink->max_uses ?? 'Ilimitado' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Último Click:</strong></td>
                                    <td>{{ $invitationLink->last_clicked_at ? $invitationLink->last_clicked_at->format('d/m/Y H:i') : 'Nunca' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="font-weight-bold text-gray-800">URL Completa</h6>
                    <div class="input-group">
                        <input type="text" class="form-control" value="{{ $invitationLink->generateFullUrl() }}" readonly id="fullUrl">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                                <i class="fas fa-copy"></i> Copiar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Seller Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Seller</h6>
                </div>
                <div class="card-body text-center">
                    <div class="icon-circle bg-primary mx-auto mb-3">
                        <i class="fas fa-user text-white fa-2x"></i>
                    </div>
                    <h5 class="font-weight-bold">{{ $invitationLink->seller->user->name ?? 'N/A' }}</h5>
                    <p class="text-muted">ID: {{ $invitationLink->seller->id }}</p>
                    <p class="text-muted">{{ $invitationLink->seller->user->email ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Estadísticas Rápidas -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Estadísticas</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-right">
                                <h4 class="font-weight-bold text-primary">{{ number_format($invitationLink->total_clicks) }}</h4>
                                <p class="text-muted mb-0">Total Clicks</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="font-weight-bold text-info">{{ number_format($invitationLink->unique_clicks) }}</h4>
                            <p class="text-muted mb-0">Clicks Únicos</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-right">
                                <h4 class="font-weight-bold text-success">{{ number_format($invitationLink->conversions) }}</h4>
                                <p class="text-muted mb-0">Conversiones</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="font-weight-bold text-warning">{{ number_format($invitationLink->conversion_rate, 2) }}%</h4>
                            <p class="text-muted mb-0">Tasa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Rendimiento -->
    <div class="row mb-4">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rendimiento Diario (Últimos 30 días)</h6>
                </div>
                <div class="card-body">
                    <canvas id="dailyChart" width="100" height="30"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Adicionales -->
    <div class="row mb-4">
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Referrers</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Fuente</th>
                                    <th>Clicks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topReferrers as $referrer)
                                    <tr>
                                        <td title="{{ $referrer->source }}">{{ Str::limit($referrer->source, 40) }}</td>
                                        <td>{{ number_format($referrer->clicks) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No hay datos disponibles</td>
                                    </tr>
                                @endforelse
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

    <!-- Clicks Recientes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Clicks Recientes (Últimos 50)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>IP</th>
                            <th>Dispositivo</th>
                            <th>Navegador</th>
                            <th>Referrer</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invitationLink->clicks as $click)
                            <tr class="{{ $click->converted_at ? 'table-success' : '' }}">
                                <td>
                                    <div class="small">{{ $click->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td><code class="small">{{ $click->ip_address }}</code></td>
                                <td>
                                    @if($click->device_type)
                                        <span class="badge badge-light">{{ ucfirst($click->device_type) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">{{ $click->browser ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    @if($click->referer_url)
                                        <div class="small" title="{{ $click->referer_url }}">
                                            {{ Str::limit($click->referer_url, 30) }}
                                        </div>
                                    @else
                                        <span class="text-muted">Directo</span>
                                    @endif
                                </td>
                                <td>
                                    @if($click->converted_at)
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Convertido
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-clock"></i> Pendiente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No hay clicks registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function copyToClipboard() {
    const urlInput = document.getElementById('fullUrl');
    urlInput.select();
    urlInput.setSelectionRange(0, 99999);
    document.execCommand('copy');
    
    // Mostrar mensaje de éxito
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Copiado';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-secondary');
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de rendimiento diario
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    const dailyChart = new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($dailyClicks as $day)
                    '{{ \Carbon\Carbon::parse($day->date)->format('M d') }}',
                @endforeach
            ],
            datasets: [{
                label: 'Clicks',
                data: [
                    @foreach($dailyClicks as $day)
                        {{ $day->clicks }},
                    @endforeach
                ],
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.1
            }, {
                label: 'Conversiones',
                data: [
                    @foreach($dailyClicks as $day)
                        {{ $day->conversions }},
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
    height: 4rem;
    width: 4rem;
    border-radius: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.table-success {
    background-color: rgba(40, 167, 69, 0.1);
}
</style>
@endpush 