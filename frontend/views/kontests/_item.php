<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var common\models\Kontests $model */
?>
<div class="card h-100">
    <div class="card-body">
        <h5 class="card-title"><?= Html::encode($model->kontest_name) ?></h5>
        <p class="card-text text-muted">
            <small>Начало: <?= Yii::$app->formatter->asDate($model->kontest_start) ?></small><br>
            <small>Конец: <?= Yii::$app->formatter->asDate($model->kontest_finish) ?></small>
        </p>
        <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-primary">
            Участвовать
        </a>
    </div>
</div>
