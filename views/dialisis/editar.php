<main class="full-box main-container"> 
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-procedures'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container mt-4 mb-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <a href="/dialisis" class="btn btn-raised btn-dark btn-sm">
                        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
                    </a>

                    <form action="/dialisis/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
                        <fieldset>
                            <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información de Diálisis</legend>

                            <div class="container-fluid">
                                <div class="row g-4">

                                    <?php
                                    $campos = [
                                        'hemodialisis_peritoneal_f' => 'Hemodiálisis Peritoneal F',
                                        'hemodialisis_peritoneal_m' => 'Hemodiálisis Peritoneal M',
                                        'maquinas_hemodialisis_o' => 'Máquinas Hemo Operativas',
                                        'maquinas_hemodialisis_i' => 'Máquinas Hemo Inoperativas',
                                        'maquinas_peritoneal_o' => 'Máquinas Peritoneal Operativas',
                                        'maquinas_peritoneal_i' => 'Máquinas Peritoneal Inoperativas',
                                        'sillones_o' => 'Sillones Operativos',
                                        'sillones_i' => 'Sillones Inoperativos',
                                        'plantas_osmosis_o' => 'Plantas Osmosis Operativas',
                                        'plantas_osmosis_i' => 'Plantas Osmosis Inoperativas',
                                    ];

                                    foreach ($campos as $name => $label): ?>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label for="<?= $name ?>"><?= $label ?></label>
                                                <input type="number" class="form-control" name="<?= $name ?>" id="<?= $name ?>" value="<?= htmlspecialchars($data[$name]) ?>">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
                                            <input type="date" name="fecha" id="fecha" class="form-control" value="<?= $data['fecha'] ?>" max="<?= date('Y-m-d') ?>" required>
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
