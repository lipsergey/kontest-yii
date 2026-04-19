<?php
use yii\widgets\ListView;

$this->title = 'Все конкурсы';
?>
<div class="kontest-index">
    <h1><?= \yii\helpers\Html::encode($this->title) ?></h1>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_item',
        'layout' => "{items}\n{pager}",
        'options' => ['class' => 'row'],
        'itemOptions' => ['class' => 'col-md-4 mb-4'],
    ]) ?>
</div>
