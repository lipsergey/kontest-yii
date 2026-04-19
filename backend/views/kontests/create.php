<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Kontests $model */

$this->title = 'Создать конкурс';
$this->params['breadcrumbs'][] = ['label' => 'Конкурсы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kontests-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
