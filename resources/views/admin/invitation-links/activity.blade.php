@extends('layouts.admin')

@section('title', 'Actividad Reciente - Enlaces de Invitación')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Actividad Reciente</h1>
            <p class="text-muted">Clicks y conversiones en tiempo real de los enlaces de invitación</p>
        </div>
        <div>
            <a href="{{ route('admin.invitation-links.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Enlaces
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.invitation-links.activity') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="seller_id">Seller</label>
                            <select name="seller_id" id="seller_id" class="form-control">
                                <option value="">Todos los sellers</option>
                                @foreach($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->user->name ?? 'Seller #' . $seller->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="converted">Estado</label>
                            <select name="converted" id="converted" class="form-control">
                                <option value="">Todos</option>
                                <option value="yes" {{ request('converted') == 'yes' ? 'selected' : '' }}>Convertidos</option>
                                <option value="no" {{ request('converted') == 'no' ? 'selected' : '' }}>No Convertidos</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="date_from">Desde</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="date_to">Hasta</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                                <a href="{{ route('admin.invitation-links.activity') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Limpiar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Actividad -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Clicks Recientes</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>Enlace</th>
                            <th>Seller</th>
                            <th>IP</th>
                            <th>Dispositivo</th>
                            <th>Referrer</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clicks as $click)
                            <tr class="{{ $click->converted_at ? 'table-success' : '' }}">
                                <td>
                                    <div class="small font-weight-bold">{{ $click->created_at->format('d/m/Y') }}</div>
                                    <div class="small text-gray-500">{{ $click->created_at->format('H:i:s') }}</div>
                                </td>
                                <td>
                                    <div class="font-weight-bold">{{ $click->invitationLink->name }}</div>
                                    <div class="small text-gray-500">
                                        <span class="badge badge-{{ $click->invitationLink->link_type == 'registration' ? 'primary' : ($click->invitationLink->link_type == 'landing' ? 'success' : 'info') }}">
                                            {{ ucfirst($click->invitationLink->link_type) }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="mr-2">
                                            <div class="icon-circle bg-primary">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small font-weight-bold">{{ $click->invitationLink->seller->user->name ?? 'N/A' }}</div>
                                            <div class="small text-gray-500">ID: {{ $click->invitationLink->seller_id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code class="small">{{ $click->ip_address }}</code>
                                </td>
                                <td>
                                    @if($click->device_type)
                                        <span class="badge badge-light">{{ ucfirst($click->device_type) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                    @if($click->browser)
                                        <div class="small text-gray-500">{{ $click->browser }}</div>
                                    @endif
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
                                        <div class="small text-gray-500">{{ $click->converted_at->format('d/m/Y H:i') }}</div>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-clock"></i> Pendiente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-gray-500">
                                        <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                                        <p>No se encontró actividad reciente</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($clicks->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $clicks->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.icon-circle {
    height: 1.5rem;
    width: 1.5rem;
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