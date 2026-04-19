<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $model common\models\Kontests */
?>



<div class="kontest-details">
    <h1><?= Html::encode($model->kontest_name)  ?></h1>

    <div class="actions mb-4">
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Добавить свою работу', ['work/create', 'kontest_id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php else: ?>
            <div class="alert alert-info">Чтобы участвовать, пожалуйста, <?= Html::a('авторизуйтесь', ['site/login']) ?>.</div>
        <?php endif; ?>
    </div>

    <hr>

    <h3>Работы участников</h3>
    <div class="row">
        <?php if (!empty($model->works)): ?>
            <?php foreach ($model->works as $work): ?>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-img-top text-center bg-light" style="height: 200px; overflow: hidden;">
                            <?php if ($work->work_cover): ?>
                                <?= Html::img('@web/' . $work->work_cover, ['style' => 'width: 100%; height: 100%; object-fit: cover;']) ?>
                            <?php else: ?>
                                <span class="text-muted" style="line-height: 200px;">Нет изображения</span>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($work->work_name) ?></h5>
                            <p class="card-text small text-muted">
                                Автор: <?= Html::encode($work->author->username ?? 'Неизвестен') ?>
                            </p>
                            <?= Html::a('Подробнее', ['work/view', 'id' => $work->id], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center py-5 border bg-light">На этот конкурс пока не прислали ни одной работы.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


<?/*
<?php if (!Yii::$app->user->isGuest): ?>
    <?= Html::a('Добавить свою работу', ['work/create', 'kontest_id' => $model->id], ['class' => 'btn btn-primary']) ?>
<?php else: ?>
    <div class="alert alert-info">Чтобы участвовать, пожалуйста, авторизуйтесь.</div>
<?php endif; ?>
*/?>