<main class="full-box main-container">
    <section class="full-box page-content">

        <?php
        $error = $error ?? '';
        ?> 

        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-user-injured'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container mt-4 mb-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <a href="/num_pacientes_censo" class="btn btn-raised btn-dark btn-sm">
                        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
                    </a>

                    <form action="/num_pacientes_censo/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
                        <fieldset>
                            <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información de Pacientes</legend>

                            <div class="container-fluid">
                                <div class="row g-4">

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_primera_m">Consultas Primera M</label>
                                            <input type="number" class="form-control" name="consultas_primera_m" id="consultas_primera_m" value="<?= htmlspecialchars($data['consultas_primera_m']) ?>">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_primera_f">Consultas Primera F</label>
                                            <input type="number" class="form-control" name="consultas_primera_f" id="consultas_primera_f" value="<?= htmlspecialchars($data['consultas_primera_f']) ?>">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_sucesivas_m">Consultas Sucesivas M</label>
                                            <input type="number" class="form-control" name="consultas_sucesivas_m" id="consultas_sucesivas_m" value="<?= htmlspecialchars($data['consultas_sucesivas_m']) ?>">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="consultas_sucesivas_f">Consultas Sucesivas F</label>
                                            <input type="number" class="form-control" name="consultas_sucesivas_f" id="consultas_sucesivas_f" value="<?= htmlspecialchars($data['consultas_sucesivas_f']) ?>">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="fecha">Fecha de Registro</label>
                                            <input type="date" name="fecha" id="fecha" class="form-control" value="<?= $data['fecha'] ?>" required>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-raised btn-info btn-sm">
                                <i class="far fa-save"></i> &nbsp; Actualizar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <?php if (!empty($error)): ?>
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
