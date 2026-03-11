<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-notes-medical'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container mt-4 mb-5">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">

                    <a href="/causas" class="btn btn-raised btn-dark btn-sm mb-3">
                        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
                    </a>

                    <form action="/causas/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">

                        <?php if (!empty($error)): ?>
                            <script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: '<?= htmlspecialchars($error) ?>',
                                    confirmButtonText: 'Aceptar'
                                });
                            </script>
                        <?php endif; ?>

                        <fieldset>
                            <legend class="mb-4"><i class="fas fa-user-injured"></i> &nbsp; Información de Causas</legend>

                            <div class="container-fluid">

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="calculos_renales" class="bmd-label-floating">Cálculos Renales</label>
                                            <input type="text" name="calculos_renales" id="calculos_renales" class="form-control" value="<?= htmlspecialchars($data['calculos_renales'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="anomalias_congenitas" class="bmd-label-floating">Anomalías Congénitas</label>
                                            <input type="text" name="anomalias_congenitas" id="anomalias_congenitas" class="form-control" value="<?= htmlspecialchars($data['anomalias_congenitas'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="trastornos_autoinmunitarios" class="bmd-label-floating">Trastornos Autoinmunitarios</label>
                                            <input type="text" name="trastornos_autoinmunitarios" id="trastornos_autoinmunitarios" class="form-control" value="<?= htmlspecialchars($data['trastornos_autoinmunitarios'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="lesion" class="bmd-label-floating">Lesión</label>
                                            <input type="text" name="lesion" id="lesion" class="form-control" value="<?= htmlspecialchars($data['lesion'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="infeccion" class="bmd-label-floating">Infección</label>
                                            <input type="text" name="infeccion" id="infeccion" class="form-control" value="<?= htmlspecialchars($data['infeccion'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="glomerulonefritis" class="bmd-label-floating">Glomerulonefritis</label>
                                            <input type="text" name="glomerulonefritis" id="glomerulonefritis" class="form-control" value="<?= htmlspecialchars($data['glomerulonefritis'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="nefropatia_obstructiva" class="bmd-label-floating">Nefropatía Obstructiva</label>
                                            <input type="text" name="nefropatia_obstructiva" id="nefropatia_obstructiva" class="form-control" value="<?= htmlspecialchars($data['nefropatia_obstructiva'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="nefroangioesclerosis" class="bmd-label-floating">Nefroangioesclerosis</label>
                                            <input type="text" name="nefroangioesclerosis" id="nefroangioesclerosis" class="form-control" value="<?= htmlspecialchars($data['nefroangioesclerosis'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="poliquistosis_renal" class="bmd-label-floating">Poliquistosis Renal</label>
                                            <input type="text" name="poliquistosis_renal" id="poliquistosis_renal" class="form-control" value="<?= htmlspecialchars($data['poliquistosis_renal'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="nefropatia_diabetica" class="bmd-label-floating">Nefropatía Diabética</label>
                                            <input type="text" name="nefropatia_diabetica" id="nefropatia_diabetica" class="form-control" value="<?= htmlspecialchars($data['nefropatia_diabetica'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="reacciones_adversas" class="bmd-label-floating">Reacciones Adversas</label>
                                            <input type="text" name="reacciones_adversas" id="reacciones_adversas" class="form-control" value="<?= htmlspecialchars($data['reacciones_adversas'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="trastornos_cardiovasculares" class="bmd-label-floating">Trastornos Cardiovasculares</label>
                                            <input type="text" name="trastornos_cardiovasculares" id="trastornos_cardiovasculares" class="form-control" value="<?= htmlspecialchars($data['trastornos_cardiovasculares'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="hiperplasia_prostatica" class="bmd-label-floating">Hiperplasia Prostática</label>
                                            <input type="text" name="hiperplasia_prostatica" id="hiperplasia_prostatica" class="form-control" value="<?= htmlspecialchars($data['hiperplasia_prostatica'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="ca_prostata" class="bmd-label-floating">CA Próstata</label>
                                            <input type="text" name="ca_prostata" id="ca_prostata" class="form-control" value="<?= htmlspecialchars($data['ca_prostata'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="ca_utero" class="bmd-label-floating">CA Útero</label>
                                            <input type="text" name="ca_utero" id="ca_utero" class="form-control" value="<?= htmlspecialchars($data['ca_utero'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="diabetes" class="bmd-label-floating">Diabetes</label>
                                            <input type="text" name="diabetes" id="diabetes" class="form-control" value="<?= htmlspecialchars($data['diabetes'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="toxicos" class="bmd-label-floating">Tóxicos</label>
                                            <input type="text" name="toxicos" id="toxicos" class="form-control" value="<?= htmlspecialchars($data['toxicos'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="otros" class="bmd-label-floating">Otros</label>
                                            <input type="text" name="otros" id="otros" class="form-control" value="<?= htmlspecialchars($data['otros'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
                                            <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($data['fecha'] ?? date('Y-m-d')) ?>" max="<?= date('Y-m-d') ?>">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </fieldset>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-raised btn-info btn-sm">
                                <i class="fas fa-save"></i> &nbsp; Actualizar
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </section>
</main>
