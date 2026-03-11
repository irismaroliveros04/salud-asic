<main class="full-box main-container" style="background-color: #f4f7f9;">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    
    <section class="full-box page-content" style="padding: 10px;">
       

        <style>
            .profile-card {
                background: #fff;
                max-width: 700px;
                margin: 10px auto;
                padding: 30px;
                border-radius: 16px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                font-family: 'Inter', sans-serif;
                position: relative;
            }

            .main-title {
                text-align: center;
                font-size: 2rem;
                font-weight: 800;
                color: #1e293b;
                margin-bottom: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .section-header {
                font-size: 1rem;
                font-weight: 700;
                color: #0091d5;
                border-bottom: 2px solid #e2e8f0;
                margin: 15px 0 12px 0;
                padding-bottom: 5px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .form-label-big {
                display: block;
                font-size: 0.95rem;
                font-weight: 700;
                color: #475569;
                margin-bottom: 6px;
            }

            .input-big {
                width: 100%;
                border: 2px solid #cbd5e1;
                padding: 12px;
                border-radius: 10px;
                font-size: 1.1rem;
                color: #000;
                background: #f8fafc;
                transition: all 0.3s ease;
            }

            .input-big:focus {
                border-color: #0091d5;
                background: #fff;
                outline: none;
                box-shadow: 0 0 0 4px rgba(0,145,213,0.1);
            }

            .grid-2 { 
                display: grid; 
                grid-template-columns: 1fr 1fr; 
                gap: 20px; 
                margin-bottom: 12px;
            }

            .btn-save-modern {
                background: #0091d5;
                color: white;
                border: none;
                padding: 16px;
                border-radius: 12px;
                font-size: 1.3rem;
                font-weight: 800;
                cursor: pointer;
                width: 100%;
                margin-top: 20px;
                transition: all 0.2s ease;
                box-shadow: 0 4px 12px rgba(0,145,213,0.3);
            }

            .btn-save-modern:hover {
                background: #007bb6;
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(0,145,213,0.4);
            }

            .readonly-text { background: #f1f5f9; color: #64748b; border-color: #e2e8f0; }

            .alert {
                padding: 15px;
                border-radius: 10px;
                margin-bottom: 20px;
                font-weight: 700;
                text-align: center;
                font-size: 1.1rem;
                border-width: 2px;
                border-style: solid;
            }
            .alert-success { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
            .alert-error { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
            .alert-warning { background: #fff3cd; color: #856404; border-color: #ffeeba; }
        </style>

        <div class="profile-card">
            <div style="position: absolute; top: 20px; right: 20px;">
                <a href="../" style="color: #94a3b8; text-decoration: none; font-weight: 700; font-size: 0.9rem;">
                   <i class="fas fa-times"></i> CERRAR
                </a>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✓ Cambios guardados correctamente</div>
            <?php endif; ?>
            
            <?php if(isset($_GET['error']) && $_GET['error'] === '1'): ?>
                <div class="alert alert-error">X Error al actualizar los datos</div>
            <?php endif; ?>

            <?php if(isset($_GET['error']) && $_GET['error'] === 'cedula'): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> ATENCIÓN: El número de Cédula ya pertenece a otra persona.
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['error']) && $_GET['error'] === 'telefono'): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-phone-slash"></i> ATENCIÓN: Este número de teléfono ya está registrado con otro usuario.
                </div>
            <?php endif; ?>

            <h1 class="main-title">Mi Perfil</h1>

            <form action="" method="POST" autocomplete="off">
                
                <div class="section-header"><i class="fas fa-id-card"></i> DATOS PERSONALES</div>
                
                <div class="grid-2">
                    <div>
                        <label class="form-label-big">Cédula</label>
                        <input type="text" class="input-big" name="cedula" value="<?= htmlspecialchars($data['cedula'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label class="form-label-big">Teléfono</label>
                        <input type="text" class="input-big" name="telefono" value="<?= htmlspecialchars($data['telefono'] ?? '') ?>">
                    </div>
                </div>

                <div class="grid-2">
                    <div>
                        <label class="form-label-big">Nombre</label>
                        <input type="text" class="input-big" name="nombre" value="<?= htmlspecialchars($data['nombre'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label class="form-label-big">Apellido</label>
                        <input type="text" class="input-big" name="apellido" value="<?= htmlspecialchars($data['apellido'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="section-header"><i class="fas fa-shield-alt"></i> SEGURIDAD Y ACCESO</div>

                <div style="margin-bottom: 15px;">
                    <label class="form-label-big">Correo Electrónico</label>
                    <input type="email" class="input-big" name="correo" value="<?= htmlspecialchars($data['correo'] ?? '') ?>" required>
                </div>

                <div class="grid-2">
                    <div>
                        <label class="form-label-big">Nueva Clave</label>
                        <input type="password" class="input-big" name="clave" placeholder="Dejar vacío si no cambia">
                    </div>
                    <div>
                        <label class="form-label-big">Contraseña por confirmar</label>
                        <input type="password" class="input-big" name="clave" placeholder="Dejar vacío si no cambia">
                    </div>
                    <div>
                        <label class="form-label-big">Rol asignado</label>
                        <input type="text" class="input-big readonly-text" value="<?= strtoupper($data['rol'] ?? '') ?>" readonly>
                        <p style="margin-top: 5px; font-size: 0.85rem; color: #64748b; font-weight: 500;">
                            <i class="fas fa-lock" style="font-size: 0.75rem;"></i> No puedes cambiar tu propio rol por seguridad.
                        </p>
                    </div>
                </div>

                <button type="submit" class="btn-save-modern">
                    <i class="fas fa-save"></i> GUARDAR CAMBIOS
                </button>
            </form>
        </div>
    </section>
</main>