<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consulta Ciudadana</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #fff;
}

.navbar-gob {
    background: #6a1a32;
}

.title-line {
    width: 40px;
    height: 4px;
    background: #c19a5b;
    margin-top: 6px;
}

.alert-custom {
    background: #d9f0fb;
    border: 1px solid #b6e2f5;
    color: #2b6d92;
    font-weight: 500;
}

.label-help {
    font-size: 0.9rem;
    font-weight: 600;
}

.form-control::placeholder {
    color: #aaa;
}

.btn-search {
    border: 2px solid #6a1a32;
    color: #6a1a32;
    background: #fff;
}

.btn-search:hover {
    background: #6a1a32;
    color: #fff;
}

.btn-clear {
    border: 2px solid #999;
    background: #fff;
}
</style>
</head>

<body>

<!-- HEADER -->
<nav class="navbar navbar-gob py-3">
    <div class="container">
        <span class="navbar-brand text-white fw-bold">Gobierno de México</span>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5" style="max-width: 900px;">

    <h2 class="fw-bold">Consulta Ciudadana</h2>
    <div class="title-line mb-4"></div>

    <div class="alert alert-custom text-center mb-4">
        POR FAVOR, INGRESE SÓLO UN CRITERIO DE BÚSQUEDA
    </div>

    <form id="formBusqueda">

        <div class="mb-3">
            <label class="label-help">
                Número de Placa (sin guiones ni espacios) (5-7 dígitos):
            </label>
            <input type="text" name="placa" class="form-control" placeholder="INGRESA TU PLACA">
        </div>

        <div class="mb-3">
            <label class="label-help">
                Número de Identificación Vehicular (NIV): (4-17 dígitos)
            </label>
            <input type="text" name="niv" class="form-control" placeholder="INGRESA TU NÚMERO DE SERIE">
        </div>

        <div class="mb-3">
            <label class="label-help">
                Folio de Constancia de Inscripción: (8 números)
            </label>
            <input type="text" name="folio" class="form-control" placeholder="INGRESA TU FOLIO">
        </div>

        <div class="mb-4">
            <label class="label-help">
                Número de Constancia de Inscripción: (8 dígitos)
            </label>
            <input type="text" name="constancia" class="form-control" placeholder="INGRESA TU NÚMERO DE CONSTANCIA">
        </div>

        <div class="d-flex justify-content-end gap-3 mb-4">
            <button type="reset" class="btn btn-clear px-4">Limpiar</button>
            <button type="submit" class="btn btn-search px-4">
                🔍 Buscar
            </button>
        </div>
    </form>

    <hr class="my-4">

   <!-- TABS -->
<ul class="nav nav-tabs mt-4" id="vehiculoTabs" role="tablist" style="display:none">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#info">
            Información del Vehículo
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#fgj">FGJ</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ocra">OCRA</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#robo">Robo USA/CAN</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#avisos">
            Avisos Ministeriales/Judiciales
        </button>
    </li>
</ul>

<div class="tab-content border border-top-0 p-4" id="vehiculoTabsContent" style="display:none">

    <!-- TAB 1 -->
    <div class="tab-pane fade show active" id="info">
        <div id="resultado">
            <p class="text-muted text-center">Realice una búsqueda</p>
        </div>
    </div>

    <!-- TAB 2 -->
    <div class="tab-pane fade" id="fgj">
        <p class="text-muted">Sin información FGJ</p>
    </div>

    <!-- TAB 3 -->
    <div class="tab-pane fade" id="ocra">
        <p class="text-muted">Sin información OCRA</p>
    </div>

    <!-- TAB 4 -->
    <div class="tab-pane fade" id="robo">
        <p class="text-muted">Sin reporte de robo</p>
    </div>

    <!-- TAB 5 -->
    <div class="tab-pane fade" id="avisos">
        <p class="text-muted">Sin avisos judiciales</p>
    </div>

</div>

    <div class="alert alert-custom text-center mt-4">
        Este servicio de consulta es <strong>GRATUITO</strong> de acuerdo con el Artículo 6 de la Ley del Registro Público Vehicular.
    </div>

</div>

<script src="../assets/js/buscar.js"></script>
</body>
</html>