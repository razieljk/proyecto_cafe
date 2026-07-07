    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#FFFDFA;border:1px solid #D8CBB8;border-radius:12px">
            <div class="modal-body text-center p-4">
                <div style="font-size:40px;color:#8A3B33;margin-bottom:10px">⚠</div>
                <h5 style="color:#4A3424">¿Eliminar este registro?</h5>
                <p class="text-muted mb-4">Esta acción no se puede deshacer.</p>
                <form id="formEliminar" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-outline-danger">Sí, eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEliminar = new bootstrap.Modal(document.getElementById('modalEliminar'));
        const formEliminar = document.getElementById('formEliminar');

        document.querySelectorAll('.btn-eliminar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                formEliminar.action = btn.dataset.url;
                modalEliminar.show();
            });
        });
    });
</script>