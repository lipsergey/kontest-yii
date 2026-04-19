<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\KontestWork */

$this->title = $model->work_name;
?>

<div class="work-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted">
        Автор: <?= Html::encode($model->author->username ?? 'Аноним') ?> |
        Дата: <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
    </p>

    <div class="work-image-container mb-4">
        <?php if ($model->work_image): ?>
            <?= Html::img('@web/' . $model->work_image, [
                'class' => 'img-fluid img-thumbnail',
                'alt' => $model->work_name
            ]) ?>
        <?php else: ?>
            <div class="alert alert-warning">Изображение отсутствует.</div>
        <?php endif; ?>
    </div>

    <div class="actions">
        <?= Html::a('Назад к конкурсу', ['kontests/view', 'id' => $model->kontest_id], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>
