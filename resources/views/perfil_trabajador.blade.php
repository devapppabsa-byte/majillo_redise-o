@php
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
    
@endphp
@extends('plantilla')
@section('contenido')
@include('assets.nav')

<div class="container-fluid">
    <div class="row justify-content-start py-3">
        <div class="col-lg-12">
            <a href="{{route('inicio')}}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Regresar
            </a>
        </div>
    </div>
</div>

<div class="container ">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center mb-4">
                        <div class="col-12 text-center">
                            <h3 class="mb-2 text-dark">
                                {{$trabajador_detalle[0]->nombre_completo}}
                            </h3>
                        </div>
                    </div>
                    
                    <div class="row text-center justify-content-center">
                        <div class="col-auto">
                            <div class="p-3">
                                <i class="far fa-id-badge fa-2x text-muted mb-2"></i>
                                <h6 class="text-muted">ID Trabajador</h6>
                                <p class="mb-0 fw-bold">{{$trabajador_detalle[0]->id_trabajador}}</p>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="p-3">
                                <i class="far fa-calendar fa-2x text-muted mb-2"></i>
                                <h6 class="text-muted">Días Trabajados</h6>
                                <p class="mb-0 fw-bold">{{count($dias_trabajados)}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-dark">
                        Días Trabajados
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse ($dias_trabajados as $dia)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center p-3">
                                        <div class="mb-2">
                                            <i class="far fa-calendar fa-2x text-muted"></i>
                                        </div>
                                        @php
                                            $fecha = Crypt::encryptString($dia->fecha);
                                            $format_fecha = Carbon::createFromFormat('d/m/Y', $dia->fecha);
                                            $fecha_larga = $format_fecha->translatedFormat('j \d\e F \d\e Y');
                                        @endphp
                                        <h6 class="card-title mb-0">
                                            <a href="{{route('horas.trabajadas',['id_trabajador' => $trabajador_detalle[0]->id_trabajador, 'fecha' => $fecha])}}" class="text-decoration-none text-dark">
                                                {{$fecha_larga}}
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>Ver detalles
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="far fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No hay días trabajados registrados</h5>
                                    <p class="text-muted">Este trabajador no tiene registros de asistencia.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@forelse ($horas as $hora)
    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-8">
                <div class="alert alert-light border">
                    <i class="far fa-info-circle me-2"></i>
                    <strong>Última checada:</strong> {{var_dump($hora[1]->hora)}}
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

@endsection