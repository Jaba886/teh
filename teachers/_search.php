<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TeachersSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="teachers-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'Имя') ?>

    <?= $form->field($model, 'Фамилия') ?>

    <?= $form->field($model, 'Отчество') ?>

    <?= $form->field($model, 'Дата_рождения') ?>

    <?php // echo $form->field($model, 'Должность') ?>

    <?php // echo $form->field($model, 'Опыт_работы') ?>

    <?php // echo $form->field($model, 'Телефон') ?>

    <?php // echo $form->field($model, 'Почта') ?>

    <div class="form-group">
        <?= Html::submitButton('Добавить', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Обновить', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
