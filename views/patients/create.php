<?php
include __DIR__ . '/../layouts/header.php';

// Recuperar datos del formulario si hay error
$formData = $_SESSION['form_data'] ?? [];
$formErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_data'], $_SESSION['form_errors']);
?>

<style>
    .page-header {
        background:
            linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
        border: 1px solid rgba(136, 219, 242, 0.25);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow:
            0 8px 32px rgba(56, 73, 89, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 1);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg,
            var(--stormy-cyan) 0%,
            var(--stormy-light) 50%,
            var(--stormy-cyan) 100%
        );
    }

    .page-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .page-header-text h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--stormy-dark) 0%, var(--stormy-blue) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .page-header-text p {
        color: var(--stormy-blue);
        margin: 0;
        font-size: 0.9375rem;
        font-weight: 500;
    }

    .form-card {
        max-width: 1200px;
        margin: 0 auto;
        background:
            linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
        border: 1px solid rgba(136, 219, 242, 0.3);
        border-radius: 20px;
        padding: 0;
        box-shadow:
            0 8px 32px rgba(56, 73, 89, 0.12),
            inset 0 1px 0 rgba(255, 255, 255, 1);
        overflow: hidden;
    }

    .form-section {
        padding: 2.5rem;
        position: relative;
    }

    .form-section:nth-child(even) {
        background: rgba(189, 221, 252, 0.03);
    }

    .form-section-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(136, 219, 242, 0.2);
    }

    .form-section-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--stormy-blue) 0%, var(--stormy-cyan) 100%);
        box-shadow: 0 6px 20px rgba(106, 137, 167, 0.3);
    }

    .form-section-icon svg {
        width: 24px;
        height: 24px;
        stroke: var(--white);
    }

    .form-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--stormy-dark) 0%, var(--stormy-blue) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
    }

    .form-group {
        margin-bottom: 2.5rem;
    }

    .row.g-4 > * {
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: var(--stormy-dark);
        font-weight: 600;
        font-size: 0.9375rem;
    }

    .form-label-required {
        color: var(--danger);
        font-size: 0.875rem;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem 1.25rem;
        font-size: 1rem;
        border: 2px solid rgba(136, 219, 242, 0.25);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.8);
        color: var(--stormy-dark);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--stormy-cyan);
        background: rgba(255, 255, 255, 1);
        box-shadow:
            0 0 0 4px rgba(136, 219, 242, 0.15),
            0 4px 12px rgba(136, 219, 242, 0.2);
        transform: translateY(-1px);
    }

    .form-control.is-invalid {
        border-color: var(--danger);
    }

    .form-control.is-invalid:focus {
        box-shadow:
            0 0 0 4px rgba(239, 68, 68, 0.15),
            0 4px 12px rgba(239, 68, 68, 0.2);
    }

    .invalid-feedback {
        color: var(--danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-control::placeholder {
        color: rgba(56, 73, 89, 0.4);
        font-weight: 400;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath fill='%236A89A7' d='M8 11L3 6h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        padding-right: 3rem;
    }

    .form-hint {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--stormy-blue);
        font-size: 0.8125rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .form-hint::before {
        content: '';
        width: 4px;
        height: 4px;
        background: var(--stormy-cyan);
        border-radius: 50%;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: linear-gradient(135deg, rgba(136, 219, 242, 0.08) 0%, rgba(189, 221, 252, 0.05) 100%);
        border: 2px solid rgba(136, 219, 242, 0.2);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .form-check:hover {
        border-color: var(--stormy-cyan);
        background: linear-gradient(135deg, rgba(136, 219, 242, 0.12) 0%, rgba(189, 221, 252, 0.08) 100%);
    }

    .form-check-input {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .form-check-label {
        cursor: pointer;
        font-weight: 600;
        color: var(--stormy-dark);
        margin: 0;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 2.5rem;
        background: linear-gradient(135deg, rgba(189, 221, 252, 0.1) 0%, rgba(136, 219, 242, 0.05) 100%);
        border-top: 2px solid rgba(136, 219, 242, 0.2);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.9);
        color: var(--stormy-blue);
        border: 2px solid rgba(136, 219, 242, 0.3);
        padding: 0.875rem 1.75rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 1);
        border-color: var(--stormy-cyan);
        transform: translateX(-4px);
        box-shadow: 0 4px 12px rgba(136, 219, 242, 0.2);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--stormy-blue) 0%, var(--stormy-cyan) 100%);
        color: var(--white);
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(106, 137, 167, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        position: relative;
        overflow: hidden;
    }

    .btn-submit::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(106, 137, 167, 0.4);
    }

    .btn-submit:hover::before {
        left: 100%;
    }

    .btn-submit svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
    }

    #fecha-finalizacion-group {
        transition: opacity 0.3s ease;
    }

    #fecha-finalizacion-group.disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    /* Estilos para múltiples prestaciones */
    .prestacion-row {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
        border: 2px solid rgba(136, 219, 242, 0.25);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(56, 73, 89, 0.06);
    }

    .prestacion-row:hover {
        border-color: var(--stormy-cyan);
        box-shadow: 0 6px 24px rgba(136, 219, 242, 0.2);
        transform: translateY(-2px);
    }

    .prestacion-row-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.75rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(136, 219, 242, 0.2);
    }

    .prestacion-row-number {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--stormy-dark);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        letter-spacing: -0.01em;
    }

    .prestacion-row-number i {
        color: var(--stormy-cyan);
        font-size: 1.25rem;
    }

    .btn-remove-prestacion {
        background: rgba(239, 68, 68, 0.08);
        border: 2px solid rgba(239, 68, 68, 0.25);
        color: #ef4444;
        padding: 0.5rem 1.125rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-remove-prestacion:hover {
        background: #ef4444;
        color: white;
        border-color: #ef4444;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-remove-prestacion i {
        font-size: 1rem;
    }

    /* Ajustar espaciado dentro de las filas de prestación */
    .prestacion-row .row {
        margin: 0 -0.75rem;
    }

    .prestacion-row .row > * {
        padding: 0 0.75rem;
    }

    .prestacion-row .form-group {
        margin-bottom: 0;
    }

    .prestacion-row .form-label {
        font-weight: 600;
        color: var(--stormy-dark);
        margin-bottom: 0.5rem;
        font-size: 0.9375rem;
    }

    .prestacion-row .form-text {
        font-size: 0.8125rem;
        color: var(--stormy-blue);
        margin-top: 0.375rem;
        display: block;
    }

    .prestacion-row .form-control,
    .prestacion-row .form-select {
        border: 2px solid rgba(136, 219, 242, 0.25);
        border-radius: 10px;
        padding: 0.625rem 1rem;
        font-size: 0.9375rem;
        transition: all 0.2s ease;
    }

    .prestacion-row .form-control:focus,
    .prestacion-row .form-select:focus {
        border-color: var(--stormy-cyan);
        box-shadow: 0 0 0 4px rgba(136, 219, 242, 0.12);
        outline: none;
    }

    .prestacion-row .form-label-required {
        color: #ef4444;
        margin-left: 0.25rem;
    }

    #prestaciones-container {
        min-height: 100px;
    }

    #prestaciones-container:empty::after {
        content: 'No hay prestaciones agregadas. Haga clic en "Agregar Prestación" para comenzar.';
        display: block;
        text-align: center;
        padding: 3rem 2rem;
        color: var(--stormy-blue);
        font-style: italic;
        font-size: 0.9375rem;
        background: rgba(136, 219, 242, 0.04);
        border: 2px dashed rgba(136, 219, 242, 0.3);
        border-radius: 16px;
    }

    /* Mejorar espaciado del header de la sección */
    .form-section-header {
        padding-bottom: 1.25rem;
    }

    .form-section-header .btn {
        white-space: nowrap;
        padding: 0.625rem 1.25rem;
        font-size: 0.9375rem;
        border-radius: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<!-- Toast Container -->
<div id="toast-container"></div>

<div class="page-header">
    <div class="page-header-content">
        <div class="page-header-text">
            <h1>Crear Nuevo Paciente</h1>
            <p>Complete el formulario para registrar un nuevo paciente en el sistema</p>
        </div>
        <a href="<?= baseUrl('patients') ?>" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Volver
        </a>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= baseUrl('patients/store') ?>">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <!-- Sección: Datos Personales -->
        <div class="form-section">
            <div class="form-section-header">
                <div class="form-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <h2 class="form-section-title">Datos Personales del Paciente</h2>
            </div>

            <div class="row g-4">
                <div class="col-12">
                    <div class="form-group">
                        <label for="nombre_completo" class="form-label">
                            Nombre Completo
                            <span class="form-label-required">*</span>
                        </label>
                        <input
                            type="text"
                            id="nombre_completo"
                            name="nombre_completo"
                            class="form-control <?= isset($formErrors['nombre_completo']) ? 'is-invalid' : '' ?>"
                            placeholder="Ingrese el nombre completo del paciente"
                            value="<?= htmlspecialchars($formData['nombre_completo'] ?? '') ?>"
                            required
                            autofocus
                        >
                        <?php if (isset($formErrors['nombre_completo'])): ?>
                            <div class="invalid-feedback"><?= $formErrors['nombre_completo'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="dni" class="form-label">DNI</label>
                        <input
                            type="text"
                            id="dni"
                            name="dni"
                            class="form-control"
                            placeholder="Ej: 12345678"
                            value="<?= htmlspecialchars($formData['dni'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="numero_afiliado" class="form-label">N° de Afiliado</label>
                        <input
                            type="text"
                            id="numero_afiliado"
                            name="numero_afiliado"
                            class="form-control"
                            placeholder="Número de afiliado"
                            value="<?= htmlspecialchars($formData['numero_afiliado'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            class="form-control"
                            placeholder="Ej: 11 1234-5678"
                            value="<?= htmlspecialchars($formData['telefono'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="localidad" class="form-label">Localidad</label>
                        <input
                            type="text"
                            id="localidad"
                            name="localidad"
                            class="form-control"
                            placeholder="Ciudad o localidad"
                            value="<?= htmlspecialchars($formData['localidad'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_provincia" class="form-label">Provincia</label>
                        <select
                            id="id_provincia"
                            name="id_provincia"
                            class="form-control form-select"
                        >
                            <option value="">Seleccionar provincia</option>
                            <?php foreach ($provinces as $prov): ?>
                                <option
                                    value="<?= $prov['id'] ?>"
                                    <?= ($formData['id_provincia'] ?? '') == $prov['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($prov['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="id_obra_social" class="form-label">Obra Social</label>
                        <select
                            id="id_obra_social"
                            name="id_obra_social"
                            class="form-control form-select"
                        >
                            <option value="">Seleccionar obra social</option>
                            <?php foreach ($obrasSociales as $os): ?>
                                <option
                                    value="<?= $os['id'] ?>"
                                    <?= ($formData['id_obra_social'] ?? '') == $os['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($os['nombre']) ?>
                                    <?php if (!empty($os['sigla'])): ?>
                                        (<?= htmlspecialchars($os['sigla']) ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Asignación de Prestaciones (Múltiples) -->
        <div class="form-section">
            <div class="form-section-header">
                <div class="form-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <polyline points="17 11 19 13 23 9"/>
                    </svg>
                </div>
                <div style="flex: 1;">
                    <h2 class="form-section-title">Prestaciones del Paciente</h2>
                    <p style="margin: 0; color: var(--stormy-blue); font-size: 0.875rem;">Puede asignar múltiples prestaciones con diferentes empresas y profesionales</p>
                </div>
                <button type="button" class="btn btn-success btn-sm" onclick="addPrestacionRow()" style="margin-left: auto;">
                    <i class="bi bi-plus-lg me-1"></i> Agregar Prestación
                </button>
            </div>

            <div id="prestaciones-container">
                <!-- Las filas de prestaciones se agregarán aquí dinámicamente -->
            </div>
        </div>

        <!-- Sección: Fechas y Tipo de Paciente -->
        <div class="form-section">
            <div class="form-section-header">
                <div class="form-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <h2 class="form-section-title">Fechas de Atención</h2>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="fecha_ingreso" class="form-label">
                            Fecha de Ingreso
                            <span class="form-label-required">*</span>
                        </label>
                        <input
                            type="date"
                            id="fecha_ingreso"
                            name="fecha_ingreso"
                            class="form-control <?= isset($formErrors['fecha_ingreso']) ? 'is-invalid' : '' ?>"
                            value="<?= htmlspecialchars($formData['fecha_ingreso'] ?? date('Y-m-d')) ?>"
                            required
                        >
                        <?php if (isset($formErrors['fecha_ingreso'])): ?>
                            <div class="invalid-feedback"><?= $formErrors['fecha_ingreso'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-6" id="fecha-finalizacion-group">
                    <div class="form-group">
                        <label for="fecha_finalizacion" class="form-label">
                            Fecha de Finalización
                            <span class="form-label-required" id="fecha-required">*</span>
                        </label>
                        <input
                            type="date"
                            id="fecha_finalizacion"
                            name="fecha_finalizacion"
                            class="form-control <?= isset($formErrors['fecha_finalizacion']) ? 'is-invalid' : '' ?>"
                            value="<?= htmlspecialchars($formData['fecha_finalizacion'] ?? '') ?>"
                        >
                        <div class="form-hint" id="fecha-hint">Fecha estimada de finalización del tratamiento</div>
                        <?php if (isset($formErrors['fecha_finalizacion'])): ?>
                            <div class="invalid-feedback"><?= $formErrors['fecha_finalizacion'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label class="form-check">
                            <input
                                type="checkbox"
                                id="paciente_recurrente"
                                name="paciente_recurrente"
                                class="form-check-input"
                                value="1"
                                <?= !empty($formData['paciente_recurrente']) ? 'checked' : '' ?>
                            >
                            <span class="form-check-label">
                                Paciente Recurrente
                                <small style="display: block; font-weight: 400; color: var(--stormy-blue); margin-top: 0.25rem;">
                                    Marque esta opción si el paciente no tiene fecha de finalización definida
                                </small>
                            </span>
                        </label>
                    </div>
                </div>
            </div>
        </div>


        <!-- Sección: Observaciones y Estado -->
        <div class="form-section">
            <div class="form-section-header">
                <div class="form-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M12 1v6m0 6v6m5.5-13.5l-4.24 4.24m-2.52 2.52L6.5 16.5m11-11l-4.24 4.24m-2.52 2.52L6.5 6.5m11 11l-4.24-4.24m-2.52-2.52L6.5 16.5"/>
                    </svg>
                </div>
                <h2 class="form-section-title">Observaciones y Estado</h2>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea
                            id="observaciones"
                            name="observaciones"
                            class="form-control"
                            placeholder="Notas adicionales sobre el paciente o tratamiento"
                            rows="4"
                        ><?= htmlspecialchars($formData['observaciones'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="estado" class="form-label">
                            Estado
                            <span class="form-label-required">*</span>
                        </label>
                        <select id="estado" name="estado" class="form-control form-select" required>
                            <option value="activo" <?= ($formData['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>
                                Activo
                            </option>
                            <option value="suspendido" <?= ($formData['estado'] ?? '') === 'suspendido' ? 'selected' : '' ?>>
                                Suspendido
                            </option>
                            <option value="finalizado" <?= ($formData['estado'] ?? '') === 'finalizado' ? 'selected' : '' ?>>
                                Finalizado
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= baseUrl('patients') ?>" class="btn-back">
                Cancelar
            </a>
            <button type="submit" class="btn-submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Crear Paciente
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const recurrenteCheckbox = document.getElementById('paciente_recurrente');
    const fechaFinGroup = document.getElementById('fecha-finalizacion-group');
    const fechaFinInput = document.getElementById('fecha_finalizacion');
    const fechaRequired = document.getElementById('fecha-required');
    const fechaHint = document.getElementById('fecha-hint');

    function toggleFechaFin() {
        if (recurrenteCheckbox.checked) {
            fechaFinGroup.classList.add('disabled');
            fechaFinInput.removeAttribute('required');
            fechaFinInput.value = '';
            fechaRequired.style.display = 'none';
            fechaHint.textContent = 'No aplica para pacientes recurrentes';
        } else {
            fechaFinGroup.classList.remove('disabled');
            fechaFinInput.setAttribute('required', 'required');
            fechaRequired.style.display = 'inline';
            fechaHint.textContent = 'Fecha estimada de finalización del tratamiento';
        }
    }

    recurrenteCheckbox.addEventListener('change', toggleFechaFin);
    toggleFechaFin(); // Ejecutar al cargar
});

// Ejecutar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    // Agregar primera prestación al cargar
    addPrestacionRow();
});

// Variables globales para múltiples prestaciones
let prestacionCounter = 0;

// Datos PHP convertidos a JavaScript
const professionals = <?= json_encode($professionals) ?>;
const services = <?= json_encode($services) ?>;
const companies = <?= json_encode($companies) ?>;
const frecuencias = <?= json_encode($frecuencias) ?>;

// Agregar nueva fila de prestación
function addPrestacionRow() {
    prestacionCounter++;
    const container = document.getElementById('prestaciones-container');

    const row = document.createElement('div');
    row.className = 'prestacion-row';
    row.id = `prestacion-row-${prestacionCounter}`;
    row.dataset.index = prestacionCounter;

    row.innerHTML = `
        <div class="prestacion-row-header">
            <div class="prestacion-row-number">
                <i class="bi bi-clipboard-pulse"></i>
                Prestación #${prestacionCounter}
            </div>
            ${prestacionCounter > 1 ? `<button type="button" class="btn-remove-prestacion" onclick="removePrestacionRow(${prestacionCounter})">
                <i class="bi bi-trash me-1"></i> Eliminar
            </button>` : ''}
        </div>

        <div class="row g-3">
            <!-- Profesional -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Profesional Asignado <span class="form-label-required">*</span></label>
                    <select name="prestaciones[${prestacionCounter}][id_profesional]" class="form-control form-select" required>
                        <option value="">Seleccione un profesional</option>
                        ${professionals.map(prof => `<option value="${prof.id}">${prof.nombre} - ${prof.especialidad}</option>`).join('')}
                    </select>
                </div>
            </div>

            <!-- Empresa -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Empresa <span class="form-label-required">*</span></label>
                    <select name="prestaciones[${prestacionCounter}][id_empresa]"
                            class="form-control form-select empresa-select"
                            data-index="${prestacionCounter}"
                            onchange="handleEmpresaChange(${prestacionCounter})"
                            required>
                        <option value="">Seleccione una empresa</option>
                        ${companies.map(company => `<option value="${company.id}">${company.nombre}</option>`).join('')}
                    </select>
                </div>
            </div>

            <!-- Prestación/Servicio -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Prestación / Servicio <span class="form-label-required">*</span></label>
                    <select name="prestaciones[${prestacionCounter}][id_tipo_prestacion]"
                            class="form-control form-select prestacion-select"
                            data-index="${prestacionCounter}"
                            onchange="handlePrestacionChange(${prestacionCounter})"
                            required>
                        <option value="">Seleccione una prestación</option>
                        ${services.map(service => `<option value="${service.id}">${service.nombre}</option>`).join('')}
                    </select>
                </div>
            </div>

            <!-- Frecuencia Sesiones (modo: sesiones) -->
            <div class="col-md-6" id="freq-sesiones-${prestacionCounter}">
                <div class="form-group">
                    <label class="form-label">Frecuencia del Servicio <span class="form-label-required">*</span></label>
                    <select name="prestaciones[${prestacionCounter}][id_frecuencia]"
                            class="form-control form-select frecuencia-select"
                            data-index="${prestacionCounter}"
                            onchange="handleFrecuenciaChange(${prestacionCounter})"
                            required>
                        <option value="">Seleccione una frecuencia</option>
                        ${frecuencias.map(freq => `<option value="${freq.id}" data-sessions="${freq.sesiones_por_mes}">${freq.nombre} (${freq.sesiones_por_mes} sesiones/mes)</option>`).join('')}
                    </select>
                </div>
            </div>

            <!-- Sesiones Personalizadas (oculto por defecto) -->
            <div class="col-md-6" id="custom-freq-${prestacionCounter}" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Sesiones Personalizadas por Mes</label>
                    <input type="number"
                           name="prestaciones[${prestacionCounter}][sesiones_personalizadas]"
                           class="form-control"
                           min="1" max="30"
                           placeholder="Ej: 6">
                    <small class="form-text">Solo si seleccionó "Personalizada"</small>
                </div>
            </div>

            <!-- Frecuencia Horas (modo: horas) -->
            <div class="col-md-3" id="freq-horas-${prestacionCounter}" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Horas por día <span class="form-label-required">*</span></label>
                    <select name="prestaciones[${prestacionCounter}][horas_por_dia]"
                            class="form-control form-select horas-por-dia-select"
                            data-index="${prestacionCounter}"
                            onchange="recalcularHorasMesPaciente(${prestacionCounter})">
                        <option value="">Seleccionar...</option>
                        <option value="1">1 hs/día</option>
                        <option value="2">2 hs/día</option>
                        <option value="3">3 hs/día</option>
                        <option value="4">4 hs/día</option>
                        <option value="6">6 hs/día</option>
                        <option value="8">8 hs/día</option>
                        <option value="12">12 hs/día</option>
                        <option value="24">24 hs/día</option>
                    </select>
                    <small class="form-text">Turno habitual</small>
                </div>
            </div>

            <!-- Horas por mes (modo: horas) -->
            <div class="col-md-3" id="freq-horas-mes-${prestacionCounter}" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Horas por mes</label>
                    <input type="number" step="0.5" min="0"
                           name="prestaciones[${prestacionCounter}][horas_mes]"
                           id="horas-mes-${prestacionCounter}"
                           class="form-control"
                           placeholder="Autocalculado"
                           oninput="marcarHorasMesOverridePaciente(${prestacionCounter})">
                    <input type="hidden"
                           name="prestaciones[${prestacionCounter}][horas_mes_override]"
                           id="horas-mes-override-${prestacionCounter}"
                           value="0">
                    <small class="form-text" id="horas-mes-hint-${prestacionCounter}">Se calcula al elegir hs/día.</small>
                </div>
            </div>

            <!-- Valor Profesional -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Valor Profesional</label>
                    <input type="number"
                           name="prestaciones[${prestacionCounter}][valor_profesional]"
                           class="form-control"
                           placeholder="0.00"
                           step="0.01"
                           min="0">
                    <small class="form-text">Monto que se paga al profesional</small>
                </div>
            </div>

            <!-- Valor Empresa (oculto para coordinadores pero funcional) -->
            <div class="col-md-6" <?= isCoordinator() ? 'style="display:none;"' : '' ?>>
                <div class="form-group">
                    <label class="form-label">Valor Empresa</label>
                    <input type="number"
                           name="prestaciones[${prestacionCounter}][valor_empresa]"
                           id="valor-empresa-${prestacionCounter}"
                           class="form-control"
                           placeholder="0.00"
                           step="0.01"
                           min="0"
                           ${!<?= hasRole('administrador') ? 'true' : 'false' ?> ? 'readonly' : ''}>
                    <small class="form-text">Monto que cobra la empresa (autocompletado)</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Fecha de inicio</label>
                    <input type="date" name="prestaciones[${prestacionCounter}][fecha_inicio]" class="form-control">
                    <small class="form-text">Vacío: usa la fecha de ingreso del paciente</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Fecha de corte</label>
                    <input type="date" name="prestaciones[${prestacionCounter}][fecha_fin]" class="form-control">
                    <small class="form-text">Vacío: usa la fecha de finalización del paciente</small>
                </div>
            </div>
        </div>
    `;

    container.appendChild(row);
}

// Remover fila de prestación
function removePrestacionRow(index) {
    const row = document.getElementById(`prestacion-row-${index}`);
    if (row && confirm('¿Está seguro de eliminar esta prestación?')) {
        row.remove();
        updatePrestacionNumbers();
    }
}

// Actualizar numeración de prestaciones
function updatePrestacionNumbers() {
    const rows = document.querySelectorAll('.prestacion-row');
    rows.forEach((row, idx) => {
        const numberEl = row.querySelector('.prestacion-row-number');
        if (numberEl) {
            numberEl.innerHTML = `<i class="bi bi-clipboard-pulse"></i> Prestación #${idx + 1}`;
        }
    });
}

// Manejar cambio de prestación
function handlePrestacionChange(index) {
    const empresaSelect = document.querySelector(`select[name="prestaciones[${index}][id_empresa]"]`);
    const prestacionSelect = document.querySelector(`select[name="prestaciones[${index}][id_tipo_prestacion]"]`);

    // Si ambos están seleccionados, buscar valor empresa
    if (empresaSelect.value && prestacionSelect.value) {
        fetchValorEmpresa(index, empresaSelect.value, prestacionSelect.value);
    }

    // Cambiar modo frecuencia según tipo de prestación
    const selectedService = services.find(s => s.id == prestacionSelect.value);
    const modo = selectedService ? (selectedService.modo_frecuencia || 'sesiones') : 'sesiones';

    const freqSesiones = document.getElementById(`freq-sesiones-${index}`);
    const freqHoras = document.getElementById(`freq-horas-${index}`);
    const freqHorasMes = document.getElementById(`freq-horas-mes-${index}`);
    const customFreq = document.getElementById(`custom-freq-${index}`);
    const frecuenciaSelect = document.querySelector(`select[name="prestaciones[${index}][id_frecuencia]"]`);
    const hsDiaSelect = document.querySelector(`select[name="prestaciones[${index}][horas_por_dia]"]`);

    if (modo === 'horas') {
        freqSesiones.style.display = 'none';
        customFreq.style.display = 'none';
        freqHoras.style.display = 'block';
        if (freqHorasMes) freqHorasMes.style.display = 'block';
        if (frecuenciaSelect) frecuenciaSelect.removeAttribute('required');
        if (hsDiaSelect) hsDiaSelect.setAttribute('required', 'required');
    } else {
        freqSesiones.style.display = 'block';
        freqHoras.style.display = 'none';
        if (freqHorasMes) freqHorasMes.style.display = 'none';
        if (frecuenciaSelect) frecuenciaSelect.setAttribute('required', 'required');
        if (hsDiaSelect) hsDiaSelect.removeAttribute('required');
    }
}

// === Autocálculo hs/mes para forms inline de patients ===
function recalcularHorasMesPaciente(index) {
    const hsDiaSelect = document.querySelector(`select[name="prestaciones[${index}][horas_por_dia]"]`);
    const hsMesInput = document.getElementById(`horas-mes-${index}`);
    const overrideInput = document.getElementById(`horas-mes-override-${index}`);
    const hint = document.getElementById(`horas-mes-hint-${index}`);
    if (!hsDiaSelect || !hsMesInput) return;
    const hsDia = parseFloat(hsDiaSelect.value);
    if (isNaN(hsDia) || hsDia <= 0) return;
    const hoy = new Date();
    const dias = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0).getDate();
    const meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    hsMesInput.value = (hsDia * dias).toFixed(2).replace(/\.?0+$/, '');
    overrideInput.value = '0';
    if (hint) hint.textContent = 'Calculado: ' + hsDia + ' hs/día × ' + dias + ' días (' + meses[hoy.getMonth()] + ' ' + hoy.getFullYear() + ')';
}

function marcarHorasMesOverridePaciente(index) {
    const overrideInput = document.getElementById(`horas-mes-override-${index}`);
    const hint = document.getElementById(`horas-mes-hint-${index}`);
    if (overrideInput) overrideInput.value = '1';
    if (hint) hint.textContent = 'Valor editado manualmente.';
}

// Manejar cambio de empresa
function handleEmpresaChange(index) {
    const empresaSelect = document.querySelector(`select[name="prestaciones[${index}][id_empresa]"]`);
    const prestacionSelect = document.querySelector(`select[name="prestaciones[${index}][id_tipo_prestacion]"]`);

    // Si ambos están seleccionados, buscar valor empresa
    if (empresaSelect.value && prestacionSelect.value) {
        fetchValorEmpresa(index, empresaSelect.value, prestacionSelect.value);
    }
}

// Manejar cambio de frecuencia
function handleFrecuenciaChange(index) {
    const frecuenciaSelect = document.querySelector(`select[name="prestaciones[${index}][id_frecuencia]"]`);
    const customFreqDiv = document.getElementById(`custom-freq-${index}`);
    const customFreqInput = document.querySelector(`input[name="prestaciones[${index}][sesiones_personalizadas]"]`);

    // Si es "Personalizada" (id = 9), mostrar campo
    if (frecuenciaSelect.value == '9') {
        customFreqDiv.style.display = 'block';
        if (customFreqInput) customFreqInput.setAttribute('required', 'required');
    } else {
        customFreqDiv.style.display = 'none';
        if (customFreqInput) {
            customFreqInput.removeAttribute('required');
            customFreqInput.value = '';
        }
    }
}

// Obtener valor empresa desde API
function fetchValorEmpresa(index, idEmpresa, idTipoPrestacion) {
    const valorInput = document.getElementById(`valor-empresa-${index}`);

    fetch(`<?= baseUrl('prestaciones-empresas/getValorEmpresa') ?>?id_empresa=${idEmpresa}&id_tipo_prestacion=${idTipoPrestacion}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.valor_empresa) {
                valorInput.value = data.valor_empresa;
                showToast('Valor empresa autocompletado correctamente', 'success');
            } else {
                valorInput.value = '';
                showToast('No hay valor configurado para esta empresa y prestación', 'warning');
            }
        })
        .catch(error => {
            showToast('Error al obtener valor empresa', 'error');
        });
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
