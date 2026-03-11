<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-book-reader'
        ]); ?>

        <div class="container-fluid barra-acciones">
            <div class="row">
                <div class="col-12">
                    <div class="btn-group-capsule">
                        <a href="/sesiones/nuevo" class="btn-capsule btn-blue">
                            <i class="fas fa-plus-circle"></i>
                            <span>Agregar</span>
                        </a>
                        <a href="/sesiones/reporte" class="btn-capsule btn-purple">
                            <i class="fas fa-file"></i>
                            <span>Generar Reportes</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Programa de Salud</th>
                            <th>Descripción</th>
                            <th>Tema</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Lugar</th>
                            <th>Participantes</th>
                            <th>Responsables</th>
                            <th>Editar</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($lista as $entrega): 
                            $esCancelada = (strtolower($entrega['estado']) == 'cancelada');
                        ?>
                        <tr style="<?= $esCancelada ? 'background-color: #f8f9fa; opacity: 0.7;' : '' ?>">
                            <td><?= ucfirst($entrega['programa_salud']) ?></td>
                            <td><?= strtolower($entrega['descripcion_actividad']) ?></td>
                            <td><?= strtolower($entrega['tema']) ?></td>
                            <td><?= $entrega['fecha_actividad'] ?></td>
                            <td>
                                <?php if($esCancelada): ?>
                                    <span class="badge badge-danger">Cancelada</span>
                                <?php else: ?>
                                    <span class="badge badge-info">Programada</span>
                                <?php endif; ?>
                            </td>
                            <td><?= ucfirst($entrega['lugar']) ?></td>
                            <td><?= $entrega['num_participante'] ?></td>
                            <td><?= ucfirst($entrega['responsables']) ?></td>
                            <td>
                                <?php if (!$esCancelada): ?>
                                    <a href="/sesiones/editar/<?= $entrega['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                        <i class="far fa-edit"></i>
                                    </a>
                                <?php else: ?>
                                    <button disabled class="btn btn-secondary btn-sm"><i class="fas fa-lock"></i></button>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$esCancelada): ?>
                                    <button type="button" class="btn btn-warning btn-sm btn-cancelar" 
                                            data-id="<?= $entrega['id'] ?>" 
                                            data-tema="<?= htmlspecialchars($entrega['tema']) ?>"
                                            title="Anular">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-success btn-sm btn-reactivar" 
                                            data-id="<?= $entrega['id'] ?>" 
                                            data-tema="<?= htmlspecialchars($entrega['tema']) ?>"
                                            title="Reactivar">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>Programa de Salud</th>
                            <th>Descripción</th>
                            <th>Tema</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Lugar</th>
                            <th>Participantes</th>
                            <th>Responsables</th>
                            <th>Editar</th>
                            <th>Estado</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalConfirmarCancelacion" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-exclamation-circle"></i> Cancelar Planificación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/sesiones/cancelar" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_sesion" id="input_cancel_id">
                        <p>¿Estás seguro que deseas cancelar la sesión de:<br>
                        <strong id="texto_cancel_tema" class="text-danger"></strong>?</p>
                        <div class="form-group">
                            <label><strong>Motivo de la cancelación:</strong></label>
                            <select name="motivo" class="form-control" required>
                                <option value="">Seleccione un motivo...</option>
                                <option value="Falta de personal">Falta de personal</option>
                                <option value="Baja asistencia">Baja asistencia</option>
                                <option value="Falla eléctrica">Falla eléctrica</option>
                                <option value="Inconveniente logístico">Inconveniente logístico</option>
                                <option value="Otro">Otro...</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Volver</button>
                        <button type="submit" class="btn btn-danger">Confirmar Cancelación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function($) {
            new DataTable("#lista", {
                language: datatables_espanol
            });

            // Acción para abrir modal de cancelación
            $(document).on('click', '.btn-cancelar', function() {
                const id = $(this).data('id');
                const tema = $(this).data('tema');
                $('#input_cancel_id').val(id);
                $('#texto_cancel_tema').text(tema);
                try {
                    $('#modalConfirmarCancelacion').modal('show');
                } catch (e) {
                    var myModal = new bootstrap.Modal(document.getElementById('modalConfirmarCancelacion'));
                    myModal.show();
                }
            });

            // Acción para Reactivar (Estilo SweetAlert Usuarios)
            $(document).on('click', '.btn-reactivar', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const tema = $(this).data('tema');
                
                Swal.fire({
                    title: "¿Deseas reactivar esta sesión?",
                    text: "Se habilitará nuevamente la sesión: " + tema,
                    type: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "¡Si, reactivar!",
                    cancelButtonText: "No, cancelar",
                }).then((result) => {
                    if (result.value) {
                        window.location = `/sesiones/activar/${id}`;
                    }
                });
            });
        })(jQuery);
    </script>
</main>