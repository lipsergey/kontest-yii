<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\data\ActiveDataProvider;

/** @var yii\web\View $this */
/** @var common\models\Kontests $model */

$this->title = $model->kontest_name;
$this->params['breadcrumbs'][] = ['label' => 'Конкурсы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kontests-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этот конкурс?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'kontest_name',
            'kontest_start:date',
            'kontest_finish:date',
            'created_at:datetime',
        ],
    ]) ?>
    <hr>
    <h2>Присланные работы</h2>

    <?= GridView::widget([
        'dataProvider' => new ActiveDataProvider([
            'query' => $model->getWorks(),
            'pagination' => ['pageSize' => 20],
        ]),
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'work_cover',
                'format' => 'raw',
                'value' => function ($work) {
                    $url = Yii::$app->urlManagerFrontend->createUrl($work->work_cover);
                    return Html::img($url, ['style' => 'width:100px;']);
                },
            ],
            'work_name',
            [
                'attribute' => 'author_id',
                'value' => function ($work) {
                    return $work->author->username ?? "ID: {$work->author_id}";
                },
            ],
            'created_at:datetime',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'work',
                'template' => '{view} {delete}',
                'buttons' => [
                    'view' => function ($url, $work, $key) {
                        $baseUrl = Yii::$app->urlManagerFrontend->baseUrl;
                        $frontendUrl = $baseUrl . '/index.php?r=work/view&id=' . $work->id;

                        //$frontendUrl = Yii::$app->urlManagerFrontend->createUrl(['work/view', 'id' => $work->id]);

                        return Html::a('Просмотр &#128065;', $frontendUrl, [
                            'title' => 'Просмотр на сайте',
                            'target' => '_blank', // Открыть в новом окне
                            'data-pjax' => '0',
                            'class' => 'btn btn-xs btn-outline-info'
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
</div>
