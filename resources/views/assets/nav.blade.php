<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
        <div class="navbar-brand">
            <div class="d-flex align-items-center">
                <i class="far fa-building fa-2x me-3 text-muted"></i>
                <div>
                    <div class="fw-bold text-dark">Recursos Humanos</div>
                    <small class="text-muted">Nóminas</small>
                </div>
            </div>
        </div>
        
        <div class="navbar-nav ms-auto align-items-center">
            <div class="nav-item me-3">
                <span class="navbar-text text-muted">
                    <i class="far fa-calendar-alt me-2"></i>
                    @php
                        use Carbon\Carbon;
                        echo Carbon::now()->locale('es')->translatedFormat('l, j \d\e F \d\e Y');
                    @endphp
                </span>
            </div>
            <div class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>