<?php
use yii\grid\GridView;
use yii\helpers\Html;
use kartik\date\DatePicker;

$this->title = 'Управление конкурсами';
?>
<div class="kontest-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p><?= Html::a('Создать конкурс', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'kontest_name',
            [
                'attribute' => 'kontest_start',
                'value' => 'kontest_start',
                'format' => 'date',
                'filter' => DatePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'kontest_start',
                    'pluginOptions' => [
                        'format' => 'yyyy-mm-dd',
                        'autoclose' => true,
                    ]
                ]),
            ],
            [
                'attribute' => 'kontest_finish',
                'value' => 'kontest_finish',
                'format' => 'date',
                'filter' => DatePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'kontest_finish',
                    'pluginOptions' => [
                        'format' => 'yyyy-mm-dd',
                        'autoclose' => true,
                    ]
                ]),
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
            ],
        ],
    ]); ?>
</div>