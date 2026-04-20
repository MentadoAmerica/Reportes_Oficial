<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\DetalleDiario */

$this->title = 'Reporte Folio: ' . $model->id_folio;
$this->params['breadcrumbs'][] = ['label' => 'Reportes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$totalKm = $model->km_entrar - $model->km_salir;
$consumo = $model->diesel_iniciar - $model->diesel_terminar;

$this->registerCss("
    :root {
        --primary: #800020;
        --primary-dark: #5c0016;
        --primary-light: #f9e6e9;
        --secondary: #2c3e50;
        --gray-bg: #faf9f8;
        --card-shadow: 0 12px 28px rgba(0,0,0,0.05), 0 2px 4px rgba(0,0,0,0.02);
        --transition: all 0.2s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--gray-bg);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        line-height: 1.5;
        color: #1e293b;
    }

    .detalle-diario-view {
        min-height: 100vh;
        padding: 2rem 0;
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px);}
        to { opacity: 1; transform: translateY(0);}
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
        letter-spacing: -0.01em;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-group-custom {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.25rem;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: var(--transition);
        cursor: pointer;
        border: none;
        text-decoration: none;
        background: transparent;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(128,0,32,0.2);
    }

    .btn-outline {
        border: 1px solid var(--primary);
        color: var(--primary);
        background: white;
    }

    .btn-outline:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #e9ecef;
        color: #495057;
    }

    .btn-secondary:hover {
        background: #dee2e6;
        transform: translateY(-1px);
    }

    /* Cards */
    .reporte-card {
        background: white;
        border-radius: 28px;
        box-shadow: var(--card-shadow);
        margin-bottom: 1.75rem;
        transition: var(--transition);
        border: 1px solid rgba(128,0,32,0.05);
        overflow: hidden;
    }

    .reporte-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 32px rgba(0,0,0,0.08);
    }

    .card-header {
        padding: 1rem 1.75rem;
        background: white;
        border-bottom: 2px solid var(--primary-light);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-header i {
        font-size: 1.5rem;
        color: var(--primary);
    }

    .card-header h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.25rem;
        color: var(--secondary);
        letter-spacing: -0.2px;
    }

    .card-body {
        padding: 1.5rem 1.75rem;
    }

    /* Grids */
    .grid-2cols {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem 1.75rem;
    }

    .info-chip {
        background: #fefaf7;
        border-radius: 20px;
        padding: 0.75rem 1rem;
        transition: var(--transition);
    }

    .info-chip:hover {
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #5b6e8c;
        margin-bottom: 0.25rem;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 500;
        color: #1e2a3a;
        word-break: break-word;
        line-height: 1.4;
    }

    .badge-stat {
        background: var(--primary-light);
        color: var(--primary);
        padding: 0.2rem 0.7rem;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }

    .highlight-number {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--primary);
    }

    /* Table */
    .table-responsive {
        overflow-x: auto;
        border-radius: 20px;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .table-modern th {
        background: var(--primary);
        color: white;
        padding: 0.85rem 1rem;
        font-weight: 600;
        font-size: 0.8rem;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .table-modern td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #f0eae4;
        color: #2c3e50;
    }

    .table-modern tr:last-child td {
        border-bottom: none;
    }

    .table-modern tr:hover td {
        background-color: var(--primary-light);
    }

    /* Comentarios */
    .comentario-box {
        background: #fffaf5;
        border-radius: 24px;
        padding: 1.25rem;
        border: 1px solid #ffe6d5;
        font-size: 0.95rem;
        line-height: 1.5;
        color: #4a3b2c;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container { padding: 0 1rem; }
        .card-header { padding: 1rem 1.25rem; }
        .card-body { padding: 1.25rem; }
        .grid-2cols { grid-template-columns: 1fr; gap: 0.75rem; }
        .page-title { font-size: 1.4rem; }
        .btn-group-custom { width: 100%; justify-content: stretch; }
        .btn-group-custom .btn { flex: 1; justify-content: center; }
        .info-value { font-size: 0.95rem; }
        .highlight-number { font-size: 1.1rem; }
    }

    @media print {
        .btn-group-custom, .btn, .page-header .btn-group-custom { display: none; }
        .reporte-card { box-shadow: none; border: 1px solid #ddd; break-inside: avoid; }
        body { background: white; padding: 0; margin: 0; }
        .container { max-width: 100%; padding: 0; }
    }
");
?>

<div class="detalle-diario-view">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="bi bi-file-text-fill"></i> 
                <?= Html::encode($this->title) ?>
            </h1>
            <div class="btn-group-custom">
                <?= Html::a('<i class="bi bi-trash3"></i> Eliminar', ['delete', 'id_folio' => $model->id_folio], [
                    'class' => 'btn btn-outline',
                    'data' => [
                        'confirm' => '¿Estás seguro de eliminar este reporte?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('<i class="bi bi-plus-circle"></i> Nuevo Reporte', ['create'], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('<i class="bi bi-arrow-left"></i> Volver', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>

        <!-- Tarjeta: Información general -->
        <div class="reporte-card">
            <div class="card-header">
                <i class="bi bi-info-circle-fill"></i>
                <h3>Información general</h3>
            </div>
            <div class="card-body">
                <div class="grid-2cols">
                    <div class="info-chip"><div class="info-label">Folio</div><div class="info-value"><?= Html::encode($model->id_folio) ?></div></div>
                    <div class="info-chip"><div class="info-label">Fecha de orden</div><div class="info-value"><?= Html::encode($model->fecha_orden) ?></div></div>
                    <div class="info-chip"><div class="info-label">Fecha de captura</div><div class="info-value"><?= Html::encode($model->fecha_captura) ?></div></div>
                    <div class="info-chip"><div class="info-label">Turno</div><div class="info-value"><?= Html::encode($model->turno) ?></div></div>
                    <div class="info-chip"><div class="info-label">Tipo de unidad</div><div class="info-value"><?= $model->tipoUnidad ? Html::encode($model->tipoUnidad->nombre_tipo) : 'No definido' ?></div></div>
                    <div class="info-chip"><div class="info-label">Número de unidad</div><div class="info-value"><?= $model->unidad ? Html::encode($model->unidad->numero_unidad) : 'No definido' ?></div></div>
                    <div class="info-chip"><div class="info-label">Ruta</div><div class="info-value"><?= $model->ruta ? Html::encode($model->ruta->nombre_ruta) : 'No definida' ?></div></div>
                    <div class="info-chip"><div class="info-label">Chofer</div><div class="info-value"><?= $model->chofer ? Html::encode($model->chofer->nombre_chofer) : 'No definido' ?></div></div>
                    <div class="info-chip"><div class="info-label">Despachador</div><div class="info-value"><?= $model->despachador ? Html::encode($model->despachador->nombre_despachador) : 'No definido' ?></div></div>
                    <div class="info-chip"><div class="info-label">Cantidad (kg)</div><div class="info-value"><span class="badge-stat"><?= number_format($model->cantidad_kg, 0) ?> kg</span></div></div>
                    <div class="info-chip"><div class="info-label">Número de puches</div><div class="info-value"><?= Html::encode($model->num_puches) ?></div></div>
                    <div class="info-chip"><div class="info-label">Usuario captura</div><div class="info-value"><?= $model->usuario ? Html::encode($model->usuario->nombre) : 'Sistema' ?></div></div>
                </div>
            </div>
        </div>

        <!-- Kilometraje y diésel -->
        <div class="reporte-card">
            <div class="card-header">
                <i class="bi bi-speedometer2"></i>
                <h3>Kilometraje y diésel</h3>
            </div>
            <div class="card-body">
                <div class="grid-2cols">
                    <div class="info-chip"><div class="info-label">Km salida</div><div class="info-value"><?= number_format($model->km_salir, 1) ?> km</div></div>
                    <div class="info-chip"><div class="info-label">Km entrada</div><div class="info-value"><?= number_format($model->km_entrar, 1) ?> km</div></div>
                    <div class="info-chip"><div class="info-label">Total km</div><div class="info-value"><span class="highlight-number"><?= number_format($totalKm, 1) ?> km</span></div></div>
                    <div class="info-chip"><div class="info-label">Diésel inicio</div><div class="info-value"><?= number_format($model->diesel_iniciar, 1) ?> L</div></div>
                    <div class="info-chip"><div class="info-label">Diésel final</div><div class="info-value"><?= number_format($model->diesel_terminar, 1) ?> L</div></div>
                    <div class="info-chip"><div class="info-label">Diésel cargado</div><div class="info-value"><?= number_format($model->diesel_cargado, 1) ?> L</div></div>
                    <div class="info-chip"><div class="info-label">Consumo aprox.</div><div class="info-value"><span class="<?= $consumo > 0 ? 'highlight-number' : '' ?>"><?= number_format($consumo, 1) ?> L</span></div></div>
                </div>
            </div>
        </div>

        <!-- Efectividad de recolección -->
        <div class="reporte-card">
            <div class="card-header">
                <i class="bi bi-graph-up"></i>
                <h3>Efectividad de recolección</h3>
            </div>
            <div class="card-body">
                <div class="grid-2cols">
                    <div class="info-chip"><div class="info-label">Cantidad de colonias</div><div class="info-value"><?= Html::encode($model->cant_colonias) ?></div></div>
                    <div class="info-chip"><div class="info-label">Suma de porcentajes</div><div class="info-value"><?= number_format($model->suma_por_atendida, 1) ?> %</div></div>
                    <div class="info-chip"><div class="info-label">Porcentaje realizado</div><div class="info-value"><?= number_format($model->por_realizado, 1) ?> %</div></div>
                    <div class="info-chip"><div class="info-label">Efectividad final</div><div class="info-value"><span class="highlight-number"><?= number_format($model->porcentaje_efectividad, 1) ?> %</span></div></div>
                </div>
            </div>
        </div>

        <!-- Detalle de colonias -->
        <div class="reporte-card">
            <div class="card-header">
                <i class="bi bi-building"></i>
                <h3>Colonias atendidas</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr><th>#</th><th>Colonia</th><th>Habitantes</th><th>Porcentaje (%)</th></tr>
                        </thead>
                        <tbody>
                        <?php for ($i = 1; $i <= $model->cant_colonias; $i++): ?>
                            <?php $coloniaId = $model->{"colonia_$i"}; ?>
                            <?php $colonia = \app\models\Colonia::findOne($coloniaId); ?>
                            <?php if ($colonia): ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= Html::encode($colonia->nombre_colonia) ?></td>
                                <td><?= number_format($colonia->num_habitantes) ?></td>
                                <td><?= number_format($model->{"por_colonia_$i"}, 1) ?> %</td>
                            </tr>
                            <?php else: ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td colspan="3">Colonia no encontrada</td>
                            </tr>
                            <?php endif; ?>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Comentarios -->
        <?php if (!empty($model->comentarios)): ?>
        <div class="reporte-card">
            <div class="card-header">
                <i class="bi bi-chat-left-text"></i>
                <h3>Comentarios adicionales</h3>
            </div>
            <div class="card-body">
                <div class="comentario-box">
                    <?= nl2br(Html::encode($model->comentarios)) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>