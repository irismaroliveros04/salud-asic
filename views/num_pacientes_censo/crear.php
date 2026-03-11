<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-user-injured'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container mt-4 mb-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">

                    <form action="/num_pacientes_censo/nuevo" method="POST" class="form-neon" autocomplete="off">
                        <fieldset>
                            <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información de Pacientes</legend>

                            <div class="container-fluid">
                                <div class="row g-4">

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_primera_m" class="bmd-label-floating">Consultas Primera M</label>
                                            <input type="number" class="form-control" name="consultas_primera_m" id="consultas_primera_m">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_primera_f" class="bmd-label-floating">Consultas Primera F</label>
                                            <input type="number" class="form-control" name="consultas_primera_f" id="consultas_primera_f">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_sucesivas_m" class="bmd-label-floating">Consultas Sucesivas M</label>
                                            <input type="number" class="form-control" name="consultas_sucesivas_m" id="consultas_sucesivas_m">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_sucesivas_f" class="bmd-label-floating">Consultas Sucesivas F</label>
                                            <input type="number" class="form-control" name="consultas_sucesivas_f" id="consultas_sucesivas_f">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
                                            <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>"  max="<?= date('Y-m-d') ?>"required>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-raised btn-info btn-sm">
                                <i class="far fa-save"></i> &nbsp; Guardar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '<?= html($error) ?>',
                    confirmButtonText: 'Aceptar'
                });
            </script>
        <?php endif; ?>

    </section>
</main>