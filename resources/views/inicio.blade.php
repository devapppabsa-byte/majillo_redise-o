@php
    use Carbon\Carbon;
@endphp
@extends('plantilla')
@section('contenido')
@include('assets.nav')

<div class="container-fluid ">
    <div class="row justify-content-start py-3">
        <div class="col-lg-12 text-center">
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-file-excel me-2"></i>Cargar Archivo Excel
            </button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="uploadModalLabel">
                    <i class="far fa-file-excel me-2"></i>Cargar Archivo Excel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('cargar.excel')}}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="mb-3">
                        <label for="excel" class="form-label">Seleccionar archivo</label>
                        <input type="file" name="excel" class="form-control" id="excel" required>
                        <div class="form-text">Seleccione un archivo Excel con los datos de los trabajadores.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" form="uploadForm" class="btn btn-success">
                    <i class="fas fa-upload me-2"></i>Cargar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid ">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h4 class="mb-0 text-center text-dark">
                        <i class="fa fa-users me-2"></i>Trabajadores Registrados
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse ($trabajadores as $trabajador)   
                            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center p-3">
                                        <div class="mb-2">
                                            <i class="far fa-user fa-2x text-muted"></i>
                                        </div>
                                        <h6 class="card-title mb-0">
                                            <a href="{{route('detalle.trabajador', $trabajador->id_trabajador)}}" class="text-decoration-none text-dark">
                                                {{$trabajador->nombre_completo}}
                                            </a>
                                        </h6>
                                        <small>
                                            Cragado  {{Carbon::parse($trabajador->created_at)->diffForHumans()}}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="far fa-users-slash fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No hay registros cargados</h5>
                                    <p class="text-muted">Por favor, cargue un archivo Excel para ver los trabajadores.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection