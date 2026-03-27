@if(session('success'))
    <div id="alert-success" class="alert alert-success alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-circle-check"></i>
        <strong class="mx-2">¡Éxito!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function () {
            let alerta = document.getElementById('alert-success');
            if (alerta) {
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif

@if(session('error'))
    <div id="alert-error" class="alert alert-danger alert-dismissible d-flex align-items-center fade show" role="alert">
        <i class="fa-solid fa-circle-xmark me-2"></i>
        <strong class="me-2">Error:</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function () {
            let alerta = document.getElementById('alert-error');
            if (alerta) {
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif

@if(session('crear'))
    <div id="alert-crear" class="alert alert-success alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-box-open"></i>
        <strong class="mx-2">¡Paquete creado!</strong> {{ session('crear') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        setTimeout(function () {
            let alerta = document.getElementById('alert-crear');
            if (alerta) {
                alerta.classList.remove('show');
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000);
    </script>
@endif

