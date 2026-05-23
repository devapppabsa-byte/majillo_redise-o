@php
    use Carbon\Carbon;
@endphp
@extends('plantilla')
@include('assets.nav')
@section('contenido')

<div class="container-fluid">
    <div class="row justify-content-start py-3">
        <div class="col-lg-12">
            <a href="{{route('detalle.trabajador', $horas[0]->id_trabajador)}}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Regresar
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <div class="row align-items-center">
                        <div class="col-12 text-center">
                            <h3 class="mb-2 text-dark">
                                {{$horas[0]->nombre_completo}}
                            </h3>
                        </div>
                        <div class="col-12 text-center">
                            <span class="text-muted">
                                <i class="far fa-calendar me-1"></i>
                                @php
                                    $format_fecha = Carbon::createFromFormat('d/m/Y',$horas[0]->fecha)->locale('es');
                                    $fechaFormateada = $format_fecha->translatedFormat('j \d\e F \d\e Y');
                                @endphp
                                {{$fechaFormateada}}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row justify-content-center mb-4">
                        @forelse ($horas as $hora)
                            <div class="col-2 m-1">
                                <div class="card shadow-sm">
                                    <div class="card-header">
                                        <small class="fw-bold mb-0">Checador: {{$hora->terminal}}</small>       
                                    </div>
                                    <div class="card-body text-center p-3 px-4">
                                        <i class="far fa-clock fa-2x text-muted mb-2"></i>
                                        <h5 class="fw-bold mb-0">{{$hora->hora}}</h5>
                                        <small class="text-muted">Checada</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="far fa-clock fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay checadas registradas</h5>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-dark">
                        Resumen de Asistencia
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body p-3">
                                    <i class="fas fa-sign-in-alt fa-2x  mb-2 text-info"></i>
                                    <h6 class="text-muted">Entrada</h6>
                                    <p class="mb-0 fw-bold fs-5">{{$entrada[0]->hora_entrada}}</p>
                                    @if($retardo === 'Retardo')
                                        <small class="text-danger">Retardo</small>
                                    @else
                                        <small class="text-success fw-bold">A tiempo</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body p-3">
                                    <i class="fas fa-sign-out-alt fa-2x text-danger mb-2"></i>
                                    <h6 class="text-muted">Salida</h6>
                                    <p class="mb-0 fw-bold fs-5">{{$salida[0]->hora_salida}}</p>
                                    <small class="text-muted">Fin de jornada</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body p-3">
                                    <i class="fas fa-hourglass-half fa-2x text-muted mb-2"></i>
                                    <h6 class="text-muted">Horas Trabajadas</h6>
                                    <p class="mb-0 fw-bold fs-5">{{$horas_trabajadas->format("%h horas, %i minutos")}}</p>
                                    <small class="text-muted">Total del día</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body p-3">
                                    <i class="fas fa-fingerprint fa-2x text-info mb-2"></i>
                                    <h6 class="text-muted">Total Checadas</h6>
                                    <p class="mb-0 fw-bold fs-5">{{count($horas)}}</p>
                                    <small class="text-muted">Registros</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection