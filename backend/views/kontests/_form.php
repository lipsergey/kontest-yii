<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use kartik\date\DatePicker;

$form = ActiveForm::begin(); ?>

<?= $form->field($model, 'kontest_name')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'kontest_start')->widget(DatePicker::classname(), [
    'options' => ['placeholder' => 'Выберите дату начала...'],
    'pluginOptions' => [
        'autoclose' => true,
        'format' => 'yyyy-mm-dd', // Формат для БД
        'todayHighlight' => true
    ]
]); ?>

<?= $form->field($model, 'kontest_finish')->widget(DatePicker::classname(), [
    'options' => ['placeholder' => 'Выберите дату окончания...'],
    'pluginOptions' => [
        'autoclose' => true,
        'format' => 'yyyy-mm-dd',
        'todayHighlight' => true
    ]
]); ?>

<div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
