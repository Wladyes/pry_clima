<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Clima - pry_clima</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            padding: 30px 0; 
        }
        .card { 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            margin-bottom: 30px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
        .radio-option {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .radio-option:hover {
            border-color: #667eea;
            background: #f8f9fa;
        }
        .radio-option input[type="radio"]:checked + label {
            color: #667eea;
            font-weight: bold;
        }
        .campos-ocultos {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Título -->
        <div class="text-center text-white mb-5">
            <h1 class="display-4"><i class="bi bi-cloud-sun-fill"></i> Sistema de Consulta de Clima</h1>
            <p class="lead">Selecciona cómo deseas consultar el clima</p>
        </div>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- FORMULARIO HÍBRIDO -->
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0"><i class="bi bi-search"></i> Consultar Clima</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('clima.consultar') }}" method="POST" id="formClima">
                    @csrf
                    
                    <!-- RADIO BUTTONS -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="radio-option">
                                <input type="radio" name="tipo_consulta" value="selector" id="opcion_selector" checked>
                                <label for="opcion_selector" class="ms-2 w-100">
                                    <i class="bi bi-list-ul text-primary"></i>
                                    <strong>Ciudades de Ecuador</strong>
                                    <small class="d-block text-muted">Selecciona de una lista (fácil y rápido)</small>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="radio-option">
                                <input type="radio" name="tipo_consulta" value="manual" id="opcion_manual">
                                <label for="opcion_manual" class="ms-2 w-100">
                                    <i class="bi bi-pencil text-success"></i>
                                    <strong>Otra ciudad del mundo</strong>
                                    <small class="d-block text-muted">Ingresa coordenadas manualmente</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- OPCIÓN A: SELECTOR DE CIUDADES -->
                    <div id="campos_selector" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold fs-5">
                                    <i class="bi bi-geo-alt-fill text-primary"></i> Selecciona tu ciudad:
                                </label>
                                <select name="ciudad_id" class="form-select form-select-lg" id="select_ciudad">
                                    <option value="">-- Seleccione una ciudad --</option>
                                    @foreach($ciudades as $ciudad)
                                        <option value="{{ $ciudad->id }}">
                                            {{ $ciudad->nombre }} 
                                            ({{ number_format($ciudad->latitud, 4) }}, {{ number_format($ciudad->longitud, 4) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-cloud-download"></i> Consultar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- OPCIÓN B: INPUTS MANUALES -->
                    <div id="campos_manual" class="campos-ocultos mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Ciudad</label>
                                <input type="text" name="ciudad" class="form-control" 
                                       placeholder="Ej: París" id="input_ciudad">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Latitud</label>
                                <input type="number" step="0.000001" name="latitud" class="form-control" 
                                       placeholder="48.8566" id="input_latitud">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Longitud</label>
                                <input type="number" step="0.000001" name="longitud" class="form-control" 
                                       placeholder="2.3522" id="input_longitud">
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-success btn-lg w-100">
                                    <i class="bi bi-cloud-download"></i> Consultar
                                </button>
                            </div>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                <strong>Ejemplos de ciudades:</strong><br>
                                París (48.8566, 2.3522) | Madrid (40.4168, -3.7038) | Nueva York (40.7128, -74.0060)
                            </small>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABLA DE HISTORIAL -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0"><i class="bi bi-clock-history"></i> Historial de Consultas</h3>
                <span class="badge bg-light text-dark fs-6">{{ $climas->total() }} registros</span>
            </div>
            <div class="card-body">
                @if($climas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th><i class="bi bi-geo-alt"></i> Ciudad</th>
                                    <th><i class="bi bi-thermometer-half"></i> Temperatura</th>
                                    <th><i class="bi bi-droplet"></i> Humedad</th>
                                    <th><i class="bi bi-wind"></i> Viento</th>
                                    <th><i class="bi bi-cloud"></i> Descripción</th>
                                    <th><i class="bi bi-calendar"></i> Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($climas as $clima)
                                <tr>
                                    <td>{{ $clima->id }}</td>
                                    <td><strong>{{ $clima->ciudad }}</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $clima->temperatura > 25 ? 'danger' : ($clima->temperatura > 15 ? 'warning' : 'info') }} fs-6">
                                            {{ number_format($clima->temperatura, 1) }}°C
                                        </span>
                                    </td>
                                    <td>{{ $clima->humedad ? number_format($clima->humedad, 0) . '%' : 'N/A' }}</td>
                                    <td>{{ number_format($clima->viento, 1) }} km/h</td>
                                    <td><span class="badge bg-secondary">{{ $clima->descripcion }}</span></td>
                                    <td><small>{{ $clima->fecha_consulta->format('d/m/Y H:i') }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $climas->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle display-4"></i>
                        <p class="mt-3 mb-0">No hay consultas guardadas. Realiza tu primera consulta.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-white mt-4">
            <small>
                Datos proporcionados por 
                <a href="https://open-meteo.com/" target="_blank" class="text-white text-decoration-underline">
                    Open-Meteo API
                </a>
                | pry_clima © 2025
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript para alternar entre selector y manual
        const radioSelector = document.getElementById('opcion_selector');
        const radioManual = document.getElementById('opcion_manual');
        const camposSelector = document.getElementById('campos_selector');
        const camposManual = document.getElementById('campos_manual');
        const selectCiudad = document.getElementById('select_ciudad');
        const inputCiudad = document.getElementById('input_ciudad');
        const inputLatitud = document.getElementById('input_latitud');
        const inputLongitud = document.getElementById('input_longitud');

        // Función para mostrar campos según la opción
        function alternarCampos() {
            if (radioSelector.checked) {
                // Mostrar selector, ocultar manual
                camposSelector.style.display = 'block';
                camposManual.style.display = 'none';
                
                // Hacer required el selector
                selectCiudad.required = true;
                inputCiudad.required = false;
                inputLatitud.required = false;
                inputLongitud.required = false;
            } else {
                // Mostrar manual, ocultar selector
                camposSelector.style.display = 'none';
                camposManual.style.display = 'block';
                
                // Hacer required los inputs manuales
                selectCiudad.required = false;
                inputCiudad.required = true;
                inputLatitud.required = true;
                inputLongitud.required = true;
            }
        }

        // Eventos
        radioSelector.addEventListener('change', alternarCampos);
        radioManual.addEventListener('change', alternarCampos);

        // Ejecutar al cargar la página
        alternarCampos();
    </script>
</body>
</html>
