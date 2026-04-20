<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ReporteDetalles $model */

$this->title = 'Nuevo Reporte';
$this->params['breadcrumbs'][] = ['label' => 'Buscar Reportes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reporte-detalles-create">

    <!-- Encabezado igual a otros módulos -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="color: #621132; font-weight: 600; margin-bottom: 5px; font-family: 'Varela Round', sans-serif; font-size: 32px;">
                <i class="fas fa-file-circle-plus" style="margin-right: 10px; color: #621132;"></i>
                <?= Html::encode($this->title) ?>
            </h2>
            <p style="color: #7a6a5a; margin: 0; font-size: 16px; font-family: 'Varela Round', sans-serif;">
                <i class="fas fa-info-circle" style="margin-right: 5px; color: #621132;"></i>
                Ingresa los datos de tu nuevo reporte de recolección
            </p>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
