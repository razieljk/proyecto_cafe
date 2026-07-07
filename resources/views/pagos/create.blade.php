@extends('layouts.app')

@section('title', 'Nuevo pago')

@section('content')
    <div class="section-title">
        <h2>Registrar pago</h2>
    </div>

    <div class="card-cafe p-4">
        @if ($trabajadores->isEmpty())
            <p class="text-muted mb-0">No hay trabajadores con cosechas pendientes de pago en este momento.</p>
        @else
            <form action="{{ route('pagos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Trabajador</label>
                    <select name="trabajador_id" id="trabajador_id" class="form-select" required>
                        <option value="">Selecciona un trabajador</option>
                        @foreach ($trabajadores as $trabajador)
                            <option
                                value="{{ $trabajador->id }}"
                                data-kg="{{ $resumen[$trabajador->id]['kg'] }}"
                                data-monto="{{ $resumen[$trabajador->id]['monto'] }}"
                                data-cosechas="{{ $resumen[$trabajador->id]['cosechas'] }}"
                                {{ old('trabajador_id') == $trabajador->id ? 'selected' : '' }}
                            >
                                {{ $trabajador->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('trabajador_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div id="resumen" class="card-cafe p-3 mb-3" style="display:none;">
                    <p class="mb-1"><strong>Cosechas pendientes:</strong> <span id="resumenCosechas"></span></p>
                    <p class="mb-1"><strong>Total kg recolectados:</strong> <span id="resumenKg"></span> kg</p>
                    <p class="mb-0"><strong>Monto total a pagar:</strong> $<span id="resumenMonto"></span></p>
                    <small class="text-muted">Calculado según el precio del café vigente en cada fecha de cosecha.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de pago</label>
                    <input type="date" name="fecha_pago" class="form-control" value="{{ old('fecha_pago') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="pagado" {{ old('estado') == 'pagado' ? 'selected' : '' }}>Pagado</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-cafe">Guardar pago</button>
                <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        @endif
    </div>

    <script>
        document.getElementById('trabajador_id')?.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const resumen = document.getElementById('resumen');

            if (!selected.value) {
                resumen.style.display = 'none';
                return;
            }

            document.getElementById('resumenCosechas').textContent = selected.dataset.cosechas;
            document.getElementById('resumenKg').textContent = parseFloat(selected.dataset.kg).toFixed(2);
            document.getElementById('resumenMonto').textContent = parseFloat(selected.dataset.monto).toFixed(2);
            resumen.style.display = 'block';
        });
    </script>
@endsection